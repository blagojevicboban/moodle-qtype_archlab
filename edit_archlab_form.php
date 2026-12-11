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
 * Editing form for ArchLab questions.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_archlab\local\engine\convert;

/**
 * ArchLab question editing form: what is checked and the given numbers. The server computes the answer.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_archlab_edit_form extends question_edit_form {
    /**
     * Add the ArchLab fields.
     *
     * @param MoodleQuickForm $mform
     */
    protected function definition_inner($mform) {
        $mform->addElement('header', 'convertheader', get_string('convertheader', 'qtype_archlab'));
        $modes = [];
        foreach (convert::MODES as $mode) {
            $modes[$mode] = get_string('mode_' . $mode, 'qtype_archlab');
        }
        $bases = array_combine(convert::BASES, convert::BASES);
        $mform->addElement('select', 'checkmode', get_string('checkmode', 'qtype_archlab'), $modes);
        $mform->addElement('text', 'checkvalue', get_string('checkvalue', 'qtype_archlab'), ['size' => 36]);
        $mform->setType('checkvalue', PARAM_RAW_TRIMMED);
        $mform->addElement('text', 'checkvalue2', get_string('checkvalue2', 'qtype_archlab'), ['size' => 36]);
        $mform->setType('checkvalue2', PARAM_RAW_TRIMMED);
        $mform->addElement('select', 'checkfrom', get_string('checkfrom', 'qtype_archlab'), $bases);
        $mform->setDefault('checkfrom', 10);
        $mform->addElement('select', 'checkto', get_string('checkto', 'qtype_archlab'), $bases);
        $mform->setDefault('checkto', 2);
        $mform->addElement('text', 'checkwidth', get_string('checkwidth', 'qtype_archlab'), ['size' => 4]);
        $mform->setType('checkwidth', PARAM_RAW_TRIMMED);
        $mform->setDefault('checkwidth', 8);
        $mform->addElement('advcheckbox', 'checkflags', get_string('checkflags', 'qtype_archlab'));
        $mform->hideIf('checkvalue2', 'checkmode', 'in', ['base', 'twos', 'signed']);
        $mform->hideIf('checkflags', 'checkmode', 'in', ['base', 'twos', 'signed']);
        $mform->hideIf('checkwidth', 'checkmode', 'eq', 'base');
        $mform->hideIf('checkfrom', 'checkmode', 'eq', 'twos');
        $mform->hideIf('checkto', 'checkmode', 'eq', 'signed');
    }

    /**
     * Fill the fields from the stored definition.
     *
     * @param stdClass $question
     * @return stdClass
     */
    protected function data_preprocessing($question) {
        $question = parent::data_preprocessing($question);
        if (isset($question->options->config)) {
            $config = json_decode($question->options->config, true) ?: [];
            foreach (['mode', 'value', 'value2', 'from', 'to', 'width', 'flags'] as $key) {
                if (isset($config[$key])) {
                    $question->{'check' . $key} = $config[$key];
                }
            }
        }
        return $question;
    }

    /**
     * The definition must be solvable.
     *
     * @param array $fromform
     * @param array $files
     * @return array errors by field
     */
    public function validation($fromform, $files) {
        $errors = parent::validation($fromform, $files);
        foreach (convert::solve(qtype_archlab::convert_from_form($fromform))['errors'] as $code) {
            $field = $code === 'mode' ? 'checkmode' : 'check' . $code;
            $errors[$field] = get_string($code === 'mode' ? 'required' : 'error_' . $code, $code === 'mode' ? '' : 'qtype_archlab');
        }
        return $errors;
    }

    /**
     * Question type identifier.
     *
     * @return string
     */
    public function qtype(): string {
        return 'archlab';
    }
}
