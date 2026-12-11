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
 * A question from the form to the grade.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @category   test
 */

namespace qtype_archlab;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');
require_once($CFG->dirroot . '/question/format/xml/format.php');

/**
 * Saving, grading and exporting an ArchLab question.
 *
 * @covers \qtype_archlab
 * @covers \qtype_archlab_question
 * @covers \qtype_archlab_renderer
 */
final class walkthrough_test extends \qbehaviour_walkthrough_test_base {
    /**
     * Partial credit for the flags.
     */
    public function test_attempt(): void {
        $question = \test_question_maker::make_question('archlab', 'overflow');
        $this->start_attempt_at_question($question, 'deferredfeedback', 3);
        $html = $this->quba->render_question($this->slot, $this->displayoptions);
        $this->assertStringContainsString('Add in 8 bits.', $html);
        $this->assertStringContainsString(get_string('overflow', 'qtype_archlab'), $html);

        $this->process_submission(['answer' => '1000 0000', 'carry' => '1', 'overflow' => '1']);
        $this->finish();
        $this->check_current_mark(2.0);
        $this->assertSame(
            ['answer' => '10000000', 'carry' => '0', 'overflow' => '1'],
            $question->get_correct_response()
        );
    }

    /**
     * The form fields are stored as one definition, which the XML export carries.
     */
    public function test_save_and_export(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $category = $generator->create_question_category();
        $saved = $generator->create_question('archlab', 'overflow', ['category' => $category->id]);

        $data = \question_bank::load_question_data($saved->id);
        $config = json_decode($data->options->config, true);
        $this->assertSame('add', $config['mode']);
        $this->assertSame(8, $config['width']);
        $this->assertTrue($config['flags']);

        $xml = (new \qformat_xml())->writequestion($data);
        $this->assertStringContainsString('<checktype>convert</checktype>', $xml);
        $this->assertStringContainsString('01111111', $xml);

        $loaded = \question_bank::load_question($saved->id);
        $this->assertSame([1.0, \question_state::$gradedright], $loaded->grade_response($loaded->get_correct_response()));
        $this->assertArrayHasKey('archlab', \question_bank::get_creatable_qtypes());
    }

    /**
     * Backup and restore keep the definition: duplicating a quiz copies its question bank.
     */
    public function test_backup_and_restore(): void {
        global $CFG, $DB, $USER;
        require_once($CFG->dirroot . '/course/lib.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $quiz = $this->getDataGenerator()->create_module('quiz', ['course' => $course->id]);
        $context = \context_module::instance($quiz->cmid);
        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $category = $generator->create_question_category(['contextid' => $context->id]);
        $generator->create_question('archlab', 'overflow', ['category' => $category->id, 'createdby' => $USER->id]);
        $before = $DB->get_records('qtype_archlab_options');
        $this->assertCount(1, $before);

        duplicate_module($course, get_fast_modinfo($course)->get_cm($quiz->cmid));

        $after = $DB->get_records('qtype_archlab_options', null, 'id');
        $this->assertCount(2, $after);
        $this->assertSame(reset($after)->config, end($after)->config);
        $this->assertNotSame(reset($after)->questionid, end($after)->questionid);
    }
}
