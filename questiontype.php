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
 * ArchLab question type class.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/question/engine/lib.php');

/**
 * The ArchLab question type: questions about computer systems checked on the server.
 *
 * Each question stores the kind of check and its definition as JSON, so that a new check needs no new columns.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_archlab extends question_type {
    /**
     * Extra database fields; they also make the XML import and export.
     *
     * @return array
     */
    public function extra_question_fields(): array {
        return ['qtype_archlab_options', 'checktype', 'config'];
    }

    /**
     * Save the options. The editing form gives separate fields, an import gives the definition itself.
     *
     * @param stdClass $question
     * @return mixed
     */
    public function save_question_options($question) {
        if (!isset($question->config)) {
            $question->checktype = 'convert';
            $question->config = json_encode(self::convert_from_form($question));
        }
        return parent::save_question_options($question);
    }

    /**
     * The definition of a `convert` check from the fields of the form; only the fields of the mode are kept.
     *
     * @param stdClass|array $data
     * @return array
     */
    public static function convert_from_form($data): array {
        $data = (array) $data;
        $mode = (string) ($data['checkmode'] ?? 'base');
        $arithmetic = $mode === 'add' || $mode === 'sub';
        $number = fn(string $key) => preg_match('/^\d{1,3}$/', trim((string) ($data[$key] ?? '')))
            ? (int) $data[$key] : null;
        $config = ['mode' => $mode, 'value' => trim((string) ($data['checkvalue'] ?? ''))];
        if ($arithmetic) {
            $config['value2'] = trim((string) ($data['checkvalue2'] ?? ''));
            $config['flags'] = !empty($data['checkflags']);
        }
        if ($mode !== 'twos') {
            $config['from'] = $number('checkfrom');
        }
        if ($mode !== 'signed') {
            $config['to'] = $number('checkto');
        }
        if ($mode !== 'base') {
            $config['width'] = $number('checkwidth');
        }
        return $config;
    }

    /**
     * The expected answer is the only right response.
     *
     * @param stdClass $questiondata
     * @return array
     */
    public function get_possible_responses($questiondata) {
        $config = json_decode($questiondata->options->config, true) ?: [];
        $answer = \qtype_archlab\local\engine\convert::model_answer($config);
        return [$questiondata->id => [
            0 => new question_possible_response($answer['answer'] ?? '', 1),
            null => question_possible_response::no_response(),
        ]];
    }
}
