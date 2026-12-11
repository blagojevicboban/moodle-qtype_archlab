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
 * Test questions of the ArchLab question type.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Test questions: an addition with overflow, a program, an interrupt and a computer.
 *
 * @package    qtype_archlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_archlab_test_helper extends question_test_helper {
    /**
     * The available test questions.
     *
     * @return string[]
     */
    public function get_test_questions() {
        return ['overflow', 'program', 'interrupt', 'assembly', 'bios', 'fault', 'schedule', 'paging', 'permission',
            'installation'];
    }

    /**
     * Form data of the question.
     *
     * @return stdClass
     */
    public function get_archlab_question_form_data_overflow() {
        $form = new stdClass();
        $form->name = 'Overflow';
        $form->questiontext = ['text' => 'Add in 8 bits.', 'format' => FORMAT_HTML];
        $form->defaultmark = 3;
        $form->generalfeedback = ['text' => '', 'format' => FORMAT_HTML];
        $form->checkmode = 'add';
        $form->checkvalue = '01111111';
        $form->checkvalue2 = '00000001';
        $form->checkfrom = 2;
        $form->checkto = 2;
        $form->checkwidth = '8';
        $form->checkflags = 1;
        $form->status = \core_question\local\bank\question_version_status::QUESTION_STATUS_READY;
        return $form;
    }

    /**
     * Form data of a program question: add two bytes of memory.
     *
     * @return stdClass
     */
    public function get_archlab_question_form_data_program() {
        $form = $this->form('Sum', 'Add M[200] and M[201] and show the sum.', 2);
        $form->checktype = 'cpu_run';
        $form->checksolution = "LDA 200\r\nADD 201\r\nOUT 2\r\nHLT";
        $form->checkwatchoutput = 1;
        $form->checkwatchmemory = '';
        $form->checktests = "200=2 201=3\r\n200=0xFA 201=10";
        $form->checkmaxsteps = '100';
        $form->checkmaxbytes = '';
        return $form;
    }

    /**
     * Form data of an interrupt question.
     *
     * @return stdClass
     */
    public function get_archlab_question_form_data_interrupt() {
        $form = $this->form('Interrupt', 'What happens when the button is pressed?', 4);
        $form->checktype = 'irq_trace';
        $form->checkprogram = ".vector 2, h\nEI\nw: JMP w\nh: IRET";
        $form->checktimer = '0';
        $form->checkevents = '3 button';
        foreach (['order', 'pc', 'flags', 'sp'] as $ask) {
            $form->{'checkask' . $ask} = 1;
        }
        return $form;
    }

    /**
     * Form data of an assembly question: an office computer.
     *
     * @return stdClass
     */
    public function get_archlab_question_form_data_assembly() {
        $form = $this->form('Office computer', 'Assemble a computer for office work.', 3);
        $form->checktype = 'build';
        $form->checkcase = 'atx_mid';
        $form->checkstock = implode("\r\n", ['board_atx_s1_d5', 'cpu_s1_6c', 'cooler_s1_tower', 'ram_d5_16', 'ram_d5_16',
            'ssd_m2_512', 'psu_550', 'gpu_pcie_8g']);
        $form->checkpurpose = 'office';
        $form->checkbudget = '900';
        $form->checkmusthavewifi = 1;
        $form->checkportshdmi = 1;
        $form->checkassembly = 'guided';
        $form->checksteporder = 1;
        return $form;
    }

    /**
     * Form data of a BIOS question: start from a USB drive that secure boot refuses.
     *
     * @return stdClass
     */
    public function get_archlab_question_form_data_bios() {
        $form = $this->form('Install from USB', 'Make the computer start from the USB drive.', 2);
        $form->checktype = 'bios_state';
        $form->checkbiosbootabledisk = 1;
        $form->checkbiosbootableusb = 1;
        $form->checkbiosunsignedusb = 1;
        $form->checkbiosvirt = 1;
        $form->checkbiosxmp = 1;
        $form->checkbiosoverclock = 1;
        $form->checkbiosstart = '{"secureBoot": true}';
        $form->checkbiosfirst = 'usb';
        $form->checkbiosfrom = 'usb';
        $form->checkbiosstable = 1;
        $form->checkbiossetvirtualization = 'on';
        return $form;
    }

    /**
     * Form data of a fault question: a computer with a black screen.
     *
     * @return stdClass
     */
    public function get_archlab_question_form_data_fault() {
        $form = $this->form('No picture', 'Find the bad part.', 2);
        $form->checktype = 'fault_id';
        $form->checkfault = 'ram_bad';
        $form->checkfaultsteps = '3';
        return $form;
    }

    /**
     * Form data of a scheduling question: round robin of three processes.
     *
     * @return stdClass
     */
    public function get_archlab_question_form_data_schedule() {
        $form = $this->form('Round robin', 'Schedule the processes.', 3);
        $form->checktype = 'schedule';
        $form->schedalgo = 'rr';
        $form->schedquantum = '4';
        $form->schedprocs = "p1 0 24\r\np2 0 3\r\np3 0 3";
        $form->schedaskorder = 1;
        $form->schedaskwait = 1;
        $form->schedaskturn = 1;
        return $form;
    }

    /**
     * Form data of a memory question: page replacement with three frames.
     *
     * @return stdClass
     */
    public function get_archlab_question_form_data_paging() {
        $form = $this->form('Page replacement', 'Count the page faults.', 2);
        $form->checktype = 'paging';
        $form->pagetool = 'paging';
        $form->pagealgo = 'lru';
        $form->pageframes = '3';
        $form->pagelist = '7 0 1 2 0 3 0 4 2 3 0 3 2 1 2 0 1 7 0 1';
        return $form;
    }

    /**
     * Form data of a permissions question: chmod and who may write.
     *
     * @return stdClass
     */
    public function get_archlab_question_form_data_permission() {
        $form = $this->form('chmod', 'What is the mode afterwards?', 2);
        $form->checktype = 'fs_perm';
        $form->fsnodes = "/srv/a.txt f ana staff 640";
        $form->fsusers = "marko: staff";
        $form->fsops = "chmod /srv/a.txt g+w";
        $form->fspath = '/srv/a.txt';
        $form->fsaskmode = 1;
        $form->fsaskaccess = 1;
        $form->fsuser = 'marko';
        $form->fsaccess = 'w';
        return $form;
    }

    /**
     * Form data of an installation question: a clean installation with one account.
     *
     * @return stdClass
     */
    public function get_archlab_question_form_data_installation() {
        $form = $this->form('Installation', 'Install OS-W 11 and add the user ana.', 3);
        $form->checktype = 'machine_state';
        $form->machinecomputer = 'new';
        $form->machinesetup = '';
        $form->machinechecks = "installed osw_11\r\nuser osw_11 ana\r\ntimezone osw_11 belgrade";
        $form->machinesolution = "fw bootfirst usb\r\nboot usb osw_11\r\ntable d1 gpt\r\ncreate d1 1 esp efi\r\n"
            . "create d1 200 ntfs system\r\ninstall system\r\naccount add ana admin -\r\nset timezone belgrade";
        $form->machineshow = 1;
        return $form;
    }

    /**
     * An installation question.
     *
     * @return qtype_archlab_question
     */
    public function make_archlab_question_installation() {
        $class = \qtype_archlab\local\check\machine_state::class;
        $config = $class::config_from_form((array) $this->get_archlab_question_form_data_installation());
        return $this->question('Installation', 'Install OS-W 11 and add the user ana.', 3, 'machine_state', $config);
    }

    /**
     * The fields every form has.
     *
     * @param string $name
     * @param string $text
     * @param int $mark
     * @return stdClass
     */
    private function form(string $name, string $text, int $mark): stdClass {
        $form = new stdClass();
        $form->name = $name;
        $form->questiontext = ['text' => $text, 'format' => FORMAT_HTML];
        $form->defaultmark = $mark;
        $form->generalfeedback = ['text' => '', 'format' => FORMAT_HTML];
        $form->status = \core_question\local\bank\question_version_status::QUESTION_STATUS_READY;
        return $form;
    }

    /**
     * The question object.
     *
     * @return qtype_archlab_question
     */
    public function make_archlab_question_overflow() {
        return $this->question('Overflow', 'Add in 8 bits.', 3, 'convert', ['mode' => 'add', 'value' => '01111111',
            'value2' => '00000001', 'flags' => true, 'from' => 2, 'to' => 2, 'width' => 8]);
    }

    /**
     * A program question.
     *
     * @return qtype_archlab_question
     */
    public function make_archlab_question_program() {
        $class = \qtype_archlab\local\check\cpu_run::class;
        $config = $class::config_from_form((array) $this->get_archlab_question_form_data_program());
        return $this->question('Sum', 'Add M[200] and M[201] and show the sum.', 2, 'cpu_run', $config);
    }

    /**
     * An interrupt question.
     *
     * @return qtype_archlab_question
     */
    public function make_archlab_question_interrupt() {
        $class = \qtype_archlab\local\check\irq_trace::class;
        $config = $class::config_from_form((array) $this->get_archlab_question_form_data_interrupt());
        return $this->question('Interrupt', 'What happens when the button is pressed?', 4, 'irq_trace', $config);
    }

    /**
     * An assembly question.
     *
     * @return qtype_archlab_question
     */
    public function make_archlab_question_assembly() {
        $class = \qtype_archlab\local\check\build::class;
        $config = $class::config_from_form((array) $this->get_archlab_question_form_data_assembly());
        return $this->question('Office computer', 'Assemble a computer for office work.', 3, 'build', $config);
    }

    /**
     * A BIOS question.
     *
     * @return qtype_archlab_question
     */
    public function make_archlab_question_bios() {
        $class = \qtype_archlab\local\check\bios_state::class;
        $config = $class::config_from_form((array) $this->get_archlab_question_form_data_bios());
        return $this->question('Install from USB', 'Make the computer start from the USB drive.', 2, 'bios_state', $config);
    }

    /**
     * A fault question.
     *
     * @return qtype_archlab_question
     */
    public function make_archlab_question_fault() {
        $class = \qtype_archlab\local\check\fault_id::class;
        $config = $class::config_from_form((array) $this->get_archlab_question_form_data_fault());
        return $this->question('No picture', 'Find the bad part.', 2, 'fault_id', $config);
    }

    /**
     * A scheduling question.
     *
     * @return qtype_archlab_question
     */
    public function make_archlab_question_schedule() {
        $class = \qtype_archlab\local\check\schedule::class;
        $config = $class::config_from_form((array) $this->get_archlab_question_form_data_schedule());
        return $this->question('Round robin', 'Schedule the processes.', 3, 'schedule', $config);
    }

    /**
     * A page replacement question.
     *
     * @return qtype_archlab_question
     */
    public function make_archlab_question_paging() {
        $class = \qtype_archlab\local\check\paging::class;
        $config = $class::config_from_form((array) $this->get_archlab_question_form_data_paging());
        return $this->question('Page replacement', 'Count the page faults.', 2, 'paging', $config);
    }

    /**
     * A permissions question.
     *
     * @return qtype_archlab_question
     */
    public function make_archlab_question_permission() {
        $class = \qtype_archlab\local\check\fs_perm::class;
        $config = $class::config_from_form((array) $this->get_archlab_question_form_data_permission());
        return $this->question('chmod', 'What is the mode afterwards?', 2, 'fs_perm', $config);
    }

    /**
     * A question with a check.
     *
     * @param string $name
     * @param string $text
     * @param int $mark
     * @param string $type
     * @param array $config
     * @return qtype_archlab_question
     */
    private function question(string $name, string $text, int $mark, string $type, array $config) {
        question_bank::load_question_definition_classes('archlab');
        $question = new qtype_archlab_question();
        test_question_maker::initialise_a_question($question);
        $question->name = $name;
        $question->questiontext = $text;
        $question->defaultmark = $mark;
        $question->qtype = question_bank::get_qtype('archlab');
        $question->checktype = $type;
        $question->config = json_encode($config);
        return $question;
    }
}
