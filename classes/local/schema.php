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
 * The archlab-v1 scenario format.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local;

use qtype_archlab\local\engine\bios;
use qtype_archlab\local\engine\catalog;
use qtype_archlab\local\engine\diag;
use qtype_archlab\local\engine\install;

/**
 * Twin of filter_archlab/schema: the same checks and error codes, tested with the same vectors.
 *
 * Objects are decoded as stdClass and lists as arrays, so that the two are told apart as in JavaScript.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class schema {
    /** Name of the format. */
    public const SCHEMA = 'archlab-v1';

    /** Modules a scenario can use. */
    public const MODULES = ['numbers', 'cpu', 'memory', 'build', 'bios', 'processes', 'files', 'install'];

    /** The tools of the BIOS and faults module and the inputs each of them takes. */
    public const BIOS_TOOLS = ['setup' => ['machine', 'settings'], 'diagnose' => ['fault']];

    /** The settings a scenario can fix. */
    private const BIOS_REQUIRABLE = ['date', 'time', 'virtualization', 'xmp', 'secureBoot', 'password', 'fan', 'overclock'];

    /** Assembly modes of the build module. */
    public const BUILD_MODES = ['guided', 'free'];

    /** The tools of the build module and the inputs each of them takes. */
    public const BUILD_TOOLS = ['assemble' => ['case', 'stock', 'setup'], 'ports' => ['devices']];

    /** The number tools and the inputs each of them takes. */
    public const NUMBER_TOOLS = [
        'convert' => ['value', 'from', 'to'],
        'twos' => ['value', 'width'],
        'add' => ['a', 'b', 'base', 'width', 'op'],
        'bitwise' => ['a', 'b', 'base', 'width', 'op'],
        'text' => ['text'],
        'units' => ['value', 'unit', 'to'],
    ];

    /** The tools of the processor module and the inputs each of them takes. */
    public const CPU_TOOLS = [
        'run' => ['program', 'timer', 'events'],
        'irq' => ['program', 'timer', 'events'],
        'transfer' => ['bytes', 'period', 'isr', 'setup'],
    ];

    /** Smallest and largest value of the numbers of the processor module, in the order of the checks. */
    private const CPU_LIMITS = ['timer' => [0, 255], 'bytes' => [1, 64], 'period' => [1, 1000], 'isr' => [1, 100],
        'setup' => [0, 100]];

    /** The order in which the inputs are checked. */
    private const NUMBER_FIELDS = ['value', 'a', 'b', 'from', 'to', 'base', 'width', 'op', 'text', 'unit'];

    /** Units of data. */
    private const UNIT_NAMES = ['B', 'KB', 'MB', 'GB', 'KiB', 'MiB', 'GiB'];

    /** Operations of the tools that have them. */
    private const OPS = ['add' => ['add', 'sub'], 'bitwise' => ['and', 'or', 'xor', 'not', 'shl', 'shr']];

    /** Largest serialized scenario in bytes. */
    public const MAX_BYTES = 262144;

    /** Deepest allowed nesting of objects and arrays. */
    public const MAX_DEPTH = 32;

    /**
     * Decode and validate a serialized scenario.
     *
     * @param string $raw JSON
     * @return array with the keys config (stdClass or null) and errors (string[])
     */
    public static function parse(string $raw): array {
        if (strlen($raw) > self::MAX_BYTES) {
            return ['config' => null, 'errors' => ['too_large']];
        }
        $config = json_decode($raw);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $code = json_last_error() === JSON_ERROR_DEPTH ? 'too_deep' : 'json';
            return ['config' => null, 'errors' => [$code]];
        }
        $errors = self::validate($config);
        return ['config' => $errors ? null : $config, 'errors' => $errors];
    }

    /**
     * Validate a decoded scenario.
     *
     * @param mixed $config
     * @return string[] error codes, empty when valid
     */
    public static function validate($config): array {
        if (!($config instanceof \stdClass)) {
            return ['not_object'];
        }
        if (self::too_deep($config, self::MAX_DEPTH)) {
            return ['too_deep'];
        }
        $data = (array) $config;
        $errors = [];
        if (($data['schema'] ?? null) !== self::SCHEMA) {
            $errors[] = 'schema';
        }
        if (!in_array($data['module'] ?? null, self::MODULES, true)) {
            $errors[] = 'module';
        }
        if (!self::only_keys($data, ['schema', 'module', 'preset', 'meta', 'scene', 'spec', 'constraints'])) {
            $errors[] = 'unknown_key';
        }
        self::optional($data, 'preset', fn($v) => is_string($v) && preg_match('/^[a-z0-9-]{1,64}\z/', $v), 'preset', $errors);
        if (array_key_exists('meta', $data)) {
            $meta = $data['meta'];
            if (!($meta instanceof \stdClass) || !self::only_keys((array) $meta, ['title', 'seed'])) {
                $errors[] = 'meta';
            }
            if ($meta instanceof \stdClass) {
                $title = fn($v) => is_string($v) && \core_text::strlen($v) <= 200;
                self::optional((array) $meta, 'title', $title, 'title', $errors);
                self::optional((array) $meta, 'seed', fn($v) => self::is_u32($v), 'seed', $errors);
            }
        }
        foreach (['scene', 'spec', 'constraints'] as $key) {
            self::optional($data, $key, fn($v) => $v instanceof \stdClass, $key, $errors);
        }
        if (($data['module'] ?? null) === 'build') {
            self::validate_build($data, $errors);
        } else if (($data['module'] ?? null) === 'numbers') {
            self::validate_numbers($data, $errors);
        } else if (($data['module'] ?? null) === 'cpu') {
            self::validate_cpu($data, $errors);
        } else if (($data['module'] ?? null) === 'bios') {
            self::validate_bios($data, $errors);
        } else if (($data['module'] ?? null) === 'install') {
            self::validate_install($data, $errors);
        }
        return $errors;
    }

    /**
     * The checks of the build module. A scene, spec or constraints of the wrong type is already reported.
     *
     * @param array $data
     * @param string[] $errors
     */
    private static function validate_build(array $data, array &$errors): void {
        if (!array_key_exists('scene', $data)) {
            $errors[] = 'scene';
        }
        if (($data['scene'] ?? null) instanceof \stdClass) {
            $scene = (array) $data['scene'];
            $tool = array_key_exists('tool', $scene) ? $scene['tool'] : 'assemble';
            if (!is_string($tool) || !array_key_exists($tool, self::BUILD_TOOLS)) {
                $errors[] = 'tool';
            } else {
                if (!self::only_keys($scene, array_merge(['tool'], self::BUILD_TOOLS[$tool]))) {
                    $errors[] = 'scene';
                }
                if ($tool === 'assemble' && !self::is_id($scene['case'] ?? null)) {
                    $errors[] = 'case';
                }
                if ($tool === 'assemble' && !self::is_id_list($scene['stock'] ?? null, 1, 64)) {
                    $errors[] = 'stock';
                }
                if ($tool === 'assemble') {
                    self::optional($scene, 'setup', fn($v) => self::is_entry_list($v), 'setup', $errors);
                }
                if ($tool === 'ports' && !self::is_device_list($scene['devices'] ?? null)) {
                    $errors[] = 'devices';
                }
            }
        }
        if (($data['spec'] ?? null) instanceof \stdClass) {
            $spec = (array) $data['spec'];
            if (!self::only_keys($spec, ['purpose', 'budgetMinor', 'mustHave', 'ports'])) {
                $errors[] = 'spec';
            }
            self::optional($spec, 'purpose', fn($v) => self::is_id($v), 'purpose', $errors);
            self::optional($spec, 'budgetMinor', fn($v) => self::is_u32($v), 'budget', $errors);
            self::optional($spec, 'mustHave', fn($v) => self::is_id_list($v, 0, 32), 'musthave', $errors);
            self::optional($spec, 'ports', fn($v) => self::is_id_list($v, 0, 32), 'ports', $errors);
        }
        if (($data['constraints'] ?? null) instanceof \stdClass) {
            $constraints = (array) $data['constraints'];
            if (!self::only_keys($constraints, ['mode', 'stepOrder', 'report'])) {
                $errors[] = 'constraints';
            }
            self::optional($constraints, 'report', fn($v) => is_bool($v), 'report', $errors);
            self::optional($constraints, 'mode', fn($v) => in_array($v, self::BUILD_MODES, true), 'mode', $errors);
            self::optional($constraints, 'stepOrder', fn($v) => is_bool($v), 'steporder', $errors);
        }
    }

    /**
     * Whether a value is a list of different places to start from.
     *
     * @param mixed $value
     * @return bool
     */
    private static function is_boot_devices($value): bool {
        $devices = diag::get()['bios']['devices'];
        if (!is_array($value) || count($value) > count($devices)) {
            return false;
        }
        $seen = [];
        foreach ($value as $name) {
            if (!in_array($name, $devices, true) || in_array($name, $seen, true)) {
                return false;
            }
            $seen[] = $name;
        }
        return true;
    }

    /**
     * Whether a value is the name of a fault.
     *
     * @param mixed $value
     * @return bool
     */
    private static function is_fault($value): bool {
        return is_string($value) && array_key_exists($value, diag::get()['faults']);
    }

    /**
     * Whether a value describes the hardware of a computer for the BIOS exercise.
     *
     * @param mixed $machine
     * @return bool
     */
    private static function is_machine($machine): bool {
        $keys = ['virt', 'xmp', 'overclock', 'bootable', 'unsigned'];
        if (!($machine instanceof \stdClass) || !self::only_keys((array) $machine, $keys)) {
            return false;
        }
        foreach ((array) $machine as $key => $value) {
            $good = in_array($key, ['bootable', 'unsigned'], true) ? self::is_boot_devices($value) : is_bool($value);
            if (!$good) {
                return false;
            }
        }
        return true;
    }

    /**
     * Whether a value is a set of settings, some of them left out.
     *
     * @param mixed $settings
     * @return bool
     */
    private static function is_settings($settings): bool {
        return $settings instanceof \stdClass && bios::with_defaults((array) $settings) !== null;
    }

    /**
     * The checks of the BIOS and faults module. A scene, spec or constraints of the wrong type is already reported.
     *
     * @param array $data
     * @param string[] $errors
     */
    private static function validate_bios(array $data, array &$errors): void {
        if (!array_key_exists('scene', $data)) {
            $errors[] = 'scene';
        }
        $tool = null;
        if (($data['scene'] ?? null) instanceof \stdClass) {
            $scene = (array) $data['scene'];
            $tool = array_key_exists('tool', $scene) ? $scene['tool'] : 'setup';
            if (!is_string($tool) || !array_key_exists($tool, self::BIOS_TOOLS)) {
                $errors[] = 'tool';
                $tool = null;
            } else {
                if (!self::only_keys($scene, array_merge(['tool'], self::BIOS_TOOLS[$tool]))) {
                    $errors[] = 'scene';
                }
                if ($tool === 'diagnose' && !self::is_fault($scene['fault'] ?? null)) {
                    $errors[] = 'fault';
                }
                if ($tool === 'setup' && array_key_exists('machine', $scene) && !self::is_machine($scene['machine'])) {
                    $errors[] = 'machine';
                }
                if ($tool === 'setup' && array_key_exists('settings', $scene) && !self::is_settings($scene['settings'])) {
                    $errors[] = 'settings';
                }
            }
        }
        if (($data['spec'] ?? null) instanceof \stdClass && $tool === 'setup') {
            $spec = (array) $data['spec'];
            if (!self::only_keys($spec, ['set', 'bootFirst', 'bootsFrom', 'stable'])) {
                $errors[] = 'spec';
            }
            $devices = diag::get()['bios']['devices'];
            $set = function ($value): bool {
                if (!($value instanceof \stdClass)) {
                    return false;
                }
                foreach ((array) $value as $key => $item) {
                    if (!in_array($key, self::BIOS_REQUIRABLE, true) || !bios::value_ok((string) $key, $item)) {
                        return false;
                    }
                }
                return true;
            };
            self::optional($spec, 'set', $set, 'set', $errors);
            self::optional($spec, 'bootFirst', fn($v) => in_array($v, $devices, true), 'bootfirst', $errors);
            self::optional($spec, 'bootsFrom', fn($v) => in_array($v, $devices, true), 'bootsfrom', $errors);
            self::optional($spec, 'stable', fn($v) => $v === true, 'stable', $errors);
        } else if (($data['spec'] ?? null) instanceof \stdClass && $tool === 'diagnose') {
            $spec = (array) $data['spec'];
            if (!self::only_keys($spec, ['maxSteps'])) {
                $errors[] = 'spec';
            }
            self::optional($spec, 'maxSteps', fn($v) => is_int($v) && $v >= 1 && $v <= 80, 'maxsteps', $errors);
        }
        if (($data['constraints'] ?? null) instanceof \stdClass) {
            $constraints = (array) $data['constraints'];
            if (!self::only_keys($constraints, ['practice', 'report'])) {
                $errors[] = 'constraints';
            }
            self::optional($constraints, 'practice', fn($v) => is_bool($v), 'practice', $errors);
            self::optional($constraints, 'report', fn($v) => is_bool($v), 'report', $errors);
        }
    }

    /**
     * Whether a value is a list of different devices of the cabling exercise.
     *
     * @param mixed $value
     * @return bool
     */
    private static function is_device_list($value): bool {
        return self::is_id_list($value, 1, 10) && count(array_unique($value)) === count($value)
            && !array_diff($value, array_keys(catalog::get()['devices']));
    }

    /**
     * The checks of the numbers module. A scene or constraints of the wrong type is already reported.
     *
     * @param array $data
     * @param string[] $errors
     */
    private static function validate_numbers(array $data, array &$errors): void {
        $report = function (string $code) use (&$errors): void {
            if (!in_array($code, $errors, true)) {
                $errors[] = $code;
            }
        };
        if (($data['scene'] ?? null) instanceof \stdClass) {
            $scene = (array) $data['scene'];
            $tool = array_key_exists('tool', $scene) ? $scene['tool'] : 'convert';
            if (!is_string($tool) || !array_key_exists($tool, self::NUMBER_TOOLS)) {
                $report('tool');
            } else {
                $inputs = self::NUMBER_TOOLS[$tool];
                if (!self::only_keys($scene, array_merge(['tool'], $inputs))) {
                    $report('scene');
                }
                foreach (self::NUMBER_FIELDS as $name) {
                    if (in_array($name, $inputs, true) && array_key_exists($name, $scene)) {
                        $code = self::number_field_error($tool, $name, $scene[$name]);
                        if ($code !== null) {
                            $report($code);
                        }
                    }
                }
            }
        }
        if (($data['constraints'] ?? null) instanceof \stdClass) {
            $constraints = (array) $data['constraints'];
            if (!self::only_keys($constraints, ['practice'])) {
                $report('constraints');
            }
            self::optional($constraints, 'practice', fn($v) => is_bool($v), 'practice', $errors);
        }
    }

    /**
     * The checks of the processor module. A scene or constraints of the wrong type is already reported.
     *
     * @param array $data
     * @param string[] $errors
     */
    private static function validate_cpu(array $data, array &$errors): void {
        if (($data['scene'] ?? null) instanceof \stdClass) {
            $scene = (array) $data['scene'];
            $tool = array_key_exists('tool', $scene) ? $scene['tool'] : 'run';
            if (!is_string($tool) || !array_key_exists($tool, self::CPU_TOOLS)) {
                $errors[] = 'tool';
            } else {
                $inputs = self::CPU_TOOLS[$tool];
                if (!self::only_keys($scene, array_merge(['tool'], $inputs))) {
                    $errors[] = 'scene';
                }
                if (in_array('program', $inputs, true)) {
                    $program = fn($v) => is_string($v) && \core_text::strlen($v) <= engine\asm::MAX_SOURCE;
                    self::optional($scene, 'program', $program, 'program', $errors);
                    $events = fn($v) => is_array($v) && count($v) <= 64
                        && count(array_filter($v, fn($event) => self::is_event($event))) === count($v);
                    self::optional($scene, 'events', $events, 'events', $errors);
                }
                foreach (self::CPU_LIMITS as $name => [$min, $max]) {
                    if (in_array($name, $inputs, true)) {
                        $test = fn($v) => self::is_u32($v) && $v >= $min && $v <= $max;
                        self::optional($scene, $name, $test, $name, $errors);
                    }
                }
            }
        }
        if (($data['constraints'] ?? null) instanceof \stdClass) {
            $constraints = (array) $data['constraints'];
            if (!self::only_keys($constraints, ['practice'])) {
                $errors[] = 'constraints';
            }
            self::optional($constraints, 'practice', fn($v) => is_bool($v), 'practice', $errors);
        }
    }

    /**
     * Whether a value is an event of a device.
     *
     * @param mixed $event
     * @return bool
     */
    private static function is_event($event): bool {
        if (!($event instanceof \stdClass)) {
            return false;
        }
        $data = (array) $event;
        $device = $data['device'] ?? null;
        $value = $data['value'] ?? null;
        return self::only_keys($data, ['at', 'device', 'value']) && self::is_u32($data['at'] ?? null) && $data['at'] <= 100000
            && ($device === 'button' || ($device === 'key' && self::is_u32($value) && $value <= 255));
    }

    /**
     * The error code of an input of a number tool, or null when it is acceptable.
     *
     * @param string $tool
     * @param string $name
     * @param mixed $value
     * @return string|null
     */
    private static function number_field_error(string $tool, string $name, $value): ?string {
        $shorttext = fn(int $max) => is_string($value) && \core_text::strlen($value) <= $max;
        if ($name === 'value' || $name === 'a' || $name === 'b') {
            return $shorttext(64) ? null : 'value';
        }
        if ($name === 'width') {
            return self::is_u32($value) && $value >= 2 && $value <= 32 ? null : 'width';
        }
        if ($name === 'op') {
            return in_array($value, self::OPS[$tool] ?? [], true) ? null : 'op';
        }
        if ($name === 'text') {
            return $shorttext(32) ? null : 'text';
        }
        if ($name === 'unit' || ($tool === 'units' && $name === 'to')) {
            return in_array($value, self::UNIT_NAMES, true) ? null : 'unit';
        }
        return self::is_u32($value) && in_array((int) $value, engine\convert::BASES, true) ? null : 'base';
    }

    /**
     * Whether a value nests deeper than the limit.
     *
     * @param mixed $value
     * @param int $left levels still allowed
     * @return bool
     */
    private static function too_deep($value, int $left): bool {
        if (!is_array($value) && !($value instanceof \stdClass)) {
            return false;
        }
        if ($left === 0) {
            return true;
        }
        foreach ((array) $value as $child) {
            if (self::too_deep($child, $left - 1)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check one optional field.
     *
     * @param array $data
     * @param string $key
     * @param callable $test
     * @param string $code
     * @param string[] $errors
     */
    private static function optional(array $data, string $key, callable $test, string $code, array &$errors): void {
        if (array_key_exists($key, $data) && !$test($data[$key])) {
            $errors[] = $code;
        }
    }

    /**
     * The checks of the installation module.
     *
     * @param array $data
     * @param string[] $errors
     */
    private static function validate_install(array $data, array &$errors): void {
        if (!array_key_exists('scene', $data)) {
            $errors[] = 'scene';
        }
        if (($data['scene'] ?? null) instanceof \stdClass) {
            $scene = (array) $data['scene'];
            if (!self::only_keys($scene, ['computer', 'setup'])) {
                $errors[] = 'scene';
            }
            if (!install::is_computer($scene['computer'] ?? null)) {
                $errors[] = 'computer';
            }
            $isline = fn($v) => is_string($v) && \core_text::strlen($v) <= install::MAX_LINE;
            $setup = fn($v) => is_array($v) && count($v) <= install::MAX_SETUP && count(array_filter($v, $isline)) === count($v);
            self::optional($scene, 'setup', $setup, 'setup', $errors);
        }
        if (($data['spec'] ?? null) instanceof \stdClass) {
            $spec = (array) $data['spec'];
            if (!self::only_keys($spec, ['checks'])) {
                $errors[] = 'spec';
            }
            $ischeck = fn($v) => is_string($v) && install::parse_check($v) !== null;
            $checks = fn($v) => is_array($v) && count($v) >= 1 && count($v) <= install::MAX_CHECKS
                && count(array_filter($v, $ischeck)) === count($v);
            self::optional($spec, 'checks', $checks, 'checks', $errors);
        }
        if (($data['constraints'] ?? null) instanceof \stdClass) {
            $constraints = (array) $data['constraints'];
            if (!self::only_keys($constraints, ['report'])) {
                $errors[] = 'constraints';
            }
            self::optional($constraints, 'report', fn($v) => is_bool($v), 'report', $errors);
        }
    }

    /**
     * The parts a build starts with, as texts of entries.
     *
     * @param mixed $value
     * @return bool
     */
    private static function is_entry_list($value): bool {
        $isentry = fn($v) => is_string($v) && \core_text::strlen($v) <= 100;
        return is_array($value) && count($value) <= engine\build::MAX_STEPS
            && count(array_filter($value, $isentry)) === count($value);
    }

    /**
     * Whether an object has no other keys than the allowed ones.
     *
     * @param array $data
     * @param string[] $keys
     * @return bool
     */
    private static function only_keys(array $data, array $keys): bool {
        foreach (array_keys($data) as $key) {
            if (!in_array((string) $key, $keys, true)) {
                return false;
            }
        }
        return true;
    }

    /**
     * A whole number from 0 to 2^32 - 1; as in JavaScript, 7.0 is the whole number 7.
     *
     * @param mixed $value
     * @return bool
     */
    private static function is_u32($value): bool {
        if (!is_int($value) && !(is_float($value) && floor($value) === $value)) {
            return false;
        }
        return $value >= 0 && $value <= engine\u32::MAX;
    }

    /**
     * An identifier of a part, case, port or purpose.
     *
     * @param mixed $value
     * @return bool
     */
    private static function is_id($value): bool {
        return is_string($value) && preg_match('/^[a-z0-9_]{1,64}\z/', $value) === 1;
    }

    /**
     * A list of identifiers.
     *
     * @param mixed $value
     * @param int $min
     * @param int $max
     * @return bool
     */
    private static function is_id_list($value, int $min, int $max): bool {
        if (!is_array($value) || count($value) < $min || count($value) > $max) {
            return false;
        }
        foreach ($value as $item) {
            if (!self::is_id($item)) {
                return false;
            }
        }
        return true;
    }
}
