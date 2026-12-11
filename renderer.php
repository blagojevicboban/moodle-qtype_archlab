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
 * ArchLab question renderer class.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Renders an ArchLab question: the question text and the answer fields.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_archlab_renderer extends qtype_renderer {
    /**
     * The question text and the answer fields.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string
     */
    public function formulation_and_controls(question_attempt $qa, question_display_options $options): string {
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        $config = $question->definition();
        $output = html_writer::tag('div', $question->format_questiontext($qa), ['class' => 'qtext']);
        $fields = '';
        foreach ($question->response_names() as $name) {
            $id = $qa->get_qt_field_name($name);
            $value = (string) ($response[$name] ?? '');
            if ($name === 'answer') {
                $label = ($config['mode'] ?? '') === 'signed'
                    ? get_string('answer_decimal', 'qtype_archlab')
                    : get_string('answer_base', 'qtype_archlab', $config['to'] ?? '');
                $attributes = ['type' => 'text', 'name' => $id, 'id' => $id, 'value' => $value, 'size' => 36,
                    'class' => 'form-control d-inline-block w-auto', 'autocomplete' => 'off', 'spellcheck' => 'false'];
                if ($options->readonly) {
                    $attributes['readonly'] = 'readonly';
                }
                $control = html_writer::empty_tag('input', $attributes);
            } else {
                $label = get_string($name, 'qtype_archlab');
                $attributes = ['id' => $id, 'class' => 'custom-select form-select w-auto d-inline-block'];
                if ($options->readonly) {
                    $attributes['disabled'] = 'disabled';
                }
                $control = html_writer::select(['0' => '0', '1' => '1'], $id, $value, ['' => '-'], $attributes);
            }
            $fields .= html_writer::div(html_writer::label($label, $id, false, ['class' => 'me-2']) . $control, 'mb-2');
        }
        if ($options->correctness && $question->is_gradable_response($response)) {
            $fields .= $this->feedback_image($question->grade_response($response)[0]);
        }
        $output .= html_writer::div($fields, 'ablock archlab-answer');
        if ($qa->get_state() == question_state::$invalid) {
            $output .= html_writer::div($question->get_validation_error($response), 'validationerror');
        }
        return $output;
    }

    /**
     * The expected answer.
     *
     * @param question_attempt $qa
     * @return string
     */
    public function correct_response(question_attempt $qa): string {
        $question = $qa->get_question();
        $answer = $question->summarise_response($question->get_correct_response());
        return $answer === null ? '' : get_string('correctansweris', 'qtype_archlab', s($answer));
    }
}
