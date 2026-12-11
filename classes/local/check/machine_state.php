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

use qtype_archlab\local\engine\install;

/**
 * The student installs and configures a computer in the workspace of filter_archlab; the server carries out the same
 * commands and judges the state they leave.
 *
 * The definition is an install scenario with the assertions, one right sequence of commands (solution) and whether the
 * student sees the assertions (show). The solution never leaves the server.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class machine_state extends base {
    /** Longest answer in characters. */
    private const MAX_TEXT = 20000;

    #[\Override]
    public function expected_data(): array {
        return ['commands' => PARAM_RAW_TRIMMED] + ($this->wants_report() ? ['why' => PARAM_RAW_TRIMMED] : []);
    }

    #[\Override]
    public function is_answered(string $name, string $text): bool {
        if ($name === 'why') {
            return $text !== '' && \core_text::strlen($text) <= self::MAX_REPORT;
        }
        return \core_text::strlen($text) <= self::MAX_TEXT && (bool) install::parse($text);
    }

    #[\Override]
    public function grade(array $parts): array {
        $result = install::check($this->config, install::parse($parts['commands'] ?? ''));
        return ['right' => $result['right'], 'total' => $result['total']];
    }

    #[\Override]
    public function model_answer(): array {
        $solution = $this->config['solution'] ?? [];
        if (!$solution) {
            return [];
        }
        $why = $this->wants_report() ? ['why' => get_string('report_model', 'qtype_archlab')] : [];
        return ['commands' => install::serialize($solution)] + $why;
    }

    #[\Override]
    public function summarise(array $parts): string {
        $summary = implode('; ', install::parse($parts['commands'] ?? ''));
        $why = $parts['why'] ?? '';
        return $why === '' ? $summary : trim($summary . ' ' . get_string('answer_report', 'qtype_archlab', $why));
    }

    #[\Override]
    public function controls(\question_attempt $qa, array $parts, \question_display_options $options): string {
        global $PAGE;
        $id = $qa->get_qt_field_name('workspace');
        $input = ['type' => 'hidden', 'name' => $qa->get_qt_field_name('commands'), 'value' => $parts['commands']];
        if ($options->readonly) {
            $input['readonly'] = 'readonly';
        }
        $PAGE->requires->js_call_amd('filter_archlab/question', 'init', [$id, 'machine_state']);
        $shown = array_intersect_key($this->config, array_flip(['schema', 'module', 'scene', 'spec']));
        if (empty($this->config['show'])) {
            unset($shown['spec']);
        }
        $why = (string) ($parts['why'] ?? '');
        $report = $this->wants_report() ? $this->report_control($qa, $why, (bool) $options->readonly) : '';
        return \html_writer::div(
            \html_writer::empty_tag('input', $input) . \html_writer::div('', '', ['data-region' => 'workspace']),
            '',
            ['id' => $id, 'data-config' => json_encode($shown)]
        ) . $report;
    }

    #[\Override]
    public static function add_elements(\MoodleQuickForm $mform): array {
        $code = ['rows' => 6, 'cols' => 60, 'class' => 'text-monospace font-monospace'];
        $computers = [];
        foreach (array_keys(install::data()['computers']) as $name) {
            $computers[$name] = get_string('computer_' . $name, 'qtype_archlab');
        }
        $mform->addElement('select', 'machinecomputer', get_string('machinecomputer', 'qtype_archlab'), $computers);
        $mform->addElement('textarea', 'machinesetup', get_string('machinesetup', 'qtype_archlab'), ['rows' => 3] + $code);
        $mform->setType('machinesetup', PARAM_RAW);
        $mform->addElement('static', 'machinesetupnote', '', get_string('machinesetup_note', 'qtype_archlab'));
        $mform->addElement('textarea', 'machinechecks', get_string('machinechecks', 'qtype_archlab'), $code);
        $mform->setType('machinechecks', PARAM_RAW);
        $mform->addElement('static', 'machinechecksnote', '', get_string('machinechecks_note', 'qtype_archlab'));
        $mform->addElement('textarea', 'machinesolution', get_string('machinesolution', 'qtype_archlab'), $code);
        $mform->setType('machinesolution', PARAM_RAW);
        $mform->addElement('static', 'machinesolutionnote', '', get_string('machinesolution_note', 'qtype_archlab'));
        $mform->addElement('advcheckbox', 'machineshow', get_string('machineshow', 'qtype_archlab'));
        $mform->setDefault('machineshow', 1);
        $mform->addElement('advcheckbox', 'machinereport', get_string('checkreport', 'qtype_archlab'));
        return ['machinereport', 'machinecomputer', 'machinesetup', 'machinesetupnote', 'machinechecks', 'machinechecksnote',
            'machinesolution',
            'machinesolutionnote', 'machineshow'];
    }

    #[\Override]
    public static function config_from_form(array $data): array {
        $scene = ['computer' => $data['machinecomputer'] ?? 'new'];
        $setup = array_values(self::lines($data['machinesetup'] ?? ''));
        if ($setup) {
            $scene['setup'] = $setup;
        }
        $constraints = empty($data['machinereport']) ? [] : ['constraints' => ['report' => true]];
        return $constraints + [
            'schema' => 'archlab-v1',
            'module' => 'install',
            'scene' => $scene,
            'spec' => ['checks' => array_values(self::lines($data['machinechecks'] ?? ''))],
            'solution' => array_values(self::lines($data['machinesolution'] ?? '')),
            'show' => !empty($data['machineshow']),
        ];
    }

    #[\Override]
    public static function form_from_config(array $config): array {
        return [
            'machinecomputer' => $config['scene']['computer'] ?? 'new',
            'machinesetup' => implode("\n", $config['scene']['setup'] ?? []),
            'machinechecks' => implode("\n", $config['spec']['checks'] ?? []),
            'machinesolution' => implode("\n", $config['solution'] ?? []),
            'machineshow' => (int) !empty($config['show']),
            'machinereport' => (int) !empty($config['constraints']['report']),
        ];
    }

    /**
     * The first command that is refused, as a message, carrying out the others.
     *
     * @param array $state
     * @param string[] $lines by line number
     * @return string empty when every command is done
     */
    private static function refused(array &$state, array $lines): string {
        foreach ($lines as $number => $line) {
            $reason = str_contains($line, ';') ? 'syntax' : install::apply($state, $line);
            if ($reason !== null) {
                return get_string('error_command', 'qtype_archlab', (object) ['line' => $number,
                    'reason' => get_string('err_' . $reason, 'filter_archlab')]);
            }
        }
        return '';
    }

    #[\Override]
    public static function form_errors(array $data): array {
        $setup = self::lines($data['machinesetup'] ?? '');
        $checks = self::lines($data['machinechecks'] ?? '');
        $solution = self::lines($data['machinesolution'] ?? '');
        if (count($setup) > install::MAX_SETUP) {
            return ['machinesetup' => get_string('error_toomanylines', 'qtype_archlab', install::MAX_SETUP)];
        }
        if (!$checks || count($checks) > install::MAX_CHECKS) {
            return ['machinechecks' => get_string('error_checkcount', 'qtype_archlab', install::MAX_CHECKS)];
        }
        foreach ($checks as $number => $line) {
            if (!install::parse_check($line)) {
                return ['machinechecks' => get_string('error_assertion', 'qtype_archlab', $number)];
            }
        }
        if (!$solution || count($solution) > install::MAX_COMMANDS) {
            return ['machinesolution' => get_string('error_commandcount', 'qtype_archlab', install::MAX_COMMANDS)];
        }
        $state = install::initial($data['machinecomputer'] ?? null);
        $error = self::refused($state, $setup);
        if ($error !== '') {
            return ['machinesetup' => $error];
        }
        $state['env'] = ['type' => 'off', 'value' => ''];
        if (install::evaluate($state, array_values($checks))['right'] === count($checks)) {
            return ['machinechecks' => get_string('error_alreadymet', 'qtype_archlab')];
        }
        $error = self::refused($state, $solution);
        if ($error !== '') {
            return ['machinesolution' => $error];
        }
        $results = install::evaluate($state, array_values($checks))['results'];
        $unmet = array_search(false, $results, true);
        if ($unmet !== false) {
            $number = array_keys($checks)[$unmet];
            return ['machinesolution' => get_string('error_unmet', 'qtype_archlab', $number)];
        }
        return [];
    }
}
