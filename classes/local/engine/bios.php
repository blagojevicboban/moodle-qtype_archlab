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
 * The BIOS setup of a computer: twin of filter_archlab/engine/bios.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * The settings kept in the CMOS memory, what a machine refuses, and what it does at the next start.
 *
 * Settings are arrays, a machine is an array; the JSON of an answer is decoded as arrays.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class bios {
    /** Longest serialized settings in characters. */
    public const MAX_TEXT = 400;

    /** The settings that are yes or no. */
    private const BOOLEANS = ['virtualization', 'xmp', 'secureBoot', 'password'];

    /**
     * The data of the engine.
     *
     * @return array
     */
    private static function data(): array {
        return diag::get()['bios'];
    }

    /**
     * Whether a text is a date of the calendar written YYYY-MM-DD.
     *
     * @param mixed $text
     * @return bool
     */
    public static function valid_date($text): bool {
        if (!is_string($text) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})\z/', $text, $m)) {
            return false;
        }
        [$year, $month, $day] = [(int) $m[1], (int) $m[2], (int) $m[3]];
        $leap = ($year % 4 === 0 && $year % 100 !== 0) || $year % 400 === 0;
        $lengths = [31, $leap ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        return $year >= 1980 && $year <= 2099 && $month >= 1 && $month <= 12 && $day >= 1 && $day <= $lengths[$month - 1];
    }

    /**
     * Whether a text is a time of the day written HH:MM.
     *
     * @param mixed $text
     * @return bool
     */
    public static function valid_time($text): bool {
        return is_string($text) && preg_match('/^(\d{2}):(\d{2})\z/', $text, $m) && (int) $m[1] <= 23 && (int) $m[2] <= 59;
    }

    /**
     * Whether a value is an order of all the places to start from.
     *
     * @param mixed $boot
     * @return bool
     */
    private static function is_order($boot): bool {
        $devices = self::data()['devices'];
        return is_array($boot) && array_is_list($boot) && count($boot) === count($devices) && !array_diff($devices, $boot)
            && count(array_unique($boot)) === count($boot);
    }

    /**
     * Whether a value of a setting is acceptable.
     *
     * @param string $key
     * @param mixed $value
     * @return bool
     */
    public static function value_ok(string $key, $value): bool {
        $data = self::data();
        if ($key === 'date') {
            return self::valid_date($value);
        }
        if ($key === 'time') {
            return self::valid_time($value);
        }
        if ($key === 'boot') {
            return self::is_order($value);
        }
        if ($key === 'fan') {
            return in_array($value, $data['fans'], true);
        }
        if ($key === 'overclock') {
            return in_array($value, $data['overclocks'], true);
        }
        return in_array($key, self::BOOLEANS, true) && is_bool($value);
    }

    /**
     * The defaults with some settings changed.
     *
     * @param mixed $partial
     * @return array|null null when a given value is not acceptable
     */
    public static function with_defaults($partial = null): ?array {
        $data = self::data();
        $settings = $data['defaults'];
        $given = is_array($partial) && !array_is_list($partial) ? $partial : [];
        foreach ($given as $key => $value) {
            if (!in_array($key, $data['keys'], true) || !self::value_ok((string) $key, $value)) {
                return null;
            }
            $settings[$key] = $value;
        }
        return $settings;
    }

    /**
     * What the machine can do: the hardware a scenario gives.
     *
     * @param mixed $given virt, xmp, overclock, bootable and unsigned
     * @return array
     */
    public static function machine_of($given = null): array {
        $own = is_array($given) ? $given : [];
        $devices = self::data()['devices'];
        $list = function (string $key, array $fallback) use ($own, $devices): array {
            if (!isset($own[$key]) || !is_array($own[$key])) {
                return $fallback;
            }
            return array_values(array_filter($own[$key], fn($device) => in_array($device, $devices, true)));
        };
        return [
            'virt' => array_key_exists('virt', $own) ? $own['virt'] === true : true,
            'xmp' => array_key_exists('xmp', $own) ? $own['xmp'] === true : true,
            'overclock' => array_key_exists('overclock', $own) ? $own['overclock'] === true : true,
            'bootable' => $list('bootable', ['disk']),
            'unsigned' => $list('unsigned', []),
        ];
    }

    /**
     * What the machine refuses of these settings.
     *
     * @param array $settings
     * @param array $machine
     * @return string[] novirt, noxmp, nooverclock
     */
    public static function refusals(array $settings, array $machine): array {
        $reasons = [];
        if ($settings['virtualization'] && !$machine['virt']) {
            $reasons[] = 'novirt';
        }
        if ($settings['xmp'] && !$machine['xmp']) {
            $reasons[] = 'noxmp';
        }
        if ($settings['overclock'] > 0 && !$machine['overclock']) {
            $reasons[] = 'nooverclock';
        }
        return $reasons;
    }

    /**
     * The heat of the processor and memory in percent over the rated speed, after the fan took its part away.
     *
     * @param array $settings
     * @return int
     */
    public static function heat(array $settings): int {
        $data = self::data();
        return $settings['overclock'] + ($settings['xmp'] ? $data['xmpHeat'] : 0) - $data['cooling'][$settings['fan']];
    }

    /**
     * What happens at the next start.
     *
     * @param array $settings
     * @param array $machine
     * @return array state (stable, unstable, nostart), device, reason (ok, nostart, blocked, nodevice), blocked and heat
     */
    public static function start(array $settings, array $machine): array {
        $data = self::data();
        $level = self::heat($settings);
        if ($level > $data['noStartAbove']) {
            return ['state' => 'nostart', 'device' => null, 'reason' => 'nostart', 'blocked' => [], 'heat' => $level];
        }
        $state = $level > $data['unstableAbove'] ? 'unstable' : 'stable';
        $blocked = [];
        foreach ($settings['boot'] as $device) {
            if (!in_array($device, $machine['bootable'], true)) {
                continue;
            }
            if ($settings['secureBoot'] && in_array($device, $machine['unsigned'], true)) {
                $blocked[] = $device;
                continue;
            }
            return ['state' => $state, 'device' => $device, 'reason' => 'ok', 'blocked' => $blocked, 'heat' => $level];
        }
        return ['state' => $state, 'device' => null, 'reason' => $blocked ? 'blocked' : 'nodevice', 'blocked' => $blocked,
            'heat' => $level];
    }

    /**
     * The settings as the text the answer holds.
     *
     * @param array $settings
     * @return string
     */
    public static function serialize(array $settings): string {
        $ordered = [];
        foreach (self::data()['keys'] as $key) {
            $ordered[$key] = $settings[$key];
        }
        return json_encode($ordered, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * The settings of an answer.
     *
     * @param mixed $text
     * @return array|null null when the text is not a complete, acceptable set of settings
     */
    public static function parse($text): ?array {
        if (!is_string($text) || strlen($text) > self::MAX_TEXT) {
            return null;
        }
        $data = json_decode($text, true, 8);
        $keys = self::data()['keys'];
        if (!is_array($data) || array_is_list($data) || count($data) !== count($keys)) {
            return null;
        }
        foreach ($keys as $key) {
            if (!array_key_exists($key, $data) || !self::value_ok($key, $data[$key])) {
                return null;
            }
        }
        return self::with_defaults($data);
    }

    /**
     * The things a scenario requires, in the order they are counted.
     *
     * @param array $spec set, bootFirst, bootsFrom and stable
     * @return string[]
     */
    public static function requirements(array $spec): array {
        $list = [];
        foreach (self::data()['keys'] as $key) {
            if ($key !== 'boot' && isset($spec['set']) && is_array($spec['set']) && array_key_exists($key, $spec['set'])) {
                $list[] = 'set:' . $key;
            }
        }
        foreach (['bootFirst', 'bootsFrom'] as $key) {
            if (array_key_exists($key, $spec)) {
                $list[] = $key;
            }
        }
        if (($spec['stable'] ?? null) === true) {
            $list[] = 'stable';
        }
        return $list;
    }

    /**
     * Whether one requirement is met.
     *
     * @param string $requirement
     * @param array $spec
     * @param array $settings
     * @param array $machine
     * @return bool
     */
    private static function met(string $requirement, array $spec, array $settings, array $machine): bool {
        if (str_starts_with($requirement, 'set:')) {
            $key = substr($requirement, 4);
            return $settings[$key] === $spec['set'][$key];
        }
        if ($requirement === 'bootFirst') {
            return $settings['boot'][0] === $spec['bootFirst'];
        }
        $result = self::start($settings, $machine);
        return $requirement === 'bootsFrom' ? $result['device'] === $spec['bootsFrom'] : $result['state'] === 'stable';
    }

    /**
     * Mark settings against a scenario.
     *
     * @param array $config the scenario: scene.machine and spec
     * @param array|null $settings
     * @return array right, total and results
     */
    public static function check(array $config, ?array $settings): array {
        $spec = is_array($config['spec'] ?? null) ? $config['spec'] : [];
        $machine = self::machine_of($config['scene']['machine'] ?? null);
        $list = self::requirements($spec);
        $refused = $settings === null || self::refusals($settings, $machine);
        $results = [];
        $right = 0;
        foreach ($list as $requirement) {
            $results[$requirement] = !$refused && self::met($requirement, $spec, $settings, $machine);
            $right += $results[$requirement] ? 1 : 0;
        }
        return ['right' => $right, 'total' => count($list), 'results' => $results];
    }

    /**
     * Settings that meet every requirement of a scenario, with as few changes of the free settings as possible.
     *
     * @param array $config
     * @return array|null null when there are none
     */
    public static function solve(array $config): ?array {
        $start = self::with_defaults($config['scene']['settings'] ?? []);
        $spec = is_array($config['spec'] ?? null) ? $config['spec'] : [];
        if ($start === null) {
            return null;
        }
        foreach ($spec['set'] ?? [] as $key => $value) {
            $start[$key] = $value;
        }
        $fixed = array_keys($spec['set'] ?? []);
        $orders = [$start['boot']];
        foreach (['bootFirst', 'bootsFrom'] as $key) {
            if (isset($spec[$key])) {
                $orders[] = array_values(array_unique(array_merge([$spec[$key]], $start['boot'])));
            }
        }
        $knobs = array_values(array_diff(['secureBoot', 'fan', 'xmp', 'overclock'], $fixed));
        $calm = ['secureBoot' => false, 'fan' => 'performance', 'xmp' => false, 'overclock' => 0];
        $best = null;
        foreach ($orders as $order) {
            for ($mask = 0; $mask < (1 << count($knobs)); $mask++) {
                $settings = $start;
                $settings['boot'] = $order;
                $changes = 0;
                foreach ($knobs as $i => $key) {
                    if ($mask & (1 << $i)) {
                        $settings[$key] = $calm[$key];
                        $changes += $settings[$key] === $start[$key] ? 0 : 1;
                    }
                }
                $result = self::check($config, $settings);
                if ($result['right'] === $result['total'] && ($best === null || $changes < $best[0])) {
                    $best = [$changes, $settings];
                }
            }
        }
        return $best ? $best[1] : null;
    }
}
