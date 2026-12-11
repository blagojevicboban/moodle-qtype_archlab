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
 * Tests of the ARC-8 assembler, machine and checks.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @category   test
 */

namespace qtype_archlab\local\engine;

/**
 * The PHP engine does what the JavaScript one does.
 *
 * @covers \qtype_archlab\local\engine\asm
 * @covers \qtype_archlab\local\engine\cpu
 * @covers \qtype_archlab\local\engine\checks
 */
final class cpu_test extends \basic_testcase {
    /**
     * The vectors written by filter_archlab.
     *
     * @return array
     */
    private function vectors(): array {
        $vectors = json_decode(file_get_contents(__DIR__ . '/../../fixtures/cpu-vectors.json'), true);
        $this->assertNotEmpty($vectors);
        return $vectors;
    }

    /**
     * Every source gives the same bytes or the same errors.
     */
    public function test_assembler(): void {
        foreach ($this->vectors()['asm'] as $case) {
            $result = asm::assemble($case['source']);
            $this->assertSame($case['errors'], $result['errors'], $case['source']);
            $this->assertSame($case['size'], $result['size'], $case['source']);
            if (!$case['errors']) {
                $this->assertSame($case['bytes'], $result['bytes'], $case['source']);
            }
        }
    }

    /**
     * Every program, random ones included, ends in the same state.
     */
    public function test_programs(): void {
        foreach ($this->vectors()['programs'] as $index => $case) {
            $m = new cpu($case['bytes'], $case['timer'], $case['events']);
            $status = $m->run($case['limit']);
            $sum = 0;
            foreach ($m->memory as $i => $value) {
                $sum = ($sum + $value * ($i + 1)) % 4294967296;
            }
            $this->assertSame($case['expect'], [
                'status' => $status, 'a' => $m->a, 'b' => $m->b, 'pc' => $m->pc, 'sp' => $m->sp, 'flags' => $m->flag_byte(),
                'count' => $m->count, 'output' => $m->output, 'memory' => $sum,
                'interrupts' => array_map(fn($e) => [$e['number'], $e['returnpc'], $e['flags'], $e['sp']], $m->interrupts),
            ], "program $index");
        }
    }

    /**
     * Both checks give the same marks.
     */
    public function test_checks(): void {
        foreach ($this->vectors()['cpuRun'] as $case) {
            $result = checks::cpu_run($case['config'], ['program' => $case['program']]);
            $this->assertSame($case['result'], $result, json_encode([$case['config'], $case['program']]));
        }
        foreach ($this->vectors()['irqTrace'] as $case) {
            $result = checks::irq_trace($case['config'], $case['response']);
            $this->assertSame($case['result'], $result, json_encode($case['response']));
        }
    }
}
