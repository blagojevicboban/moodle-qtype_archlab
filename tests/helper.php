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
 * Test questions: an addition with overflow, with the flags asked.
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
        return ['overflow'];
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
     * The question object.
     *
     * @return qtype_archlab_question
     */
    public function make_archlab_question_overflow() {
        question_bank::load_question_definition_classes('archlab');
        $question = new qtype_archlab_question();
        test_question_maker::initialise_a_question($question);
        $question->name = 'Overflow';
        $question->questiontext = 'Add in 8 bits.';
        $question->defaultmark = 3;
        $question->qtype = question_bank::get_qtype('archlab');
        $question->checktype = 'convert';
        $question->config = json_encode(['mode' => 'add', 'value' => '01111111', 'value2' => '00000001',
            'flags' => true, 'from' => 2, 'to' => 2, 'width' => 8]);
        return $question;
    }
}
