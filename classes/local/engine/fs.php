<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * File permissions: twin of filter_archlab/engine/fs.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * Owner, group and mode of nodes, chmod (octal and symbolic), chown, and the access of a user.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class fs {
    /** The kinds of access. */
    public const ACCESS = ['r', 'w', 'x'];

    /** The bit of each access. */
    private const BIT = ['r' => 4, 'w' => 2, 'x' => 1];

    /** A name of a user or a group. */
    private const NAME = '/^[a-z][a-z0-9_]{0,15}\z/';

    /**
     * The bits of a symbolic mode applied to a mode.
     *
     * @param int $mode
     * @param string $text for example u+x,g-w,o=r
     * @return int
     */
    private static function apply_symbolic(int $mode, string $text): int {
        $result = $mode;
        foreach (explode(',', $text) as $clause) {
            preg_match('/^([ugoa]*)([-+=])([rwx]*)\z/', $clause, $m);
            $who = $m[1] === '' || str_contains($m[1], 'a') ? 'ugo' : $m[1];
            $bits = 0;
            foreach (str_split($m[3]) as $c) {
                $bits |= self::BIT[$c];
            }
            foreach (str_split($who) as $w) {
                $shift = ['u' => 6, 'g' => 3, 'o' => 0][$w];
                if ($m[2] === '+') {
                    $result |= $bits << $shift;
                } else if ($m[2] === '-') {
                    $result &= ~($bits << $shift);
                } else {
                    $result = ($result & ~(7 << $shift)) | ($bits << $shift);
                }
            }
        }
        return $result;
    }

    /**
     * A mode after a chmod argument: three octal digits, or a symbolic expression.
     *
     * @param int $mode
     * @param mixed $text
     * @return int|null null when the argument is not valid
     */
    public static function chmod(int $mode, $text): ?int {
        if (!is_string($text)) {
            return null;
        }
        if (preg_match('/^[0-7]{3}\z/', $text)) {
            return octdec($text);
        }
        $valid = strlen($text) <= 24 && preg_match('/^[ugoa]*[-+=][rwx]*(,[ugoa]*[-+=][rwx]*)*\z/', $text);
        return $valid ? self::apply_symbolic($mode, $text) : null;
    }

    /**
     * The octal text of a mode.
     *
     * @param int $mode
     * @return string
     */
    public static function octal(int $mode): string {
        return str_pad(decoct($mode), 3, '0', STR_PAD_LEFT);
    }

    /**
     * The scenario in a safe form, or null when it is not acceptable.
     *
     * @param mixed $scene
     * @return array|null nodes, users and ops
     */
    public static function normalize($scene): ?array {
        if (
            !is_array($scene) || (array_key_exists('tool', $scene) && $scene['tool'] !== 'perms')
                || !is_array($scene['nodes'] ?? null) || !array_is_list($scene['nodes'])
                || count($scene['nodes']) < 1 || count($scene['nodes']) > 12
        ) {
            return null;
        }
        $nodes = [];
        foreach ($scene['nodes'] as $n) {
            $good = is_array($n) && is_string($n['path'] ?? null) && preg_match('/^\/[a-z0-9_.\/-]{0,60}\z/', $n['path'])
                && !in_array($n['path'], array_column($nodes, 'path'), true)
                && (!array_key_exists('type', $n) || $n['type'] === 'f' || $n['type'] === 'd')
                && is_string($n['owner'] ?? null) && preg_match(self::NAME, $n['owner'])
                && is_string($n['group'] ?? null) && preg_match(self::NAME, $n['group'])
                && is_string($n['mode'] ?? null) && preg_match('/^[0-7]{3}\z/', $n['mode']);
            if (!$good) {
                return null;
            }
            $nodes[] = ['path' => $n['path'], 'type' => $n['type'] ?? 'f', 'owner' => $n['owner'], 'group' => $n['group'],
                'mode' => octdec($n['mode'])];
        }
        $given = array_key_exists('users', $scene) ? $scene['users'] : [];
        if (!is_array($given) || count($given) > 8 || ($given && array_is_list($given))) {
            return null;
        }
        $users = [];
        foreach ($given as $name => $groups) {
            $name = (string) $name;
            $good = preg_match(self::NAME, $name) && is_array($groups) && array_is_list($groups) && count($groups) <= 6;
            foreach ($good ? $groups : [] as $g) {
                $good = $good && is_string($g) && preg_match(self::NAME, $g);
            }
            if (!$good) {
                return null;
            }
            $users[$name] = $groups;
        }
        $given = array_key_exists('ops', $scene) ? $scene['ops'] : [];
        if (!is_array($given) || !array_is_list($given) || count($given) > 8) {
            return null;
        }
        $ops = [];
        foreach ($given as $op) {
            $known = is_array($op) && in_array($op['path'] ?? null, array_column($nodes, 'path'), true);
            if (!$known) {
                return null;
            }
            $kind = $op['op'] ?? null;
            $owner = $op['owner'] ?? null;
            $group = $op['group'] ?? null;
            if ($kind === 'chmod' && is_string($op['mode'] ?? null)) {
                $ops[] = ['op' => 'chmod', 'path' => $op['path'], 'mode' => $op['mode']];
            } else if (
                $kind === 'chown' && ($owner !== null || $group !== null)
                    && ($owner === null || (is_string($owner) && preg_match(self::NAME, $owner)))
                    && ($group === null || (is_string($group) && preg_match(self::NAME, $group)))
            ) {
                $ops[] = ['op' => 'chown', 'path' => $op['path'], 'owner' => $owner, 'group' => $group];
            } else {
                return null;
            }
        }
        return ['nodes' => $nodes, 'users' => $users, 'ops' => $ops];
    }

    /**
     * Apply the operations in order.
     *
     * @param array $scene a scenario that normalize() accepted
     * @return array|null the nodes afterwards; null when a chmod argument is not valid
     */
    public static function apply(array $scene): ?array {
        $nodes = $scene['nodes'];
        foreach ($scene['ops'] as $op) {
            foreach ($nodes as $i => $node) {
                if ($node['path'] !== $op['path']) {
                    continue;
                }
                if ($op['op'] === 'chmod') {
                    $mode = self::chmod($node['mode'], $op['mode']);
                    if ($mode === null) {
                        return null;
                    }
                    $nodes[$i]['mode'] = $mode;
                } else {
                    $nodes[$i]['owner'] = $op['owner'] ?? $node['owner'];
                    $nodes[$i]['group'] = $op['group'] ?? $node['group'];
                }
            }
        }
        return $nodes;
    }

    /**
     * Whether a user can do an access on a node: owner class first, then group class, then others; root reads and writes
     * everything and runs what has an execute bit or is a directory.
     *
     * @param array $node owner, group, mode, type
     * @param string $user
     * @param array $groups of the user
     * @param string $access r, w or x
     * @return bool
     */
    public static function can(array $node, string $user, array $groups, string $access): bool {
        $bit = self::BIT[$access];
        if ($user === 'root') {
            return $access !== 'x' || $node['type'] === 'd' || ($node['mode'] & 0111) !== 0;
        }
        if ($user === $node['owner']) {
            return (($node['mode'] >> 6) & $bit) !== 0;
        }
        if (in_array($node['group'], $groups, true)) {
            return (($node['mode'] >> 3) & $bit) !== 0;
        }
        return ($node['mode'] & $bit) !== 0;
    }

    /**
     * The right answers of a question about permissions.
     *
     * @param array $config scene and spec
     * @return array|null answer text by ask
     */
    public static function expected(array $config): ?array {
        $scene = self::normalize($config['scene'] ?? null);
        $spec = $config['spec'] ?? [];
        $nodes = $scene ? self::apply($scene) : null;
        $node = null;
        foreach ($nodes ?? [] as $candidate) {
            if ($candidate['path'] === ($spec['path'] ?? null)) {
                $node = $candidate;
            }
        }
        if (!$node) {
            return null;
        }
        $asks = ['mode' => true, 'access' => !empty($spec['user']) && !empty($spec['access'])];
        foreach ((array) ($spec['asks'] ?? []) as $ask => $on) {
            $asks[$ask] = (bool) $on;
        }
        $all = ['mode' => self::octal($node['mode'])];
        if (!empty($spec['user']) && in_array($spec['access'] ?? null, self::ACCESS, true)) {
            $groups = $scene['users'][$spec['user']] ?? [];
            $all['access'] = self::can($node, $spec['user'], $groups, $spec['access']) ? 'yes' : 'no';
        }
        return array_filter($all, fn($ask) => !empty($asks[$ask]), ARRAY_FILTER_USE_KEY);
    }

    /**
     * Grade a response: one point for every ask.
     *
     * @param array $config
     * @param array $response mode (octal digits), access (yes or no)
     * @return array right and total
     */
    public static function check(array $config, array $response): array {
        $want = self::expected($config);
        if (!$want) {
            return ['right' => 0, 'total' => 1];
        }
        $right = 0;
        foreach ($want as $ask => $text) {
            $typed = is_string($response[$ask] ?? null) ? \core_text::strtolower(trim($response[$ask])) : '';
            if ($ask === 'mode') {
                $typed = preg_replace('/^0(?=[0-7]{3}\z)/', '', $typed);
            }
            $right += $typed === $text ? 1 : 0;
        }
        return ['right' => $right, 'total' => count($want)];
    }
}
