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
 * Assertion parser and evaluator for the OS installation engine (60 check kinds).
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * Twin of filter_archlab/engine/install_checks-lazy.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class install_checks {
    /** @var string[] Partition table types. */
    private const TABLES = ['gpt', 'mbr'];

    /** @var string[] File system types. */
    private const FILE_SYSTEMS = ['esp', 'ntfs', 'ext4', 'fat32', 'exfat', 'swap'];

    /** @var string[] Account types. */
    private const ACCOUNT_TYPES = ['admin', 'standard'];

    /** @var string[] Boolean switches. */
    private const SWITCHES = ['on', 'off'];

    /** @var array<string, array> The kinds of assertion and the kinds of their arguments. */
    private const CHECKS = [
        'table' => ['disk', self::TABLES],
        'partcount' => ['disk', 'num'],
        'haspart' => ['disk', self::FILE_SYSTEMS, 'num'],
        'esp' => ['disk'],
        'swap' => ['num'],
        'free' => ['disk', 'num'],
        'fs' => ['label', self::FILE_SYSTEMS],
        'size' => ['label', 'num', 'num'],
        'mounted' => ['os', 'label', 'word'],
        'kept' => ['label'],
        'gone' => ['label'],
        'installed' => ['os'],
        'notinstalled' => ['os'],
        'oscount' => ['num'],
        'ossize' => ['os', 'num'],
        'osdisk' => ['os', 'disk'],
        'ospart' => ['os', 'label'],
        'level' => ['os', 'num'],
        'bootentry' => ['os'],
        'bootdefault' => ['os'],
        'manager' => [['osw', 'osl']],
        'fwmode' => [['uefi', 'legacy']],
        'secureboot' => [self::SWITCHES],
        'bootfirst' => [['disk', 'usb']],
        'fwversion' => ['num'],
        'name' => ['os', 'word'],
        'language' => ['os', 'word'],
        'timezone' => ['os', 'word'],
        'autotime' => ['os', 'word'],
        'resolution' => ['os', 'word'],
        'scale' => ['os', 'word'],
        'netprofile' => ['os', 'word'],
        'dhcp' => ['os', 'word'],
        'ip' => ['os', 'word'],
        'mask' => ['os', 'word'],
        'gateway' => ['os', 'word'],
        'dns' => ['os', 'word'],
        'firewall' => ['os', 'word'],
        'sleep' => ['os', 'word'],
        'user' => ['os', 'word'],
        'nouser' => ['os', 'word'],
        'usertype' => ['os', 'word', self::ACCOUNT_TYPES],
        'userdisabled' => ['os', 'word'],
        'userenabled' => ['os', 'word'],
        'haspassword' => ['os', 'word'],
        'group' => ['os', 'word'],
        'nogroup' => ['os', 'word'],
        'member' => ['os', 'word', 'word'],
        'notmember' => ['os', 'word', 'word'],
        'minlength' => ['os', 'num'],
        'complexity' => ['os', self::SWITCHES],
        'lockout' => ['os', 'num'],
        'maxage' => ['os', 'num'],
        'screenlock' => ['os', 'num'],
        'device' => ['os', 'word'],
        'deviceoff' => ['os', 'word'],
        'driver' => ['os', 'word', 'num'],
        'image' => ['word'],
        'backup' => ['label', 'label'],
        'safebackup' => ['label'],
    ];

    /**
     * All supported assertion type names.
     *
     * @return string[]
     */
    public static function check_types(): array {
        return array_keys(self::CHECKS);
    }

    /**
     * Parse one assertion line, or return null when invalid.
     *
     * @param string $line
     * @return array|null type and args
     */
    public static function parse_check(string $line): ?array {
        $args = install::words($line);
        $type = array_shift($args);
        if ($type === null || !isset(self::CHECKS[$type]) || count($args) !== count(self::CHECKS[$type])) {
            return null;
        }
        foreach (self::CHECKS[$type] as $i => $kind) {
            $value = $args[$i];
            if (is_array($kind)) {
                $fits = in_array($value, $kind, true);
            } else if ($kind === 'num') {
                $fits = install::number($value) !== null;
            } else if ($kind === 'os') {
                $fits = isset(install::data()['systems'][$value]);
            } else if ($kind === 'disk') {
                $fits = (bool) preg_match('/^d[1-9]$/D', $value);
            } else {
                $fits = \core_text::strlen($value) <= 32;
            }
            if (!$fits) {
                return null;
            }
        }
        return ['type' => $type, 'args' => $args];
    }

    /**
     * Whether a machine state meets one assertion.
     *
     * @param array $s
     * @param string $type
     * @param string[] $a
     * @return bool
     */
    public static function meets(array $s, string $type, array $a): bool {
        $parts = [];
        $systems = [];
        $labels = [];
        foreach ($s['disks'] as $disk) {
            foreach ($disk['parts'] as $part) {
                $parts[] = $part;
                $labels[$part['label']] = $part;
                if ($part['system']) {
                    $systems[] = ['disk' => $disk['id'], 'part' => $part, 'system' => $part['system']];
                }
            }
        }
        $d = install::find_disk($s, $a[0] ?? null);
        $disk = $d === null ? null : $s['disks'][$d];
        $part = $labels[$a[0] ?? ''] ?? null;
        $some = function (callable $test) use ($systems, $a): bool {
            foreach ($systems as $entry) {
                if ($entry['system']['os'] === $a[0] && $test($entry)) {
                    return true;
                }
            }
            return false;
        };
        $named = function (array $list, string $key, string $name): ?array {
            foreach ($list as $item) {
                if ($item[$key] === $name) {
                    return $item;
                }
            }
            return null;
        };
        $account = fn($e) => $named($e['system']['accounts'], 'name', $a[1]);
        $device = fn($e) => $named($e['system']['devices'], 'id', $a[1]);
        $policy = fn($e) => $e['system']['policies'][$type] >= 1 && $e['system']['policies'][$type] <= (int) $a[1];
        if (isset(install::data()['settings'][$type])) {
            return $some(fn($e) => $e['system']['settings'][$type] === $a[1]);
        }
        switch ($type) {
            case 'table':
                return $disk !== null && $disk['table'] === $a[1];
            case 'partcount':
                return $disk !== null && count($disk['parts']) === (int) $a[1];
            case 'haspart':
                return $disk !== null && (bool) array_filter(
                    $disk['parts'],
                    fn($p) => $p['fs'] === $a[1] && $p['size'] >= (int) $a[2]
                );
            case 'esp':
                return $disk !== null && in_array('esp', array_column($disk['parts'], 'fs'), true);
            case 'swap':
                return (bool) array_filter($parts, fn($p) => $p['fs'] === 'swap' && $p['size'] >= (int) $a[0]);
            case 'free':
                return $disk !== null && array_sum(array_column(install::gaps($disk), 'size')) >= (int) $a[1];
            case 'fs':
                return $part !== null && $part['fs'] === $a[1];
            case 'size':
                return $part !== null && $part['size'] >= (int) $a[1] && $part['size'] <= (int) $a[2];
            case 'mounted':
                return $some(fn($e) => (bool) array_filter(
                    $e['system']['mounts'],
                    fn($m) => $m['label'] === $a[1] && $m['point'] === $a[2]
                ));
            case 'kept':
                return $part !== null && $part['data'];
            case 'gone':
                return $part === null;
            case 'installed':
                return $some(fn() => true);
            case 'notinstalled':
                return !$some(fn() => true);
            case 'oscount':
                return count($systems) === (int) $a[0];
            case 'ossize':
                return $some(fn($e) => $e['part']['size'] >= (int) $a[1]);
            case 'osdisk':
                return $some(fn($e) => $e['disk'] === $a[1]);
            case 'ospart':
                return $some(fn($e) => $e['part']['label'] === $a[1]);
            case 'level':
                return $some(fn($e) => $e['system']['level'] >= (int) $a[1]);
            case 'bootentry':
                return $some(fn($e) => in_array($e['part']['label'], $s['boot']['entries'], true));
            case 'bootdefault':
                return $some(fn($e) => $s['boot']['default'] === $e['part']['label']);
            case 'manager':
                return $s['boot']['manager'] === $a[0];
            case 'fwmode':
                return $s['firmware']['mode'] === $a[0];
            case 'secureboot':
                return $s['firmware']['secureboot'] === $a[0];
            case 'bootfirst':
                return $s['firmware']['bootfirst'] === $a[0];
            case 'fwversion':
                return $s['firmware']['version'] >= (int) $a[0];
            case 'user':
                return $some(fn($e) => $account($e) !== null);
            case 'nouser':
                return $some(fn($e) => $account($e) === null);
            case 'usertype':
                return $some(fn($e) => ($account($e)['type'] ?? null) === $a[2]);
            case 'userdisabled':
                return $some(fn($e) => ($account($e)['enabled'] ?? null) === false);
            case 'userenabled':
                return $some(fn($e) => ($account($e)['enabled'] ?? null) === true);
            case 'haspassword':
                return $some(fn($e) => !empty($account($e)['password']));
            case 'group':
                return $some(fn($e) => in_array($a[1], $e['system']['groups'], true));
            case 'nogroup':
                return $some(fn($e) => !in_array($a[1], $e['system']['groups'], true));
            case 'member':
                return $some(fn($e) => in_array($a[2], $account($e)['groups'] ?? [], true));
            case 'notmember':
                return $some(fn($e) => $account($e) !== null && !in_array($a[2], $account($e)['groups'], true));
            case 'minlength':
                return $some(fn($e) => $e['system']['policies']['length'] >= (int) $a[1]);
            case 'complexity':
                return $some(fn($e) => $e['system']['policies']['complexity'] === (int) ($a[1] === 'on'));
            case 'lockout':
            case 'maxage':
            case 'screenlock':
                return $some($policy);
            case 'device':
                return $some(fn($e) => ($device($e)['state'] ?? null) === 'ok');
            case 'deviceoff':
                return $some(fn($e) => ($device($e)['state'] ?? null) === 'disabled');
            case 'driver':
                return $some(fn($e) => ($device($e)['state'] ?? null) === 'ok' && $device($e)['version'] === (int) $a[2]);
            case 'image':
                return in_array($a[0], array_column($s['images'], 'name'), true);
            case 'backup':
                return (bool) array_filter($s['backups'], fn($b) => $b['from'] === $a[0] && $b['to'] === $a[1]);
            case 'safebackup':
                return (bool) array_filter($s['backups'], fn($b) => $b['from'] === $a[0] && $b['otherDisk']);
        }
        return false;
    }

    /**
     * Judge a state against assertions; one that cannot be read is never met.
     *
     * @param array $state
     * @param string[] $checks
     * @return array results, right and total
     */
    public static function evaluate(array $state, array $checks): array {
        $results = [];
        foreach (array_slice($checks, 0, install::MAX_CHECKS) as $line) {
            $check = self::parse_check((string) $line);
            $results[] = $check !== null && self::meets($state, $check['type'], $check['args']);
        }
        return ['results' => $results, 'right' => count(array_filter($results)), 'total' => max(1, count($results))];
    }
}
