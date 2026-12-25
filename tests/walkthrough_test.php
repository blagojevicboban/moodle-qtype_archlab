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
     * A program is run on every test; each test passed gives its part of the mark.
     */
    public function test_program_attempt(): void {
        $question = \test_question_maker::make_question('archlab', 'program');
        $this->start_attempt_at_question($question, 'deferredfeedback', 2);
        $this->assertStringContainsString('<textarea', $this->quba->render_question($this->slot, $this->displayoptions));

        // Right for 2 + 3 only.
        $this->process_submission(['program' => "LDA #5\nOUT 2\nHLT"]);
        $this->finish();
        $this->check_current_mark(1.0);
        $html = $this->quba->render_question($this->slot, $this->displayoptions);
        $this->assertStringContainsString(
            get_string('testspassed', 'qtype_archlab', (object) ['right' => 1, 'total' => 2]),
            $html
        );
        $this->assertSame([1.0, \question_state::$gradedright], $question->grade_response($question->get_correct_response()));
        $this->assertSame([0.0, \question_state::$gradedwrong], $question->grade_response(['program' => 'NOPE']));
        $this->assertFalse($question->is_complete_response(['program' => str_repeat('x', 4001)]));
    }

    /**
     * The order of the steps and the three values of the stack are four parts of the mark.
     */
    public function test_interrupt_attempt(): void {
        $question = \test_question_maker::make_question('archlab', 'interrupt');
        $right = $question->get_correct_response();
        $this->assertSame('finish', $right['step1']);
        $this->assertSame('resume', $right['step9']);
        $this->start_attempt_at_question($question, 'deferredfeedback', 4);
        $html = $this->quba->render_question($this->slot, $this->displayoptions);
        $this->assertStringContainsString(get_string('eventbutton', 'qtype_archlab', 3), $html);
        $this->assertStringContainsString(get_string('irq_save_pc', 'filter_archlab'), $html);

        $this->process_submission(['step1' => 'resume', 'step9' => 'finish'] + $right);
        $this->finish();
        $this->check_current_mark(3.0);
        $this->assertSame([1.0, \question_state::$gradedright], $question->grade_response($right));
    }

    /**
     * What was put in is replayed on the server; a missing cable loses only its part of the mark.
     */
    public function test_assembly_attempt(): void {
        $question = \test_question_maker::make_question('archlab', 'assembly');
        $right = $question->get_correct_response();
        $this->assertStringStartsWith('standoffs@standoffs,', $right['assembly']);
        $this->start_attempt_at_question($question, 'deferredfeedback', 3);
        $html = $this->quba->render_question($this->slot, $this->displayoptions);
        $this->assertStringContainsString('data-region="workspace"', $html);

        // Without the front panel: the ten other required things of the fifteen parts of the mark.
        $this->process_submission(['assembly' => str_replace(',cable_front@front', '', $right['assembly'])]);
        $this->finish();
        $this->check_current_mark(3.0 * 10 / 15);
        $this->assertSame([1.0, \question_state::$gradedright], $question->grade_response($right));
        $this->assertSame([0.0, \question_state::$gradedwrong], $question->grade_response(['assembly' => 'nonsense']));
        $this->assertStringContainsString(get_string('supply_paste', 'filter_archlab'), $question->summarise_response($right));
    }

    /**
     * The BIOS settings are judged by what the computer does; the model answer is a right one.
     */
    public function test_bios_attempt(): void {
        $question = \test_question_maker::make_question('archlab', 'bios');
        $right = $question->get_correct_response();
        $this->assertNotEmpty($right['settings']);
        $this->start_attempt_at_question($question, 'deferredfeedback', 2);
        $html = $this->quba->render_question($this->slot, $this->displayoptions);
        $this->assertStringContainsString('data-region="workspace"', $html);
        $this->assertSame([1.0, \question_state::$gradedright], $question->grade_response($right));
        // The defaults only keep the computer stable: one of the four things asked for.
        $default = local\engine\bios::serialize(local\engine\bios::with_defaults());
        $this->assertSame([0.25, \question_state::$gradedpartial], $question->grade_response(['settings' => $default]));
        $this->process_submission(['settings' => $right['settings']]);
        $this->finish();
        $this->check_current_mark(2.0);
        $this->assertStringContainsString(get_string('boot_usb', 'filter_archlab'), $question->summarise_response($right));
        $this->assertFalse($question->is_complete_response(['settings' => 'nonsense']));
    }

    /**
     * The fault is found by naming the bad part; the second mark is for doing it in few steps.
     */
    public function test_fault_attempt(): void {
        $question = \test_question_maker::make_question('archlab', 'fault');
        $this->assertSame([1.0, \question_state::$gradedright], $question->grade_response($question->get_correct_response()));
        $slow = local\engine\faults::serialize(['rails', 'smart', 'swap:ram'], 'ram');
        $this->assertSame([0.5, \question_state::$gradedpartial], $question->grade_response(['report' => $slow]));
        $wrong = local\engine\faults::serialize([], 'gpu');
        $this->assertSame([0.0, \question_state::$gradedwrong], $question->grade_response(['report' => $wrong]));
        $this->assertFalse($question->is_complete_response(['report' => local\engine\faults::serialize([], '')]));
        $summary = $question->summarise_response($question->get_correct_response());
        $this->assertStringContainsString(get_string('fpart_ram', 'filter_archlab'), $summary);
    }

    /**
     * The editing forms of the BIOS and the fault: what they refuse and what they keep.
     */
    public function test_bios_and_fault_form_errors(): void {
        $helper = new \qtype_archlab_test_helper();
        $data = (array) $helper->get_archlab_question_form_data_bios();
        $class = local\check\bios_state::class;
        $this->assertSame([], $class::form_errors($data));
        $config = $class::config_from_form($data);
        $this->assertSame([], local\schema::validate(json_decode(json_encode($config))));
        $this->assertSame($config, $class::config_from_form($class::form_from_config($config)));
        $this->assertArrayHasKey('checkbiosstart', $class::form_errors(['checkbiosstart' => '{"fan": "turbo"}'] + $data));
        $this->assertArrayHasKey('checkbiossetdate', $class::form_errors(['checkbiossetdate' => '2026-02-30'] + $data));
        // Nobody can start from a drive the computer cannot start from, and nothing is required of an empty form.
        $this->assertArrayHasKey('checkbiosstable', $class::form_errors(['checkbiosbootableusb' => 0] + $data));
        $none = ['checkbiosfirst' => '', 'checkbiosfrom' => '', 'checkbiosstable' => 0, 'checkbiossetvirtualization' => ''];
        $empty = $none + $data;
        $this->assertArrayHasKey('checkbiosstable', $class::form_errors($empty));

        $data = (array) $helper->get_archlab_question_form_data_fault();
        $class = local\check\fault_id::class;
        $this->assertSame([], $class::form_errors($data));
        $config = $class::config_from_form($data);
        $this->assertSame([], local\schema::validate(json_decode(json_encode($config))));
        $this->assertSame($config, $class::config_from_form($class::form_from_config($config)));
        $message = get_string('error_maxsteps', 'qtype_archlab');
        $this->assertSame(['checkfaultsteps' => $message], $class::form_errors(['checkfaultsteps' => '81'] + $data));
        $this->assertArrayNotHasKey('spec', $class::config_from_form(['checkfaultsteps' => ''] + $data));
    }

    /**
     * The editing form of an assembly question: unknown parts, a wrong amount and requirements nobody can meet.
     */
    public function test_assembly_form_errors(): void {
        $data = (array) (new \qtype_archlab_test_helper())->get_archlab_question_form_data_assembly();
        $class = local\check\build::class;
        $this->assertSame([], $class::form_errors($data));
        $config = $class::config_from_form($data);
        $this->assertSame([], local\schema::validate(json_decode(json_encode($config))));
        $this->assertSame($config, $class::config_from_form($class::form_from_config($config)));
        $this->assertSame(90000, $config['spec']['budgetMinor']);
        $this->assertSame(90050, $class::config_from_form(['checkbudget' => '900,5'] + $data)['spec']['budgetMinor']);

        $bad = ['checkstock' => 'toaster', 'checkbudget' => 'cheap'];
        foreach ($bad as $field => $value) {
            $this->assertArrayHasKey($field, $class::form_errors([$field => $value] + $data));
        }
        $this->assertArrayHasKey('checkstock', $class::form_errors(['checkbudget' => '100'] + $data));
        $this->assertArrayHasKey('checkstock', $class::form_errors(['checkstock' => ''] + $data));
    }

    /**
     * The editing form refuses what cannot be graded and keeps what it stored.
     */
    public function test_form_errors(): void {
        $helper = new \qtype_archlab_test_helper();
        foreach (['overflow' => 'convert', 'program' => 'cpu_run', 'interrupt' => 'irq_trace'] as $name => $type) {
            $data = (array) $helper->{'get_archlab_question_form_data_' . $name}();
            $check = local\check\base::create($type);
            $class = get_class($check);
            $this->assertSame([], $class::form_errors($data), $name);
            $config = $class::config_from_form($data);
            $this->assertSame($config, $class::config_from_form($class::form_from_config($config)), $name);
        }

        $program = (array) $helper->get_archlab_question_form_data_program();
        $bad = ['checksolution' => 'w: JMP w', 'checktests' => '300=1', 'checkwatchmemory' => 'x', 'checkmaxsteps' => '0'];
        foreach ($bad as $field => $value) {
            $errors = local\check\cpu_run::form_errors([$field => $value] + $program);
            $this->assertArrayHasKey($field, $errors);
        }
        $this->assertArrayHasKey('checkwatchoutput', local\check\cpu_run::form_errors(['checkwatchoutput' => 0] + $program));
        $this->assertArrayHasKey('checkmaxbytes', local\check\cpu_run::form_errors(['checkmaxbytes' => '3'] + $program));

        $interrupt = (array) $helper->get_archlab_question_form_data_interrupt();
        foreach (['checkprogram' => 'HLT', 'checkevents' => 'key', 'checktimer' => '300'] as $field => $value) {
            $errors = local\check\irq_trace::form_errors([$field => $value] + $interrupt);
            $this->assertArrayHasKey($field, $errors);
        }
    }

    /**
     * The three operating system checks: the right answer, a partly right one, a wrong one, and what the forms refuse.
     */
    public function test_operating_system_checks(): void {
        $question = \test_question_maker::make_question('archlab', 'schedule');
        $this->assertSame([1.0, \question_state::$gradedright], $question->grade_response($question->get_correct_response()));
        $right = $question->get_correct_response();
        $partial = ['wait' => '999'] + $right;
        $this->assertSame([2 / 3, \question_state::$gradedpartial], $question->grade_response($partial));
        $this->assertFalse($question->is_complete_response(['order' => '', 'wait' => '', 'turn' => '']));

        $question = \test_question_maker::make_question('archlab', 'paging');
        $this->assertSame(['faults' => '12', 'frames' => '1,0,7'], $question->get_correct_response());
        $half = $question->grade_response(['faults' => '12', 'frames' => '0,1,7']);
        $this->assertSame([0.5, \question_state::$gradedpartial], $half);

        $question = \test_question_maker::make_question('archlab', 'permission');
        $this->assertSame(['mode' => '660', 'access' => 'yes'], $question->get_correct_response());
        $this->assertSame([0.5, \question_state::$gradedpartial], $question->grade_response(['mode' => '0660', 'access' => 'no']));

        // The controls show the statement and the fields to answer.
        foreach (['schedule' => 'p3', 'paging' => '7 0 1', 'permission' => '/srv/a.txt'] as $name => $text) {
            $q = \test_question_maker::make_question('archlab', $name);
            $this->start_attempt_at_question($q, 'deferredfeedback', 1);
            $html = $this->quba->render_question($this->slot, $this->displayoptions);
            $this->assertStringContainsString($text, $html, $name);
            $this->assertStringContainsString('<input', $html, $name);
        }

        $helper = new \qtype_archlab_test_helper();
        $class = local\check\schedule::class;
        $data = (array) $helper->get_archlab_question_form_data_schedule();
        $this->assertSame([], $class::form_errors($data));
        $this->assertArrayHasKey('schedprocs', $class::form_errors(['schedprocs' => "p1 0 x"] + $data));
        $this->assertArrayHasKey('schedprocs', $class::form_errors(['schedprocs' => "p1 0 3\np1 1 2"] + $data));
        $class = local\check\paging::class;
        $data = (array) $helper->get_archlab_question_form_data_paging();
        $this->assertSame([], $class::form_errors($data));
        $this->assertArrayHasKey('pagelist', $class::form_errors(['pageframes' => '0'] + $data));
        $class = local\check\fs_perm::class;
        $data = (array) $helper->get_archlab_question_form_data_permission();
        $this->assertSame([], $class::form_errors($data));
        $this->assertArrayHasKey('fspath', $class::form_errors(['fspath' => '/nope'] + $data));
        $this->assertArrayHasKey('fsuser', $class::form_errors(['fsuser' => 'zed'] + $data));
        $this->assertArrayHasKey('fsnodes', $class::form_errors(['fsops' => 'chmod /srv/a.txt 9'] + $data));
    }

    /**
     * A saved program question is loaded and graded as it was written.
     */
    public function test_save_program_and_interrupt(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $category = $generator->create_question_category();
        $types = ['program' => 'cpu_run', 'interrupt' => 'irq_trace', 'assembly' => 'build', 'bios' => 'bios_state',
            'fault' => 'fault_id', 'schedule' => 'schedule', 'paging' => 'paging',
            'permission' => 'fs_perm'];
        foreach ($types as $name => $type) {
            $saved = $generator->create_question('archlab', $name, ['category' => $category->id]);
            $loaded = \question_bank::load_question($saved->id);
            $this->assertSame($type, $loaded->checktype);
            $this->assertSame([1.0, \question_state::$gradedright], $loaded->grade_response($loaded->get_correct_response()));
            $data = \question_bank::load_question_data($saved->id);
            $this->assertNotEmpty(\question_bank::get_qtype('archlab')->get_possible_responses($data));
            $xml = (new \qformat_xml())->writequestion($data);
            $this->assertStringContainsString('<checktype><text>' . $type . '</text></checktype>', $xml);
        }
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
        $this->assertStringContainsString('<checktype><text>convert</text></checktype>', $xml);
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

    /**
     * The commands are carried out on the server; each assertion met is its part of the mark. The solution stays there.
     */
    public function test_installation_attempt(): void {
        $question = \test_question_maker::make_question('archlab', 'installation');
        $right = $question->get_correct_response();
        $this->start_attempt_at_question($question, 'deferredfeedback', 3);
        $html = $this->quba->render_question($this->slot, $this->displayoptions);
        $this->assertStringContainsString('data-region="workspace"', $html);
        $this->assertStringContainsString('installed osw_11', $html);
        $this->assertStringNotContainsString('fw bootfirst usb', $html);

        // Without the time zone: two of the three assertions.
        $this->process_submission(['commands' => str_replace(';set timezone belgrade', '', $right['commands'])]);
        $this->finish();
        $this->check_current_mark(2.0);
        $this->assertSame([1.0, \question_state::$gradedright], $question->grade_response($right));
        $this->assertSame([0.0, \question_state::$gradedwrong], $question->grade_response(['commands' => 'nonsense']));
        $this->assertFalse($question->is_complete_response(['commands' => ' ; ']));
        $this->assertStringContainsString('install system', $question->summarise_response($right));
    }

    /**
     * The form of an installation refuses a solution that does not work and assertions that are already true.
     */
    public function test_installation_form_errors(): void {
        $helper = new \qtype_archlab_test_helper();
        $data = (array) $helper->get_archlab_question_form_data_installation();
        $class = local\check\machine_state::class;
        $this->assertSame([], $class::form_errors($data));
        $this->assertSame($data['machineshow'], $class::form_from_config($class::config_from_form($data))['machineshow']);

        $errors = $class::form_errors(['machinesolution' => "fw bootfirst usb\nboot usb osw_12"] + $data);
        $this->assertStringContainsString('2', $errors['machinesolution']);
        $this->assertArrayHasKey('machinesolution', $class::form_errors(['machinesolution' => 'fw bootfirst usb'] + $data));
        $this->assertArrayHasKey('machinechecks', $class::form_errors(['machinechecks' => 'installed os2'] + $data));
        $this->assertArrayHasKey('machinechecks', $class::form_errors(['machinechecks' => 'bootfirst disk'] + $data));
        $this->assertArrayHasKey('machinesetup', $class::form_errors(['machinesetup' => 'install system'] + $data));
    }

    /**
     * A question can ask for an explanation: it is kept and shown, and does not change the mark.
     */
    public function test_report_is_kept_and_not_marked(): void {
        $helper = new \qtype_archlab_test_helper();
        foreach (['assembly' => 'build', 'installation' => 'machine_state'] as $name => $type) {
            $data = (array) $helper->{"get_archlab_question_form_data_{$name}"}();
            $data[$type === 'build' ? 'checkreport' : 'machinereport'] = 1;
            $class = local\check\base::create($type)::class;
            $config = $class::config_from_form($data);
            $this->assertTrue($config['constraints']['report']);
            $this->assertSame(1, $class::form_from_config($config)[$type === 'build' ? 'checkreport' : 'machinereport']);
            $this->assertSame([], $class::form_errors($data));

            $question = \test_question_maker::make_question('archlab', $name);
            $question->config = json_encode($config);
            $right = $question->get_correct_response();
            $this->assertArrayHasKey('why', $question->get_expected_data());
            $this->assertTrue($question->is_complete_response($right));
            $this->assertFalse($question->is_complete_response(['why' => ''] + $right));
            $this->assertFalse($question->is_complete_response(['why' => str_repeat('a', 4001)] + $right));
            $this->assertSame([1.0, \question_state::$gradedright], $question->grade_response(['why' => '<b>x</b>'] + $right));
            $this->assertStringContainsString('<b>x</b>', $question->summarise_response(['why' => '<b>x</b>'] + $right));
        }
    }

    /**
     * The explanation is written into the page as text, never as HTML.
     */
    public function test_report_field_is_escaped(): void {
        $question = \test_question_maker::make_question('archlab', 'assembly');
        $config = json_decode($question->config, true);
        $config['constraints']['report'] = true;
        $question->config = json_encode($config);
        $right = $question->get_correct_response();
        $this->start_attempt_at_question($question, 'deferredfeedback', 3);
        $this->process_submission(['why' => '</textarea><script>x</script>'] + $right);
        $html = $this->quba->render_question($this->slot, $this->displayoptions);
        $this->assertStringContainsString('<textarea', $html);
        $this->assertStringNotContainsString('<script>x</script>', $html);
    }

    /**
     * Parts that are already in must go in, and must leave something to put right.
     */
    public function test_parts_already_in(): void {
        $data = (array) (new \qtype_archlab_test_helper())->get_archlab_question_form_data_assembly();
        $class = local\check\build::class;
        $data['checksetup'] = "standoffs@standoffs\r\nboard_atx_s1_d5@board";
        $this->assertSame([], $class::form_errors($data));
        $config = $class::config_from_form($data);
        $this->assertSame(['standoffs@standoffs', 'board_atx_s1_d5@board'], $config['scene']['setup']);
        $this->assertSame([], local\schema::validate(json_decode(json_encode($config))));
        $this->assertSame($data['checksetup'], str_replace("\n", "\r\n", $class::form_from_config($config)['checksetup']));

        $this->assertArrayHasKey('checksetup', $class::form_errors(['checksetup' => 'cpu_s1_6c@cpu'] + $data));
        $solved = (new local\check\build($class::config_from_form($data)))->model_answer()['assembly'];
        $whole = str_replace(',', "\n", $solved);
        $this->assertArrayHasKey('checksetup', $class::form_errors(['checksetup' => $whole] + $data));
    }
}
