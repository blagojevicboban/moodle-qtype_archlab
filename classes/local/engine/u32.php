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
 * Unsigned 32-bit integer arithmetic.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * Twin of filter_archlab/engine/u32, tested with the same vectors. Needs 64-bit PHP integers.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class u32 {
    /** Largest value. */
    public const MAX = 0xFFFFFFFF;

    /**
     * Reduce an integer modulo 2^32.
     *
     * @param int $value
     * @return int
     */
    public static function of(int $value): int {
        return $value & self::MAX;
    }

    /**
     * Sum.
     *
     * @param int $a
     * @param int $b
     * @return int
     */
    public static function add(int $a, int $b): int {
        return self::of(self::of($a) + self::of($b));
    }

    /**
     * Difference.
     *
     * @param int $a
     * @param int $b
     * @return int
     */
    public static function sub(int $a, int $b): int {
        return self::of(self::of($a) - self::of($b));
    }

    /**
     * Product, in two halves so that no intermediate leaves the 64-bit integers.
     *
     * @param int $a
     * @param int $b
     * @return int
     */
    public static function mul(int $a, int $b): int {
        $a = self::of($a);
        $b = self::of($b);
        $high = self::of($a * ($b >> 16)) & 0xFFFF;
        return self::of($a * ($b & 0xFFFF) + ($high << 16));
    }

    /**
     * Unsigned quotient. Throws DivisionByZeroError for a zero divisor.
     *
     * @param int $a
     * @param int $b
     * @return int
     */
    public static function div(int $a, int $b): int {
        return intdiv(self::of($a), self::of($b));
    }

    /**
     * Unsigned remainder. Throws DivisionByZeroError for a zero divisor.
     *
     * @param int $a
     * @param int $b
     * @return int
     */
    public static function rem(int $a, int $b): int {
        return self::of($a) % self::of($b);
    }

    /**
     * Bitwise and.
     *
     * @param int $a
     * @param int $b
     * @return int
     */
    public static function and(int $a, int $b): int {
        return self::of($a) & self::of($b);
    }

    /**
     * Bitwise or.
     *
     * @param int $a
     * @param int $b
     * @return int
     */
    public static function or(int $a, int $b): int {
        return self::of($a) | self::of($b);
    }

    /**
     * Bitwise exclusive or.
     *
     * @param int $a
     * @param int $b
     * @return int
     */
    public static function xor(int $a, int $b): int {
        return self::of($a) ^ self::of($b);
    }

    /**
     * Bitwise complement.
     *
     * @param int $a
     * @return int
     */
    public static function not(int $a): int {
        return self::of(~$a);
    }

    /**
     * Shift left.
     *
     * @param int $a
     * @param int $count not negative
     * @return int
     */
    public static function shl(int $a, int $count): int {
        self::check_shift($count);
        return $count >= 32 ? 0 : self::of(self::of($a) << $count);
    }

    /**
     * Logical shift right.
     *
     * @param int $a
     * @param int $count not negative
     * @return int
     */
    public static function shr(int $a, int $count): int {
        self::check_shift($count);
        return $count >= 32 ? 0 : self::of($a) >> $count;
    }

    /**
     * The lowest bits of a value.
     *
     * @param int $value
     * @param int $bits width, 1 to 32
     * @return int
     */
    public static function truncate(int $value, int $bits): int {
        return self::of($value) % self::span($bits);
    }

    /**
     * The lowest bits of a value read as a two's complement number.
     *
     * @param int $value
     * @param int $bits width
     * @return int
     */
    public static function to_signed(int $value, int $bits): int {
        $low = self::truncate($value, $bits);
        $span = self::span($bits);
        return $low >= intdiv($span, 2) ? $low - $span : $low;
    }

    /**
     * Arithmetic shift right in the given width.
     *
     * @param int $value
     * @param int $count not negative
     * @param int $bits width
     * @return int
     */
    public static function sar(int $value, int $count, int $bits): int {
        self::check_shift($count);
        return self::truncate(self::to_signed($value, $bits) >> min($count, 32), $bits);
    }

    /**
     * Addition with carry in a given width.
     *
     * @param int $a
     * @param int $b
     * @param int $bits width
     * @param int $carryin 0 or 1
     * @return array result, carry, overflow, zero, negative
     */
    public static function add_flags(int $a, int $b, int $bits, int $carryin = 0): array {
        $c = $carryin ? 1 : 0;
        $sum = self::truncate($a, $bits) + self::truncate($b, $bits) + $c;
        $span = self::span($bits);
        $signed = self::to_signed($a, $bits) + self::to_signed($b, $bits) + $c;
        return self::flagged($sum % $span, $bits, $sum >= $span, $signed);
    }

    /**
     * Subtraction with borrow in a given width; carry is 1 when a borrow was needed.
     *
     * @param int $a
     * @param int $b
     * @param int $bits width
     * @param int $borrowin 0 or 1
     * @return array result, carry, overflow, zero, negative
     */
    public static function sub_flags(int $a, int $b, int $bits, int $borrowin = 0): array {
        $c = $borrowin ? 1 : 0;
        $difference = self::truncate($a, $bits) - self::truncate($b, $bits) - $c;
        $span = self::span($bits);
        $signed = self::to_signed($a, $bits) - self::to_signed($b, $bits) - $c;
        return self::flagged(($difference + $span) % $span, $bits, $difference < 0, $signed);
    }

    /**
     * 2 to the power of a width.
     *
     * @param int $bits 1 to 32
     * @return int
     */
    private static function span(int $bits): int {
        if ($bits < 1 || $bits > 32) {
            throw new \RangeException('width');
        }
        return 1 << $bits;
    }

    /**
     * Refuse a negative shift count.
     *
     * @param int $count
     */
    private static function check_shift(int $count): void {
        if ($count < 0) {
            throw new \RangeException('shift');
        }
    }

    /**
     * The result of an operation with its flags.
     *
     * @param int $result already in the width
     * @param int $bits
     * @param bool $carry
     * @param int $signed the exact signed result
     * @return array
     */
    private static function flagged(int $result, int $bits, bool $carry, int $signed): array {
        $half = intdiv(self::span($bits), 2);
        return [
            'result' => $result,
            'carry' => $carry ? 1 : 0,
            'overflow' => $signed < -$half || $signed >= $half ? 1 : 0,
            'zero' => $result === 0 ? 1 : 0,
            'negative' => $result >= $half ? 1 : 0,
        ];
    }
}
