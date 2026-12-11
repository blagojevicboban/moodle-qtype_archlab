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

use qtype_archlab\local\engine\convert;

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
     * The names of the response variables.
     *
     * @return string[]
     */
    public function response_names(): array {
        return convert::asks_flags($this->definition()) ? ['answer', 'carry', 'overflow'] : ['answer'];
    }

    /**
     * Expected response variables.
     *
     * @return array
     */
    public function get_expected_data(): array {
        return array_fill_keys($this->response_names(), PARAM_RAW_TRIMMED);
    }

    /**
     * One response variable as text.
     *
     * @param array $response
     * @param string $name
     * @return string
     */
    private function part(array $response, string $name): string {
        $value = $response[$name] ?? '';
        return is_string($value) || is_int($value) ? trim((string) $value) : '';
    }

    /**
     * Complete when every part is answered.
     *
     * @param array $response
     * @return bool
     */
    public function is_complete_response(array $response): bool {
        foreach ($this->response_names() as $name) {
            $text = $this->part($response, $name);
            if ($text === '' || strlen($text) > 100) {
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
        foreach ($this->response_names() as $name) {
            if ($this->part($response, $name) !== '') {
                return true;
            }
        }
        return false;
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
        foreach ($this->response_names() as $name) {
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
        if (!$this->is_gradable_response($response)) {
            return null;
        }
        $parts = [];
        foreach ($this->response_names() as $name) {
            $text = $this->part($response, $name);
            $parts[] = $name === 'answer' ? $text : get_string($name, 'qtype_archlab') . ': ' . $text;
        }
        return implode('; ', $parts);
    }

    /**
     * The expected answer.
     *
     * @return array
     */
    public function get_correct_response(): array {
        return convert::model_answer($this->definition());
    }

    /**
     * Grade the response on the server.
     *
     * @param array $response
     * @return array [fraction, question_state]
     */
    public function grade_response(array $response): array {
        $parts = [];
        foreach ($this->response_names() as $name) {
            $parts[$name] = $this->part($response, $name);
        }
        $result = convert::check($this->definition(), $parts);
        $fraction = (float) $result['right'] / $result['total'];
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }
}
