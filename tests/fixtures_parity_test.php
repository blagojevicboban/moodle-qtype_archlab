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
 * Verifies that shared JS/PHP golden vector fixtures match filter_archlab.
 *
 * @package    qtype_archlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab;

/**
 * Fixture parity tests between qtype_archlab and filter_archlab.
 *
 * @package    qtype_archlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class fixtures_parity_test extends \basic_testcase {
    /**
     * Every golden vector file in qtype_archlab matches the copy in filter_archlab when present.
     */
    public function test_golden_vectors_match_filter(): void {
        global $CFG;
        $qdir = $CFG->dirroot . '/question/type/archlab/tests/fixtures';
        $fdir = $CFG->dirroot . '/filter/archlab/tests/fixtures';
        if (!is_dir($fdir)) {
            $this->markTestSkipped('filter_archlab fixtures directory is not installed.');
        }
        $files = glob($qdir . '/*-vectors.json');
        $this->assertNotEmpty($files);
        foreach ($files as $qfile) {
            $name = basename($qfile);
            $ffile = $fdir . '/' . $name;
            $this->assertFileExists($ffile, "Missing $name in filter_archlab/tests/fixtures");
            $this->assertSame(
                sha1_file($ffile),
                sha1_file($qfile),
                "Fixture $name differs between filter_archlab and qtype_archlab."
            );
        }
    }
}
