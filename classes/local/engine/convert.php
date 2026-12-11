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
 * The check of number conversions.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * Twin of the `convert` check of filter_archlab/engine/numbers, tested with the same vectors.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class convert {
    /** What a question can check. */
    public const MODES = ['base', 'twos', 'signed', 'add', 'sub'];

    /** The number bases. */
    public const BASES = [2, 8, 10, 16];

    /**
     * Read a whole number written in a base. Spaces, underscores and the prefix of the base are ignored.
     *
     * @param mixed $text
     * @param int $base
     * @param bool $signed whether a minus sign is allowed (decimal only)
     * @return array|null with the keys value and digits
     */
    public static function parse_number($text, int $base, bool $signed = false): ?array {
        if (!is_string($text) || \core_text::strlen($text) > 100 || !in_array($base, self::BASES, true)) {
            return null;
        }
        $clean = str_replace([' ', "\t", "\r", "\n", '_'], '', $text);
        $negative = false;
        if ($signed && $base === 10 && str_starts_with($clean, '-')) {
            $negative = true;
            $clean = substr($clean, 1);
        }
        $prefixes = [2 => '/^0[bB]/', 8 => '/^0[oO]/', 16 => '/^0[xX]/'];
        if (isset($prefixes[$base])) {
            $clean = preg_replace($prefixes[$base], '', $clean);
        }
        $digits = strtoupper($clean);
        $allowed = substr('0123456789ABCDEF', 0, $base);
        if ($digits === '' || strspn($digits, $allowed) !== strlen($digits)) {
            return null;
        }
        $value = 0;
        for ($i = 0; $i < strlen($digits); $i++) {
            $value = $value * $base + strpos($allowed, $digits[$i]);
            if ($value > u32::MAX) {
                return null;
            }
        }
        if ($negative) {
            return $value > 2147483648 ? null : ['value' => -$value, 'digits' => $digits];
        }
        return ['value' => $value, 'digits' => $digits];
    }

    /**
     * Solve the definition of a question.
     *
     * @param array $config mode, value, value2, from, to, width, flags
     * @return array errors (string[]) and expected (array|null: value, digits, carry, overflow)
     */
    public static function solve(array $config): array {
        $mode = $config['mode'] ?? null;
        if (!in_array($mode, self::MODES, true)) {
            return ['errors' => ['mode'], 'expected' => null];
        }
        $from = $config['from'] ?? null;
        $to = $config['to'] ?? null;
        $width = $config['width'] ?? null;
        $arithmetic = $mode === 'add' || $mode === 'sub';
        $errors = [];
        if ($mode !== 'twos' && !in_array($from, $mode === 'signed' ? [2, 16] : self::BASES, true)) {
            $errors[] = 'from';
        }
        if ($mode !== 'signed' && !in_array($to, $mode === 'twos' ? [2, 16] : self::BASES, true)) {
            $errors[] = 'to';
        }
        if ($mode !== 'base' && !(is_int($width) && $width >= 2 && $width <= 32)) {
            $errors[] = 'width';
        }
        if ($errors) {
            return ['errors' => $errors, 'expected' => null];
        }
        $first = self::parse_number($config['value'] ?? null, $mode === 'twos' ? 10 : $from, $mode === 'twos');
        $second = $arithmetic ? self::parse_number($config['value2'] ?? null, $from) : null;
        $toowide = fn(array $n) => $mode !== 'base' && $mode !== 'twos' && $n['value'] >= (1 << $width);
        if ($first === null || $toowide($first)) {
            $errors[] = 'value';
        }
        if ($arithmetic && ($second === null || $toowide($second))) {
            $errors[] = 'value2';
        }
        if (!$errors && $mode === 'twos') {
            $half = 1 << ($width - 1);
            if ($first['value'] < -$half || $first['value'] >= $half) {
                $errors[] = 'value';
            }
        }
        if ($errors) {
            return ['errors' => $errors, 'expected' => null];
        }
        if ($mode === 'base') {
            $expected = ['value' => $first['value'], 'digits' => 0];
        } else if ($mode === 'twos') {
            $perdigit = $to === 2 ? 1 : 4;
            $expected = ['value' => u32::truncate($first['value'], $width), 'digits' => intdiv($width + $perdigit - 1, $perdigit)];
        } else if ($mode === 'signed') {
            $expected = ['value' => u32::to_signed($first['value'], $width), 'digits' => 0];
        } else {
            $flags = $mode === 'add'
                ? u32::add_flags($first['value'], $second['value'], $width)
                : u32::sub_flags($first['value'], $second['value'], $width);
            $expected = ['value' => $flags['result'], 'digits' => 0, 'carry' => $flags['carry'], 'overflow' => $flags['overflow']];
        }
        return ['errors' => [], 'expected' => $expected];
    }

    /**
     * Whether a question asks for the carry and overflow flags.
     *
     * @param array $config
     * @return bool
     */
    public static function asks_flags(array $config): bool {
        return in_array($config['mode'] ?? null, ['add', 'sub'], true) && ($config['flags'] ?? null) === true;
    }

    /**
     * Grade a response. The value is compared, never the text.
     *
     * @param array $config
     * @param array $response answer, carry, overflow
     * @return array right and total parts
     */
    public static function check(array $config, array $response): array {
        $solution = self::solve($config);
        $total = self::asks_flags($config) ? 3 : 1;
        if ($solution['errors']) {
            return ['right' => 0, 'total' => $total];
        }
        $expected = $solution['expected'];
        $signed = $config['mode'] === 'signed';
        $answer = self::parse_number($response['answer'] ?? null, $signed ? 10 : $config['to'], $signed);
        $right = $answer !== null && $answer['value'] === $expected['value']
            && ($expected['digits'] === 0 || strlen($answer['digits']) === $expected['digits']) ? 1 : 0;
        if ($total === 3) {
            foreach (['carry', 'overflow'] as $flag) {
                $right += ($response[$flag] ?? null) === (string) $expected[$flag] ? 1 : 0;
            }
        }
        return ['right' => $right, 'total' => $total];
    }

    /**
     * The expected answer as the student would write it.
     *
     * @param array $config a solvable definition
     * @return array answer, and carry and overflow when asked
     */
    public static function model_answer(array $config): array {
        $solution = self::solve($config);
        if ($solution['errors']) {
            return [];
        }
        $expected = $solution['expected'];
        if ($config['mode'] === 'signed') {
            $answer = (string) $expected['value'];
        } else {
            $digits = $expected['digits'];
            if ($digits === 0 && $config['mode'] !== 'base' && $config['to'] === 2) {
                $digits = $config['width'];
            }
            $answer = str_pad(strtoupper(base_convert((string) $expected['value'], 10, $config['to'])), $digits, '0', STR_PAD_LEFT);
        }
        $response = ['answer' => $answer];
        if (self::asks_flags($config)) {
            $response['carry'] = (string) $expected['carry'];
            $response['overflow'] = (string) $expected['overflow'];
        }
        return $response;
    }
}
