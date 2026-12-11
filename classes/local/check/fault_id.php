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

use qtype_archlab\local\engine\diag;
use qtype_archlab\local\engine\faults as engine;

/**
 * The student looks for a fault of a computer in the workspace of filter_archlab and names the bad part; the server
 * replays the steps and judges the answer.
 *
 * The definition is a bios scenario with the tool diagnose.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class fault_id extends base {
    #[\Override]
    public function expected_data(): array {
        return ['report' => PARAM_RAW_TRIMMED];
    }

    #[\Override]
    public function is_answered(string $name, string $text): bool {
        $answer = engine::parse($text);
        return $answer !== null && $answer['diagnosis'] !== '';
    }

    #[\Override]
    public function grade(array $parts): array {
        $result = engine::check($this->config, engine::parse($parts['report'] ?? ''));
        return ['right' => $result['right'], 'total' => $result['total']];
    }

    #[\Override]
    public function model_answer(): array {
        $part = diag::get()['faults'][$this->config['scene']['fault'] ?? '']['part'] ?? null;
        return $part === null ? [] : ['report' => engine::serialize([], $part)];
    }

    #[\Override]
    public function summarise(array $parts): string {
        $answer = engine::parse($parts['report'] ?? '');
        if (!$answer || $answer['diagnosis'] === '') {
            return '';
        }
        return get_string('answer_diagnosis', 'qtype_archlab', get_string('fpart_' . $answer['diagnosis'], 'filter_archlab'));
    }

    #[\Override]
    public function controls(\question_attempt $qa, array $parts, \question_display_options $options): string {
        global $PAGE;
        $id = $qa->get_qt_field_name('workspace');
        $input = ['type' => 'hidden', 'name' => $qa->get_qt_field_name('report'), 'value' => $parts['report']];
        if ($options->readonly) {
            $input['readonly'] = 'readonly';
        }
        $PAGE->requires->js_call_amd('filter_archlab/question', 'init', [$id, 'fault_id']);
        return \html_writer::div(
            \html_writer::empty_tag('input', $input) . \html_writer::div('', '', ['data-region' => 'workspace']),
            '',
            ['id' => $id, 'data-config' => json_encode($this->config)]
        );
    }

    #[\Override]
    public static function add_elements(\MoodleQuickForm $mform): array {
        $faults = [];
        foreach (array_keys(diag::get()['faults']) as $fault) {
            $faults[$fault] = get_string('fault_' . $fault, 'qtype_archlab');
        }
        $mform->addElement('select', 'checkfault', get_string('checkfault', 'qtype_archlab'), $faults);
        $mform->addElement('text', 'checkfaultsteps', get_string('checkmaxsteps', 'qtype_archlab'), ['size' => 6]);
        $mform->setType('checkfaultsteps', PARAM_RAW_TRIMMED);
        return ['checkfault', 'checkfaultsteps'];
    }

    #[\Override]
    public static function config_from_form(array $data): array {
        $spec = [];
        $steps = self::whole($data['checkfaultsteps'] ?? '');
        if ($steps !== null) {
            $spec['maxSteps'] = $steps;
        }
        $config = ['schema' => 'archlab-v1', 'module' => 'bios',
            'scene' => ['tool' => 'diagnose', 'fault' => $data['checkfault'] ?? 'psu_dead']];
        // An empty spec would be written as a list, not as an object.
        return $spec ? $config + ['spec' => $spec] : $config;
    }

    #[\Override]
    public static function form_from_config(array $config): array {
        return ['checkfault' => $config['scene']['fault'] ?? 'psu_dead',
            'checkfaultsteps' => isset($config['spec']['maxSteps']) ? (string) $config['spec']['maxSteps'] : ''];
    }

    #[\Override]
    public static function form_errors(array $data): array {
        $steps = trim((string) ($data['checkfaultsteps'] ?? ''));
        if ($steps !== '' && !(self::whole($steps) !== null && self::whole($steps) >= 1 && self::whole($steps) <= 80)) {
            return ['checkfaultsteps' => get_string('error_maxsteps', 'qtype_archlab')];
        }
        return [];
    }
}
