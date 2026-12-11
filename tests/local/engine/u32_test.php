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
 * Tests of the u32 arithmetic.
 *
 * @package    qtype_archlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * The PHP arithmetic gives the same results as the JavaScript one.
 *
 * @covers \qtype_archlab\local\engine\u32
 */
final class u32_test extends \basic_testcase {
    /**
     * Every vector of filter_archlab.
     */
    public function test_vectors(): void {
        $names = ['u32' => 'of', 'toSigned' => 'to_signed', 'addFlags' => 'add_flags', 'subFlags' => 'sub_flags'];
        $vectors = json_decode(file_get_contents(__DIR__ . '/../../fixtures/u32-vectors.json'), true);
        $this->assertGreaterThan(1000, count($vectors));
        foreach ($vectors as $case) {
            $method = $names[$case['op']] ?? $case['op'];
            $this->assertSame($case['expect'], u32::$method(...$case['args']), $case['op'] . ' ' . json_encode($case['args']));
        }
    }

    /**
     * Division by zero is refused.
     */
    public function test_division_by_zero(): void {
        $this->expectException(\DivisionByZeroError::class);
        u32::div(1, 4294967296);
    }

    /**
     * A width over 32 bits is refused.
     */
    public function test_width(): void {
        $this->expectException(\RangeException::class);
        u32::truncate(1, 33);
    }
}
