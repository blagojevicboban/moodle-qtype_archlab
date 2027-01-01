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
 * ArchLab question definition class.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/question/type/questionbase.php');

use qtype_archlab\local\check\base;

/**
 * An ArchLab question: the server computes the expected result and compares the values.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_archlab_question extends question_graded_automatically {
    /** @var string The kind of check. */
    public $checktype = 'convert';

    /** @var string The definition of the check as JSON. */
    public $config = '{}';

    /** @var int|bool May students ask the Lab Tutor for hints on this question. */
    public $aihints = 0;

    /**
     * The definition of the check.
     *
     * @return array
     */
    public function definition(): array {
        $config = json_decode((string) $this->config, true);
        return is_array($config) ? $config : [];
    }

    /**
     * The kind of check with this definition.
     *
     * @return base
     */
    public function check(): base {
        return base::create((string) $this->checktype, $this->definition());
    }

    /**
     * Expected response variables.
     *
     * @return array
     */
    public function get_expected_data(): array {
        return $this->check()->expected_data();
    }

    /**
     * Every response variable as text.
     *
     * @param array $response
     * @return string[]
     */
    public function parts(array $response): array {
        $parts = [];
        foreach (array_keys($this->get_expected_data()) as $name) {
            $value = $response[$name] ?? '';
            $parts[$name] = is_string($value) || is_int($value) ? trim((string) $value) : '';
        }
        return $parts;
    }

    /**
     * Complete when every part is answered.
     *
     * @param array $response
     * @return bool
     */
    public function is_complete_response(array $response): bool {
        $check = $this->check();
        foreach ($this->parts($response) as $name => $text) {
            if (!$check->is_answered($name, $text)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Gradable as soon as any part is answered.
     *
     * @param array $response
     * @return bool
     */
    public function is_gradable_response(array $response): bool {
        return implode('', $this->parts($response)) !== '';
    }

    /**
     * Validation message for an incomplete response.
     *
     * @param array $response
     * @return string
     */
    public function get_validation_error(array $response): string {
        return $this->is_complete_response($response) ? '' : get_string('pleaseenteranswer', 'qtype_archlab');
    }

    /**
     * Are two responses the same?
     *
     * @param array $prevresponse
     * @param array $newresponse
     * @return bool
     */
    public function is_same_response(array $prevresponse, array $newresponse): bool {
        foreach (array_keys($this->get_expected_data()) as $name) {
            if (!question_utils::arrays_same_at_key_missing_is_blank($prevresponse, $newresponse, $name)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Plain-text summary of a response.
     *
     * @param array $response
     * @return string|null
     */
    public function summarise_response(array $response) {
        return $this->is_gradable_response($response) ? $this->check()->summarise($this->parts($response)) : null;
    }

    /**
     * The expected answer.
     *
     * @return array
     */
    public function get_correct_response(): array {
        return $this->check()->model_answer();
    }

    /**
     * Grade the response on the server.
     *
     * @param array $response
     * @return array [fraction, question_state]
     */
    public function grade_response(array $response): array {
        $result = $this->check()->grade($this->parts($response));
        $fraction = (float) $result['right'] / $result['total'];
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }
}
