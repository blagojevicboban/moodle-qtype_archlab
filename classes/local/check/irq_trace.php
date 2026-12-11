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
 * The irq_trace check.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\check;

use qtype_archlab\local\engine\asm;
use qtype_archlab\local\engine\checks;
use qtype_archlab\local\engine\isa;

/**
 * The student orders the steps of an interrupt and says what is on the stack in the handler.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class irq_trace extends base {
    /** Most events of a question. */
    private const MAX_EVENTS = 64;

    /**
     * The response variables of the order of steps: one for every place.
     *
     * @return string[]
     */
    private static function places(): array {
        return array_map(fn($i) => 'step' . $i, range(1, count(checks::IRQ_STEPS)));
    }

    #[\Override]
    public function expected_data(): array {
        $names = [];
        foreach (checks::irq_asks($this->config) as $ask) {
            $names = array_merge($names, $ask === 'order' ? self::places() : [$ask]);
        }
        return array_fill_keys($names, PARAM_RAW_TRIMMED);
    }

    #[\Override]
    public function grade(array $parts): array {
        $parts['order'] = implode(',', array_map(fn($name) => $parts[$name] ?? '', self::places()));
        return checks::irq_trace($this->config, $parts);
    }

    #[\Override]
    public function model_answer(): array {
        $entry = checks::first_interrupt($this->config);
        if (!$entry) {
            return [];
        }
        $values = ['pc' => (string) $entry['returnpc'], 'flags' => (string) $entry['flags'], 'sp' => (string) $entry['sp']];
        $answer = [];
        foreach (array_keys($this->expected_data()) as $name) {
            $answer[$name] = $values[$name] ?? checks::IRQ_STEPS[(int) substr($name, 4) - 1];
        }
        return $answer;
    }

    #[\Override]
    public function summarise(array $parts): string {
        $texts = [];
        foreach ($parts as $name => $text) {
            if ($text === '') {
                continue;
            }
            if (in_array($name, self::places(), true)) {
                $label = in_array($text, checks::IRQ_STEPS, true) ? get_string('irq_' . $text, 'filter_archlab') : $text;
                $texts[] = substr($name, 4) . '. ' . $label;
            } else {
                $texts[] = get_string('answer_' . $name, 'qtype_archlab') . ': ' . $text;
            }
        }
        return implode('; ', $texts);
    }

    #[\Override]
    public function controls(\question_attempt $qa, array $parts, \question_display_options $options): string {
        $readonly = (bool) $options->readonly;
        $html = $this->listing();
        if (isset($parts['step1'])) {
            $choices = [];
            foreach (checks::IRQ_STEPS as $step) {
                $choices[$step] = get_string('irq_' . $step, 'filter_archlab');
            }
            // By name, so that the list does not give the order away.
            \core_collator::asort($choices);
            $html .= \html_writer::tag('p', get_string('irq_order', 'filter_archlab'));
            foreach (self::places() as $i => $name) {
                $html .= $this->choice(
                    $qa,
                    $name,
                    get_string('answer_step', 'qtype_archlab', $i + 1),
                    $choices,
                    $parts[$name],
                    $readonly
                );
            }
        }
        foreach (['pc', 'flags', 'sp'] as $name) {
            if (isset($parts[$name])) {
                $html .= $this->text_input($qa, $name, get_string('answer_' . $name, 'qtype_archlab'), $parts[$name], $readonly);
            }
        }
        return $html;
    }

    /**
     * The program with the address of the source lines, and what the devices do.
     *
     * @return string
     */
    private function listing(): string {
        $html = \html_writer::tag(
            'pre',
            s((string) ($this->config['program'] ?? '')),
            ['class' => 'border rounded p-2 archlab-program', 'tabindex' => '0']
        );
        $items = [];
        if (!empty($this->config['timer'])) {
            $items[] = get_string('timerevery', 'qtype_archlab', (int) $this->config['timer']);
        }
        foreach ((array) ($this->config['events'] ?? []) as $event) {
            $at = (int) ($event['at'] ?? 0);
            if (($event['device'] ?? null) === 'key') {
                $code = (int) ($event['value'] ?? 0) & 255;
                $key = $code > 32 && $code < 127 ? chr($code) : '#' . $code;
                $items[] = get_string('eventkey', 'qtype_archlab', (object) ['at' => $at, 'key' => s($key)]);
            } else {
                $items[] = get_string('eventbutton', 'qtype_archlab', $at);
            }
        }
        return $html . ($items ? \html_writer::alist($items) : '');
    }

    #[\Override]
    public static function add_elements(\MoodleQuickForm $mform): array {
        $code = ['rows' => 12, 'cols' => 60, 'class' => 'text-monospace font-monospace'];
        $mform->addElement('textarea', 'checkprogram', get_string('checkprogram', 'qtype_archlab'), $code);
        $mform->setType('checkprogram', PARAM_RAW);
        $mform->addElement('text', 'checktimer', get_string('checktimer', 'qtype_archlab'), ['size' => 4]);
        $mform->setType('checktimer', PARAM_RAW_TRIMMED);
        $mform->addElement('textarea', 'checkevents', get_string('checkevents', 'qtype_archlab'), ['rows' => 4, 'cols' => 40]);
        $mform->setType('checkevents', PARAM_RAW);
        $mform->addElement('static', 'checkeventsnote', '', get_string('checkevents_note', 'qtype_archlab'));
        $names = ['checkprogram', 'checktimer', 'checkevents', 'checkeventsnote'];
        foreach (checks::IRQ_ASKS as $ask) {
            $mform->addElement('advcheckbox', 'checkask' . $ask, get_string('checkask' . $ask, 'qtype_archlab'));
            $mform->setDefault('checkask' . $ask, 1);
            $names[] = 'checkask' . $ask;
        }
        return $names;
    }

    #[\Override]
    public static function config_from_form(array $data): array {
        $events = [];
        foreach (self::lines($data['checkevents'] ?? '') as $line) {
            $event = self::event($line);
            if ($event) {
                $events[] = $event;
            }
        }
        $asks = [];
        foreach (checks::IRQ_ASKS as $ask) {
            $asks[$ask] = !empty($data['checkask' . $ask]);
        }
        return ['program' => self::source($data['checkprogram'] ?? ''), 'timer' => self::whole($data['checktimer'] ?? '') ?? 0,
            'events' => $events, 'asks' => $asks];
    }

    #[\Override]
    public static function form_from_config(array $config): array {
        $lines = [];
        foreach ((array) ($config['events'] ?? []) as $event) {
            $line = ($event['at'] ?? 0) . ' ' . ($event['device'] ?? 'button');
            if (($event['device'] ?? null) === 'key') {
                $code = (int) ($event['value'] ?? 0);
                $line .= ' ' . ($code > 32 && $code < 127 ? chr($code) : '#' . $code);
            }
            $lines[] = $line;
        }
        $fields = ['checkprogram' => $config['program'] ?? '', 'checktimer' => $config['timer'] ?? 0,
            'checkevents' => implode("\n", $lines)];
        foreach (checks::IRQ_ASKS as $ask) {
            $fields['checkask' . $ask] = (int) !empty($config['asks'][$ask]);
        }
        return $fields;
    }

    #[\Override]
    public static function form_errors(array $data): array {
        $errors = [];
        $timer = trim((string) ($data['checktimer'] ?? ''));
        if ($timer !== '' && (self::whole($timer) === null || self::whole($timer) > 255)) {
            $errors['checktimer'] = get_string('error_timer', 'qtype_archlab');
        }
        $lines = self::lines($data['checkevents'] ?? '');
        foreach ($lines as $number => $line) {
            if (!self::event($line)) {
                $errors['checkevents'] = get_string('error_eventline', 'qtype_archlab', $number);
                break;
            }
        }
        if (count($lines) > self::MAX_EVENTS) {
            $errors['checkevents'] = get_string('error_eventcount', 'qtype_archlab', self::MAX_EVENTS);
        }
        $config = self::config_from_form($data);
        if (!array_filter($config['asks'])) {
            $errors['checkask' . checks::IRQ_ASKS[0]] = get_string('error_asks', 'qtype_archlab');
        }
        $assembled = asm::assemble($config['program']);
        if ($config['program'] === '') {
            $errors['checkprogram'] = get_string('required');
        } else if ($assembled['errors']) {
            $first = $assembled['errors'][0];
            $errors['checkprogram'] = get_string('errorline', 'qtype_archlab', (object) ['line' => $first['line'],
                'message' => get_string('asm_' . $first['code'], 'filter_archlab')]);
        } else if (!$errors && !checks::first_interrupt($config)) {
            $errors['checkprogram'] = get_string('error_nointerrupt', 'qtype_archlab', isa::VECTORS);
        }
        return $errors;
    }

    /**
     * An event written as "10 key A", "10 key #32" or "20 button".
     *
     * @param string $line
     * @return array|null
     */
    private static function event(string $line): ?array {
        if (!preg_match('/^(\d{1,6})\s+(?:(button)|key\s+(?:#(\d{1,3})|([!-~])))\z/', $line, $m)) {
            return null;
        }
        $at = (int) $m[1];
        if ($at > 100000) {
            return null;
        }
        if (($m[2] ?? '') === 'button') {
            return ['at' => $at, 'device' => 'button'];
        }
        $value = ($m[3] ?? '') !== '' ? (int) $m[3] : ord($m[4]);
        return $value > 255 ? null : ['at' => $at, 'device' => 'key', 'value' => $value];
    }
}
