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

namespace qtype_archlab\local\check;

use qtype_archlab\local\engine\sched;

/**
 * The student works out a schedule: the order the processes run in, and the total waiting and turnaround times.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class schedule extends base {
    #[\Override]
    public function expected_data(): array {
        $want = sched::expected($this->config) ?? [];
        return array_fill_keys(array_keys($want), PARAM_RAW_TRIMMED);
    }

    #[\Override]
    public function grade(array $parts): array {
        return sched::check($this->config, $parts);
    }

    #[\Override]
    public function model_answer(): array {
        return sched::expected($this->config) ?? [];
    }

    #[\Override]
    public function summarise(array $parts): string {
        $texts = [];
        foreach ($parts as $name => $text) {
            if ($text !== '') {
                $texts[] = get_string('answer_' . $name, 'qtype_archlab') . ': ' . $text;
            }
        }
        return implode('; ', $texts);
    }

    #[\Override]
    public function controls(\question_attempt $qa, array $parts, \question_display_options $options): string {
        $scene = sched::normalize($this->config['scene'] ?? null);
        if (!$scene) {
            return '';
        }
        $head = [get_string('head_process', 'filter_archlab'), get_string('head_arrival', 'filter_archlab'),
            get_string('head_burst', 'filter_archlab')];
        $priority = $scene['algo'] === 'priority';
        if ($priority) {
            $head[] = get_string('head_priority', 'filter_archlab');
        }
        $rows = [];
        foreach ($scene['procs'] as $p) {
            $rows[] = array_merge([s($p['id']), $p['arrival'], $p['burst']], $priority ? [$p['priority']] : []);
        }
        $html = \html_writer::tag('p', get_string('sched_statement', 'qtype_archlab', (object) [
            'algo' => get_string('algo_' . $scene['algo'], 'filter_archlab'),
            'quantum' => $scene['algo'] === 'rr' ? get_string('sched_quantum', 'qtype_archlab', $scene['quantum']) : '',
        ]));
        $html .= $this->table($head, $rows) . \html_writer::tag('p', get_string('sched_note', 'qtype_archlab'));
        foreach (array_keys($this->expected_data()) as $name) {
            $label = get_string('answer_' . $name, 'qtype_archlab');
            $html .= $this->text_input($qa, $name, $label, $parts[$name] ?? '', (bool) $options->readonly);
        }
        return $html;
    }

    #[\Override]
    public static function add_elements(\MoodleQuickForm $mform): array {
        $algos = [];
        foreach (sched::ALGOS as $algo) {
            $algos[$algo] = get_string('algo_' . $algo, 'filter_archlab');
        }
        $mform->addElement('select', 'schedalgo', get_string('schedalgo', 'qtype_archlab'), $algos);
        $mform->addElement('text', 'schedquantum', get_string('schedquantum', 'qtype_archlab'), ['size' => 4]);
        $mform->setType('schedquantum', PARAM_RAW_TRIMMED);
        $mform->setDefault('schedquantum', '2');
        $mform->hideIf('schedquantum', 'schedalgo', 'neq', 'rr');
        $mform->addElement('textarea', 'schedprocs', get_string('schedprocs', 'qtype_archlab'), ['rows' => 6, 'cols' => 40,
            'class' => 'text-monospace font-monospace']);
        $mform->setType('schedprocs', PARAM_RAW);
        $mform->addElement('static', 'schedprocsnote', '', get_string('schedprocs_note', 'qtype_archlab'));
        $names = ['schedalgo', 'schedquantum', 'schedprocs', 'schedprocsnote'];
        foreach (sched::ASKS as $ask) {
            $mform->addElement('advcheckbox', 'schedask' . $ask, get_string('schedask' . $ask, 'qtype_archlab'));
            $mform->setDefault('schedask' . $ask, 1);
            $names[] = 'schedask' . $ask;
        }
        return $names;
    }

    /**
     * The processes written one to a line: name, arrival, burst and an optional priority.
     *
     * @param mixed $text
     * @return array the processes; a value that is not a number becomes null, so that the scenario is refused
     */
    private static function procs($text): array {
        $number = fn($v) => preg_match('/^\d{1,6}\z/', (string) $v) ? (int) $v : null;
        $procs = [];
        foreach (self::lines($text) as $line) {
            $w = preg_split('/[\s,;]+/', $line);
            $procs[] = ['id' => $w[0], 'arrival' => $number($w[1] ?? null), 'burst' => $number($w[2] ?? null),
                'priority' => isset($w[3]) ? $number($w[3]) : 1];
        }
        return $procs;
    }

    #[\Override]
    public static function config_from_form(array $data): array {
        $asks = [];
        foreach (sched::ASKS as $ask) {
            $asks[$ask] = !empty($data['schedask' . $ask]);
        }
        $quantum = self::whole($data['schedquantum'] ?? '');
        return ['schema' => 'archlab-v1', 'module' => 'processes',
            'scene' => ['tool' => 'schedule', 'algo' => $data['schedalgo'] ?? 'fcfs', 'quantum' => $quantum ?? 2,
                'procs' => self::procs($data['schedprocs'] ?? '')],
            'spec' => ['asks' => $asks]];
    }

    #[\Override]
    public static function form_from_config(array $config): array {
        $lines = [];
        foreach ((array) ($config['scene']['procs'] ?? []) as $p) {
            $lines[] = $p['id'] . ' ' . $p['arrival'] . ' ' . $p['burst'] . ' ' . ($p['priority'] ?? 1);
        }
        $fields = ['schedalgo' => $config['scene']['algo'] ?? 'fcfs',
            'schedquantum' => (string) ($config['scene']['quantum'] ?? 2), 'schedprocs' => implode("\n", $lines)];
        foreach (sched::ASKS as $ask) {
            $fields['schedask' . $ask] = (int) !empty($config['spec']['asks'][$ask]);
        }
        return $fields;
    }

    #[\Override]
    public static function form_errors(array $data): array {
        $config = self::config_from_form($data);
        $errors = [];
        if (!sched::normalize($config['scene'])) {
            $errors['schedprocs'] = get_string('error_scene_sched', 'qtype_archlab');
        }
        if (!array_filter($config['spec']['asks'])) {
            $errors['schedaskorder'] = get_string('error_asks', 'qtype_archlab');
        }
        return $errors;
    }
}
