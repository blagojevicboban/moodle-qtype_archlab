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

use qtype_archlab\local\check\base;

/**
 * ArchLab question editing form: the kind of check and its fields. The server computes the answer.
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
        global $OUTPUT, $PAGE;
        $mform->addElement('header', 'checkheader', get_string('checkheader', 'qtype_archlab'));
        $mform->setExpanded('checkheader');
        $types = [];
        foreach (base::TYPES as $type) {
            $types[$type] = get_string('type_' . $type, 'qtype_archlab');
        }
        $mform->addElement('select', 'checktype', get_string('checktype', 'qtype_archlab'), $types);
        $toolsid = 'qtype-archlab-preset-tools';
        $mform->addElement(
            'static',
            'presettools',
            get_string('presettools', 'qtype_archlab'),
            $OUTPUT->render_from_template('qtype_archlab/preset_tools', ['id' => $toolsid])
        );
        $PAGE->requires->js_call_amd('qtype_archlab/edit', 'init', [$toolsid]);
        foreach (base::TYPES as $type) {
            $class = get_class(base::create($type));
            foreach ($class::add_elements($mform) as $name) {
                $mform->hideIf($name, 'checktype', 'neq', $type);
            }
        }

        $mform->addElement(
            'advcheckbox',
            'aihints',
            get_string('aihints', 'qtype_archlab'),
            get_string('aihints_desc', 'qtype_archlab')
        );
        $mform->addHelpButton('aihints', 'aihints', 'qtype_archlab');
        $mform->setDefault('aihints', 0);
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
            $question->checktype = $question->options->checktype;
            $class = get_class(base::create($question->checktype));
            $config = json_decode($question->options->config, true) ?: [];
            foreach ($class::form_from_config($config) as $name => $value) {
                $question->$name = $value;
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
        $class = get_class(base::create($fromform['checktype'] ?? 'convert'));
        return parent::validation($fromform, $files) + $class::form_errors($fromform);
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
