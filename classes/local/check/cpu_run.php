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
 * The cpu_run check.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\check;

use qtype_archlab\local\engine\asm;
use qtype_archlab\local\engine\checks;

/**
 * The student writes an ARC-8 program; the server runs it and the model solution on every test.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cpu_run extends base {
    /** Most tests of a question. */
    private const MAX_TESTS = 20;

    #[\Override]
    public function expected_data(): array {
        return ['program' => PARAM_RAW];
    }

    #[\Override]
    public function is_answered(string $name, string $text): bool {
        return $text !== '' && \core_text::strlen($text) <= asm::MAX_SOURCE;
    }

    #[\Override]
    public function grade(array $parts): array {
        $result = checks::cpu_run($this->config, $parts);
        return ['right' => $result['right'], 'total' => $result['total']];
    }

    #[\Override]
    public function model_answer(): array {
        return ['program' => (string) ($this->config['solution'] ?? '')];
    }

    #[\Override]
    public function controls(\question_attempt $qa, array $parts, \question_display_options $options): string {
        $id = $qa->get_qt_field_name('program');
        $attributes = ['name' => $id, 'id' => $id, 'rows' => 14, 'maxlength' => asm::MAX_SOURCE,
            'class' => 'form-control text-monospace font-monospace', 'spellcheck' => 'false'];
        if ($options->readonly) {
            $attributes['readonly'] = 'readonly';
        }
        $html = \html_writer::label(get_string('answer_program', 'qtype_archlab'), $id)
            . \html_writer::tag('textarea', s($parts['program']), $attributes);
        if (!empty($this->config['maxBytes'])) {
            $html .= \html_writer::div(get_string('maxbytes', 'qtype_archlab', (int) $this->config['maxBytes']), 'form-text');
        }
        if ($options->correctness && $parts['program'] !== '') {
            $html .= $this->report($parts);
        }
        return $html;
    }

    /**
     * Why a program got its mark.
     *
     * @param array $parts
     * @return string
     */
    private function report(array $parts): string {
        $result = checks::cpu_run($this->config, $parts);
        $error = $result['error'] ?? null;
        if ($error === null) {
            $text = get_string('testspassed', 'qtype_archlab', (object) ['right' => $result['right'],
                'total' => $result['total']]);
        } else if ($error === 'size') {
            $text = get_string('programtoolong', 'qtype_archlab');
        } else if ($error === 'solution') {
            $text = get_string('error_solution', 'qtype_archlab');
        } else {
            $message = get_string('asm_' . $error, 'filter_archlab');
            $line = $result['line'] ?? 0;
            $text = $line ? get_string('errorline', 'qtype_archlab', (object) ['line' => $line, 'message' => $message]) : $message;
        }
        return \html_writer::div(s($text), 'mt-2 archlab-report');
    }

    #[\Override]
    public static function add_elements(\MoodleQuickForm $mform): array {
        $code = ['rows' => 12, 'cols' => 60, 'class' => 'text-monospace font-monospace'];
        $mform->addElement('textarea', 'checksolution', get_string('checksolution', 'qtype_archlab'), $code);
        $mform->setType('checksolution', PARAM_RAW);
        $mform->addElement('advcheckbox', 'checkwatchoutput', get_string('checkwatchoutput', 'qtype_archlab'));
        $mform->setDefault('checkwatchoutput', 1);
        $mform->addElement('advcheckbox', 'checkwatcha', get_string('checkwatcha', 'qtype_archlab'));
        $mform->addElement('advcheckbox', 'checkwatchb', get_string('checkwatchb', 'qtype_archlab'));
        $mform->addElement('text', 'checkwatchmemory', get_string('checkwatchmemory', 'qtype_archlab'), ['size' => 36]);
        $mform->setType('checkwatchmemory', PARAM_RAW_TRIMMED);
        $mform->addElement('textarea', 'checktests', get_string('checktests', 'qtype_archlab'), ['rows' => 4, 'cols' => 60]);
        $mform->setType('checktests', PARAM_RAW);
        $mform->addElement('static', 'checktestsnote', '', get_string('checktests_note', 'qtype_archlab'));
        $mform->addElement('text', 'checkmaxsteps', get_string('checkmaxsteps', 'qtype_archlab'), ['size' => 8]);
        $mform->setType('checkmaxsteps', PARAM_RAW_TRIMMED);
        $mform->setDefault('checkmaxsteps', 1000);
        $mform->addElement('text', 'checkmaxbytes', get_string('checkmaxbytes', 'qtype_archlab'), ['size' => 4]);
        $mform->setType('checkmaxbytes', PARAM_RAW_TRIMMED);
        return ['checksolution', 'checkwatchoutput', 'checkwatcha', 'checkwatchb', 'checkwatchmemory', 'checktests',
            'checktestsnote', 'checkmaxsteps', 'checkmaxbytes'];
    }

    #[\Override]
    public static function config_from_form(array $data): array {
        $config = ['solution' => self::source($data['checksolution'] ?? ''), 'watch' => [
            'output' => !empty($data['checkwatchoutput']),
            'a' => !empty($data['checkwatcha']),
            'b' => !empty($data['checkwatchb']),
            'memory' => self::addresses($data['checkwatchmemory'] ?? '') ?? [],
        ]];
        $tests = [];
        foreach (self::lines($data['checktests'] ?? '') as $line) {
            $tests[] = self::test($line) ?? [];
        }
        $config['tests'] = $tests;
        $config['maxSteps'] = self::whole($data['checkmaxsteps'] ?? '') ?: 1000;
        $maxbytes = self::whole($data['checkmaxbytes'] ?? '');
        if ($maxbytes) {
            $config['maxBytes'] = $maxbytes;
        }
        return $config;
    }

    #[\Override]
    public static function form_from_config(array $config): array {
        $watch = (array) ($config['watch'] ?? []);
        $lines = [];
        foreach ((array) ($config['tests'] ?? []) as $test) {
            $words = [];
            foreach ((array) ($test['memory'] ?? []) as $address => $value) {
                $words[] = $address . '=' . $value;
            }
            if (isset($test['keys'])) {
                $words[] = 'keys=' . $test['keys'];
            }
            // A test that sets nothing still has to show as a line.
            $lines[] = $words ? implode(' ', $words) : '-';
        }
        return [
            'checksolution' => $config['solution'] ?? '',
            'checkwatchoutput' => (int) !empty($watch['output']),
            'checkwatcha' => (int) !empty($watch['a']),
            'checkwatchb' => (int) !empty($watch['b']),
            'checkwatchmemory' => implode(', ', (array) ($watch['memory'] ?? [])),
            'checktests' => implode("\n", $lines),
            'checkmaxsteps' => $config['maxSteps'] ?? 1000,
            'checkmaxbytes' => $config['maxBytes'] ?? '',
        ];
    }

    #[\Override]
    public static function form_errors(array $data): array {
        $errors = [];
        if (self::addresses($data['checkwatchmemory'] ?? '') === null) {
            $errors['checkwatchmemory'] = get_string('error_watchmemory', 'qtype_archlab');
        }
        $lines = self::lines($data['checktests'] ?? '');
        foreach ($lines as $number => $line) {
            if (self::test($line) === null) {
                $errors['checktests'] = get_string('error_testline', 'qtype_archlab', $number);
                break;
            }
        }
        if (count($lines) > self::MAX_TESTS) {
            $errors['checktests'] = get_string('error_testcount', 'qtype_archlab', self::MAX_TESTS);
        }
        $steps = trim((string) ($data['checkmaxsteps'] ?? ''));
        if ($steps !== '' && (!self::whole($steps) || self::whole($steps) > checks::MAX_STEPS)) {
            $errors['checkmaxsteps'] = get_string('error_maxsteps', 'qtype_archlab', checks::MAX_STEPS);
        }
        $bytes = trim((string) ($data['checkmaxbytes'] ?? ''));
        if ($bytes !== '' && (!self::whole($bytes) || self::whole($bytes) > 256)) {
            $errors['checkmaxbytes'] = get_string('error_maxbytes', 'qtype_archlab');
        }
        $config = self::config_from_form($data);
        if (!array_filter($config['watch'])) {
            $errors['checkwatchoutput'] = get_string('error_watch', 'qtype_archlab');
        }
        $assembled = asm::assemble($config['solution']);
        if ($config['solution'] === '') {
            $errors['checksolution'] = get_string('required');
        } else if ($assembled['errors']) {
            $first = $assembled['errors'][0];
            $errors['checksolution'] = get_string('errorline', 'qtype_archlab', (object) ['line' => $first['line'],
                'message' => get_string('asm_' . $first['code'], 'filter_archlab')]);
        } else if (!$errors) {
            // The model solution has to get the full mark of its own question.
            $result = checks::cpu_run($config, ['program' => $config['solution']]);
            if (($result['error'] ?? null) === 'size') {
                $errors['checkmaxbytes'] = get_string('programtoolong', 'qtype_archlab');
            } else if ($result['right'] !== $result['total']) {
                $errors['checksolution'] = get_string('error_nohalt', 'qtype_archlab');
            }
        }
        return $errors;
    }

    /**
     * A number of memory: decimal, hexadecimal or binary.
     *
     * @param string $text
     * @param int $min smallest value
     * @return int|null from min to 255
     */
    private static function byte(string $text, int $min = 0): ?int {
        if (preg_match('/^0[xX]([0-9a-fA-F]{1,2})\z/', $text, $m)) {
            return (int) hexdec($m[1]);
        }
        if (preg_match('/^0[bB]([01]{1,8})\z/', $text, $m)) {
            return (int) bindec($m[1]);
        }
        if (!preg_match('/^-?\d{1,3}\z/', $text)) {
            return null;
        }
        $value = (int) $text;
        return $value >= $min && $value <= 255 ? $value : null;
    }

    /**
     * The watched addresses of a list such as "202, 0xCB".
     *
     * @param mixed $text
     * @return int[]|null
     */
    private static function addresses($text): ?array {
        $words = preg_split('/[\s,]+/', (string) $text, -1, PREG_SPLIT_NO_EMPTY);
        $addresses = array_map(fn($word) => self::byte($word), $words);
        return in_array(null, $addresses, true) || count($addresses) > 256 ? null : $addresses;
    }

    /**
     * A test written as "200=2 201=3 keys=ok"; the characters after keys= go to the end of the line.
     *
     * @param string $line "-" for a test that sets nothing
     * @return array|null
     */
    private static function test(string $line): ?array {
        $test = [];
        $at = strpos($line, 'keys=');
        if ($at !== false) {
            $test['keys'] = substr($line, $at + 5);
            $line = substr($line, 0, $at);
        }
        foreach (preg_split('/\s+/', $line, -1, PREG_SPLIT_NO_EMPTY) as $word) {
            if ($word === '-') {
                continue;
            }
            $pair = explode('=', $word);
            $address = count($pair) === 2 ? self::byte($pair[0]) : null;
            $value = count($pair) === 2 ? self::byte($pair[1], -128) : null;
            if ($address === null || $value === null) {
                return null;
            }
            $test['memory'][$address] = $value;
        }
        return $test;
    }
}
