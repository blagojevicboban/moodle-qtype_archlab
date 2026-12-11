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
 * Test questions: an addition with overflow, a program and an interrupt.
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
        return ['overflow', 'program', 'interrupt'];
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
