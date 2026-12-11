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
 * The ARC-8 assembler.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * Twin of filter_archlab/engine/asm, tested with the same vectors.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class asm {
    /** Longest source in characters. */
    public const MAX_SOURCE = 4000;

    /** A number: decimal, hexadecimal or binary. */
    private const NUMBER = '/^-?(0[xX][0-9a-fA-F]{1,4}|0[bB][01]{1,16}|[0-9]{1,5})\z/';

    /** Blanks removed from both ends of a piece of the source. */
    private const BLANKS = " \t\r";

    /**
     * Assemble a program.
     *
     * @param mixed $source
     * @return array errors (list of line and code), bytes (256 bytes of memory) and size (instructions and data)
     */
    public static function assemble($source): array {
        $bytes = array_fill(0, 256, 0);
        if (!is_string($source) || \core_text::strlen($source) > self::MAX_SOURCE) {
            return ['errors' => [['line' => 0, 'code' => 'too_long']], 'bytes' => $bytes, 'size' => 0];
        }
        // The first error of a line is kept.
        $errors = [];
        $fail = function (int $line, string $code) use (&$errors): void {
            $errors[$line] ??= $code;
        };
        $labels = [];
        $statements = self::layout(explode("\n", $source), $fail, $labels);

        $used = [];
        $put = function (int $line, int $address, int $value) use (&$bytes, &$used, $fail): void {
            if ($address > 255) {
                $fail($line, 'range');
            } else if (isset($used[$address])) {
                $fail($line, 'overlap');
            } else {
                $used[$address] = true;
                $bytes[$address] = $value;
            }
        };
        // A value in a range; a negative one is stored as its two's complement.
        $value = function (int $line, string $text, int $min) use ($labels, $fail): int {
            $result = self::evaluate($text, $labels);
            if (isset($result['code'])) {
                $fail($line, $result['code']);
                return 0;
            }
            if ($result['value'] < $min || $result['value'] > 255) {
                $fail($line, 'range');
                return 0;
            }
            return $result['value'] < 0 ? $result['value'] + 256 : $result['value'];
        };

        $size = 0;
        foreach ($statements as $s) {
            $line = $s['line'];
            if (isset($s['bytes'])) {
                foreach ($s['bytes'] as $i => $text) {
                    $put($line, $s['address'] + $i, $value($line, $text, -128));
                }
                $size += count($s['bytes']);
            } else if (isset($s['vector'])) {
                if (count($s['vector']) !== 2) {
                    $fail($line, 'operand');
                    continue;
                }
                $n = $value($line, $s['vector'][0], 0);
                if ($n >= count(isa::IRQ)) {
                    $fail($line, 'range');
                    continue;
                }
                $put($line, isa::VECTORS + $n, $value($line, $s['vector'][1], 0));
            } else {
                [$opcode, $mode, $text] = $s['instruction'];
                $put($line, $s['address'], $opcode);
                $size++;
                if (in_array($mode, isa::OPERAND_MODES, true)) {
                    $put($line, $s['address'] + 1, $value($line, $text, $mode === 'imm' ? -128 : 0));
                    $size++;
                }
            }
        }
        ksort($errors);
        $list = [];
        foreach ($errors as $line => $code) {
            $list[] = ['line' => $line, 'code' => $code];
        }
        return ['errors' => $list, 'bytes' => $bytes, 'size' => $size];
    }

    /**
     * The value of a number, character or label.
     *
     * @param string $text
     * @param array $labels address by name
     * @return array with the key value, or code on an error
     */
    private static function evaluate(string $text, array $labels): array {
        if (preg_match('/^\'([ -~])\'\z/', $text, $char)) {
            return ['value' => ord($char[1])];
        }
        if (preg_match(self::NUMBER, $text)) {
            $negative = str_starts_with($text, '-');
            $digits = $negative ? substr($text, 1) : $text;
            $prefix = strtolower(substr($digits, 0, 2));
            if ($prefix === '0x') {
                $value = (int) hexdec(substr($digits, 2));
            } else if ($prefix === '0b') {
                $value = (int) bindec(substr($digits, 2));
            } else {
                $value = (int) $digits;
            }
            return ['value' => $negative ? -$value : $value];
        }
        if (preg_match('/^[A-Za-z_][A-Za-z0-9_]{0,31}\z/', $text)) {
            return isset($labels[$text]) ? ['value' => $labels[$text]] : ['code' => 'label_unknown'];
        }
        return ['code' => 'operand'];
    }

    /**
     * The opcode, mode and operand text of an instruction.
     *
     * @param array $modes opcodes of the mnemonic by mode
     * @param string $operand
     * @return array|null
     */
    private static function parse_instruction(array $modes, string $operand): ?array {
        $upper = strtoupper($operand);
        $mode = null;
        $text = $operand;
        if ($operand === '') {
            $mode = isset($modes['none']) ? 'none' : 'a';
        } else if ($operand[0] === '#') {
            $mode = 'imm';
            $text = trim(substr($operand, 1), self::BLANKS);
        } else if (str_replace([' ', "\t"], '', $upper) === '[B]') {
            $mode = 'ind';
        } else if ($upper === 'A' || $upper === 'B') {
            $mode = strtolower($upper);
        } else {
            foreach (['dir', 'addr', 'port'] as $candidate) {
                if (isset($modes[$candidate])) {
                    $mode = $candidate;
                    break;
                }
            }
        }
        return $mode !== null && isset($modes[$mode]) ? [$modes[$mode], $mode, $text] : null;
    }

    /**
     * The items of a .byte list: commas separate them unless they are a quoted comma.
     *
     * @param string $text
     * @return string[]
     */
    private static function items(string $text): array {
        preg_match_all('/\'[ -~]\'|[^,]+|,/', $text, $tokens);
        $list = [''];
        foreach ($tokens[0] as $token) {
            if ($token === ',') {
                $list[] = '';
            } else {
                $list[count($list) - 1] .= $token;
            }
        }
        return array_map(fn($item) => trim($item, self::BLANKS), $list);
    }

    /**
     * First pass: split the source into statements and give every label its address.
     *
     * @param string[] $lines
     * @param callable $fail
     * @param array $labels filled with the address of every label
     * @return array
     */
    private static function layout(array $lines, callable $fail, array &$labels): array {
        $opcodes = [];
        foreach (isa::INSTRUCTIONS as [$opcode, $name, $mode]) {
            $opcodes[$name][$mode] = $opcode;
        }
        $statements = [];
        $address = 0;
        foreach ($lines as $index => $raw) {
            $line = $index + 1;
            // A semicolon between quotes is a character, not the start of a comment.
            $text = preg_replace_callback('/(\'[ -~]\')|;.*\z/s', fn($m) => $m[1] ?? '', $raw);
            $text = trim($text, self::BLANKS);
            if (preg_match('/^([A-Za-z_][A-Za-z0-9_]{0,31}):[ \t]*/', $text, $label)) {
                if (isset($labels[$label[1]])) {
                    $fail($line, 'label_duplicate');
                }
                $labels[$label[1]] = $address;
                $text = substr($text, strlen($label[0]));
            }
            if ($text === '') {
                continue;
            }
            preg_match('/^([^ \t]+)[ \t]*(.*)\z/s', $text, $parts);
            $word = strtolower($parts[1]);
            $rest = $parts[2];
            $name = strtoupper($word);
            if ($word === '.org') {
                $result = self::evaluate($rest, []);
                if (!isset($result['value']) || $result['value'] < 0 || $result['value'] > 255) {
                    $fail($line, 'range');
                } else {
                    $address = $result['value'];
                }
            } else if ($word === '.byte') {
                $list = self::items($rest);
                $statements[] = ['line' => $line, 'address' => $address, 'bytes' => $list];
                $address += count($list);
            } else if ($word === '.vector') {
                $statements[] = ['line' => $line, 'vector' => self::items($rest)];
            } else if (isset($opcodes[$name])) {
                $instruction = self::parse_instruction($opcodes[$name], $rest);
                if ($instruction === null) {
                    $fail($line, 'operand');
                    continue;
                }
                $statements[] = ['line' => $line, 'address' => $address, 'instruction' => $instruction];
                $address += in_array($instruction[1], isa::OPERAND_MODES, true) ? 2 : 1;
            } else {
                $fail($line, 'unknown');
            }
        }
        return $statements;
    }
}
