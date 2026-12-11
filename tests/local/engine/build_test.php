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
 * Tests of the assembly engine.
 *
 * @package    qtype_archlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * The same vectors as the JavaScript engine, and the solver.
 *
 * @covers \qtype_archlab\local\engine\build
 * @covers \qtype_archlab\local\engine\catalog
 * @covers \qtype_archlab\local\engine\solver
 */
final class build_test extends \basic_testcase {
    /**
     * Every vector of filter_archlab.
     */
    public function test_vectors(): void {
        foreach ($this->vectors() as $case) {
            $entries = build::parse($case['build']);
            $this->assertEquals($case['result'], build::check($case['config'], $entries), $case['name']);
            $this->assertSame($case['build'], build::serialize(build::replay($case['config'], $entries)), $case['name']);
            foreach ($case['refused'] as $refused) {
                $this->assertSame(
                    $refused['reason'],
                    build::refusal(
                        $case['config'],
                        array_slice($entries, 0, $refused['after']),
                        build::parse($refused['entry'])[0]
                    ),
                    $case['name'] . ': ' . $refused['entry']
                );
            }
        }
    }

    /**
     * The scenarios of the vectors, the ready exercises, can all be solved with full marks.
     */
    public function test_solver(): void {
        $configs = [];
        foreach ($this->vectors() as $case) {
            $configs[json_encode($case['config'])] = $case['config'];
        }
        foreach ($configs as $config) {
            $build = solver::solve($config);
            $this->assertNotNull($build, $config['preset']);
            $result = build::check($config, $build);
            $this->assertSame($result['total'], $result['right']);
        }
        $config = reset($configs);
        $config['spec']['budgetMinor'] = 100;
        $this->assertNull(solver::solve($config));
    }

    /**
     * The vector cases.
     *
     * @return array
     */
    private function vectors(): array {
        return json_decode(file_get_contents(__DIR__ . '/../../fixtures/build-vectors.json'), true);
    }
}
