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
 * The same vectors as the JavaScript engines of scheduling, memory and file permissions.
 *
 * @package    qtype_archlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \qtype_archlab\local\engine\sched
 * @covers \qtype_archlab\local\engine\memory
 * @covers \qtype_archlab\local\engine\fs
 */
final class os_test extends \basic_testcase {
    /**
     * Every scheduling vector.
     */
    public function test_sched_vectors(): void {
        $vectors = $this->vectors();
        foreach ($vectors['sched'] as $i => $case) {
            $run = sched::simulate(sched::normalize($case['scene']));
            $this->assertEquals($case['result'], $run, "case $i");
        }
        foreach ($vectors['badSched'] as $i => $scene) {
            $this->assertNull(sched::normalize($scene), "bad case $i");
        }
    }

    /**
     * Every memory vector.
     */
    public function test_memory_vectors(): void {
        $vectors = $this->vectors();
        foreach ($vectors['memory'] as $i => $case) {
            $scene = memory::normalize($case['scene']);
            $this->assertNotNull($scene, "case $i");
            $run = match ($scene['tool']) {
                'paging' => memory::paging($scene),
                'translate' => memory::translate($scene),
                default => memory::cache($scene),
            };
            $this->assertEquals($case['result'], $run, "case $i");
        }
        foreach ($vectors['badMem'] as $i => $scene) {
            $this->assertNull(memory::normalize($scene), "bad case $i");
        }
    }

    /**
     * Every permission vector: the nodes after the operations and who can do what.
     */
    public function test_fs_vectors(): void {
        $vectors = $this->vectors();
        foreach ($vectors['fs'] as $i => $case) {
            $scene = fs::normalize($case['scene']);
            $nodes = $scene ? fs::apply($scene) : null;
            $this->assertSame($case['ok'], $nodes !== null, "case $i");
            if (!$nodes) {
                continue;
            }
            $this->assertEquals($case['nodes'], $nodes, "case $i");
            $access = [];
            foreach (array_merge(array_keys($scene['users']), ['root', 'nobody']) as $user) {
                $row = [];
                foreach ($nodes as $node) {
                    $row[] = array_map(fn($a) => fs::can($node, $user, $scene['users'][$user] ?? [], $a), fs::ACCESS);
                }
                $access[] = ['user' => $user, 'access' => $row];
            }
            $this->assertEquals($case['access'], $access, "case $i");
        }
        foreach ($vectors['modes'] as $i => $case) {
            $this->assertSame($case['result'], fs::chmod($case['start'], $case['text']), "mode $i");
        }
    }

    /**
     * Every check: what is expected and how responses are graded.
     */
    public function test_checks(): void {
        $classes = ['schedule' => sched::class, 'paging' => memory::class, 'fs_perm' => fs::class];
        foreach ($this->vectors()['checks'] as $i => $case) {
            $class = $classes[$case['kind']];
            $this->assertEquals($case['expected'], $class::expected($case['config']), "check $i");
            foreach ($case['results'] ?? [] as $j => $variant) {
                $this->assertEquals($variant['result'], $class::check($case['config'], $variant['response']), "check $i/$j");
            }
        }
    }

    /**
     * The vector cases.
     *
     * @return array
     */
    private function vectors(): array {
        return json_decode(file_get_contents(__DIR__ . '/../../fixtures/os-vectors.json'), true);
    }
}
