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
 * Tests of the installation engine.
 *
 * @package    qtype_archlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * The same vectors as the JavaScript engine of installation.
 *
 * @package    qtype_archlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \qtype_archlab\local\engine\install
 */
final class install_test extends \basic_testcase {
    /**
     * Every command is refused or done as in JavaScript, with the same state and the same verdicts.
     */
    public function test_vectors(): void {
        $path = __DIR__ . '/../../fixtures/install-vectors.json';
        $vectors = json_decode(file_get_contents($path), true, 32, JSON_THROW_ON_ERROR);
        foreach ($vectors as $i => $case) {
            $state = install::prepare($case['scene']);
            $refused = [];
            foreach ($case['commands'] as $line) {
                $refused[] = install::apply($state, $line);
            }
            $this->assertSame($case['expected']['refused'], $refused, "case $i");
            $this->assertEquals($case['expected']['state'], $state, "case $i");
            $config = ['scene' => $case['scene'], 'spec' => ['checks' => $case['checks']]];
            $this->assertSame($case['expected']['results'], install::check($config, $case['commands'])['results'], "case $i");
        }
    }

    /**
     * An assertion that cannot be read is never met.
     */
    public function test_unknown_assertion(): void {
        $this->assertNull(install::parse_check('installed osw_12'));
        $this->assertNull(install::parse_check("table d1 gpt\nextra"));
        $this->assertSame(['type' => 'swap', 'args' => ['2']], install::parse_check('  swap  2 '));
        $this->assertSame([false], install::evaluate(install::initial('new'), ['nonsense'])['results']);
        $this->assertGreaterThanOrEqual(40, count(install::check_types()));
    }
}
