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
 * One kind of check.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\check;

/**
 * What a kind of check does: its response, its mark, its controls and its part of the editing form.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class base {
    /** The kinds of check. */
    public const TYPES = ['convert', 'cpu_run', 'irq_trace', 'build', 'bios_state', 'fault_id', 'schedule', 'paging',
        'fs_perm', 'machine_state'];

    /** Longest short answer in characters. */
    protected const MAX_ANSWER = 100;

    /** Longest explanation of a lab report in characters. */
    protected const MAX_REPORT = 4000;

    /** @var array The definition of the check. */
    protected array $config;

    /**
     * Constructor.
     *
     * @param array $config
     */
    public function __construct(array $config) {
        $this->config = $config;
    }

    /**
     * The check of a kind; an unknown kind is read as a conversion.
     *
     * @param string $type
     * @param array $config
     * @return base
     */
    public static function create(string $type, array $config = []): base {
        $type = in_array($type, self::TYPES, true) ? $type : self::TYPES[0];
        $class = __NAMESPACE__ . '\\' . $type;
        return new $class($config);
    }

    /**
     * The response variables and their types.
     *
     * @return array type by name
     */
    abstract public function expected_data(): array;

    /**
     * Grade a response.
     *
     * @param array $parts every response variable as text
     * @return array right and total
     */
    abstract public function grade(array $parts): array;

    /**
     * A right response.
     *
     * @return array
     */
    abstract public function model_answer(): array;

    /**
     * The answer controls.
     *
     * @param \question_attempt $qa
     * @param array $parts the last response
     * @param \question_display_options $options
     * @return string HTML
     */
    abstract public function controls(\question_attempt $qa, array $parts, \question_display_options $options): string;

    /**
     * Whether a part is filled in and not absurdly long.
     *
     * @param string $name
     * @param string $text
     * @return bool
     */
    public function is_answered(string $name, string $text): bool {
        return $text !== '' && \core_text::strlen($text) <= self::MAX_ANSWER;
    }

    /**
     * A response as plain text.
     *
     * @param array $parts
     * @return string
     */
    public function summarise(array $parts): string {
        return implode('; ', array_filter($parts, fn($text) => $text !== ''));
    }

    /**
     * Add the fields of this kind to the editing form.
     *
     * @param \MoodleQuickForm $mform
     * @return string[] names of the added elements
     */
    abstract public static function add_elements(\MoodleQuickForm $mform): array;

    /**
     * The definition from the fields of the form.
     *
     * @param array $data
     * @return array
     */
    abstract public static function config_from_form(array $data): array;

    /**
     * The fields of the form from a stored definition.
     *
     * @param array $config
     * @return array value by field name
     */
    abstract public static function form_from_config(array $config): array;

    /**
     * What is wrong with the fields of the form.
     *
     * @param array $data
     * @return array message by field name
     */
    abstract public static function form_errors(array $data): array;

    /**
     * Whether the question also asks for an explanation. The explanation is read by the teacher and never marked here.
     *
     * @return bool
     */
    protected function wants_report(): bool {
        return !empty($this->config['constraints']['report']);
    }

    /**
     * The text area of the explanation.
     *
     * @param \question_attempt $qa
     * @param string $value
     * @param bool $readonly
     * @return string
     */
    protected function report_control(\question_attempt $qa, string $value, bool $readonly): string {
        $id = $qa->get_qt_field_name('why');
        $attributes = ['name' => $id, 'id' => $id, 'rows' => 4, 'maxlength' => self::MAX_REPORT, 'class' => 'form-control'];
        if ($readonly) {
            $attributes['readonly'] = 'readonly';
        }
        return $this->row($id, get_string('report', 'qtype_archlab'), \html_writer::tag('textarea', s($value), $attributes));
    }

    /**
     * A one line text input with its label.
     *
     * @param \question_attempt $qa
     * @param string $name
     * @param string $label
     * @param string $value
     * @param bool $readonly
     * @return string
     */
    protected function text_input(\question_attempt $qa, string $name, string $label, string $value, bool $readonly): string {
        $id = $qa->get_qt_field_name($name);
        $attributes = ['type' => 'text', 'name' => $id, 'id' => $id, 'value' => $value, 'size' => 36,
            'class' => 'form-control d-inline-block w-auto', 'autocomplete' => 'off', 'spellcheck' => 'false'];
        if ($readonly) {
            $attributes['readonly'] = 'readonly';
        }
        return $this->row($id, $label, \html_writer::empty_tag('input', $attributes));
    }

    /**
     * A choice with its label.
     *
     * @param \question_attempt $qa
     * @param string $name
     * @param string $label
     * @param array $choices
     * @param string $value
     * @param bool $readonly
     * @return string
     */
    protected function choice(
        \question_attempt $qa,
        string $name,
        string $label,
        array $choices,
        string $value,
        bool $readonly
    ): string {
        $id = $qa->get_qt_field_name($name);
        $attributes = ['id' => $id, 'class' => 'custom-select form-select w-auto d-inline-block'];
        if ($readonly) {
            $attributes['disabled'] = 'disabled';
        }
        return $this->row($id, $label, \html_writer::select($choices, $id, $value, ['' => '-'], $attributes));
    }

    /**
     * A control after its label.
     *
     * @param string $id
     * @param string $label
     * @param string $control
     * @return string
     */
    protected function row(string $id, string $label, string $control): string {
        return \html_writer::div(\html_writer::label($label, $id, false, ['class' => 'me-2']) . $control, 'mb-2');
    }

    /**
     * A simple table of text cells; the caller has already escaped them.
     *
     * @param string[] $head
     * @param array $rows
     * @return string
     */
    protected function table(array $head, array $rows): string {
        $table = new \html_table();
        $table->head = $head;
        $table->data = $rows;
        $table->attributes['class'] = 'table table-sm w-auto';
        return \html_writer::table($table);
    }

    /**
     * A whole number of at most six digits, or null.
     *
     * @param mixed $text
     * @return int|null
     */
    protected static function whole($text): ?int {
        $text = trim((string) $text);
        return preg_match('/^\d{1,6}\z/', $text) ? (int) $text : null;
    }

    /**
     * The lines of a textarea that are not empty, by line number.
     *
     * @param mixed $text
     * @return array
     */
    protected static function lines($text): array {
        $lines = [];
        foreach (explode("\n", (string) $text) as $index => $line) {
            if (trim($line) !== '') {
                $lines[$index + 1] = trim($line);
            }
        }
        return $lines;
    }

    /**
     * A program as the textarea of a form sends it, with Unix line ends.
     *
     * @param mixed $text
     * @return string
     */
    protected static function source($text): string {
        return rtrim(str_replace(["\r\n", "\r"], "\n", (string) $text));
    }
}
