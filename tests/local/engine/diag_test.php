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

namespace qtype_archlab\local\engine;

/**
 * The same vectors as the JavaScript engines of the BIOS and of faults, and the solver of the BIOS.
 *
 * @package    qtype_archlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \qtype_archlab\local\engine\bios
 * @covers \qtype_archlab\local\engine\faults
 * @covers \qtype_archlab\local\engine\diag
 */
final class diag_test extends \basic_testcase {
    /**
     * Every BIOS vector of filter_archlab.
     */
    public function test_bios_vectors(): void {
        foreach ($this->vectors()['bios'] as $i => $case) {
            $settings = bios::parse($case['text']);
            $machine = bios::machine_of($case['config']['scene']['machine']);
            $this->assertEquals($case['machine'], $machine, "case $i");
            $this->assertSame($case['parsed'], $settings === null ? null : bios::serialize($settings), "case $i");
            $this->assertEquals($case['start'], $settings === null ? null : bios::start($settings, $machine), "case $i");
            $this->assertEquals($case['refusals'], $settings === null ? null : bios::refusals($settings, $machine), "case $i");
            $this->assertEquals($case['result'], bios::check($case['config'], $settings), "case $i");
        }
    }

    /**
     * Every fault vector of filter_archlab.
     */
    public function test_fault_vectors(): void {
        foreach ($this->vectors()['faults'] as $i => $case) {
            $answer = faults::parse($case['text']);
            $this->assertSame(
                $case['parsed'],
                $answer === null ? null : faults::serialize($answer['actions'], $answer['diagnosis']),
                "case $i"
            );
            $acts = $answer === null ? null : array_map(fn($action) => faults::act($case['fault'], $action), $answer['actions']);
            $this->assertEquals($case['acts'], $acts, "case $i");
            $this->assertEquals($case['result'], faults::check($case['config'], $answer), "case $i");
        }
    }

    /**
     * The solver finds settings that meet what the vectors require, whenever there are such settings.
     */
    public function test_solver(): void {
        $solved = 0;
        foreach ($this->vectors()['bios'] as $i => $case) {
            $settings = bios::solve($case['config']);
            if ($settings === null) {
                continue;
            }
            $result = bios::check($case['config'], $settings);
            $this->assertSame($result['total'], $result['right'], "case $i");
            $solved++;
        }
        $this->assertGreaterThan(50, $solved);
        // What is asked of a computer that cannot do it has no solution.
        $config = ['scene' => ['tool' => 'setup', 'machine' => ['virt' => false]], 'spec' => ['set' => ['virtualization' => true]]];
        $this->assertNull(bios::solve($config));
    }

    /**
     * The vector cases.
     *
     * @return array
     */
    private function vectors(): array {
        return json_decode(file_get_contents(__DIR__ . '/../../fixtures/diag-vectors.json'), true);
    }
}
