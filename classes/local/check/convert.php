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
 * The convert check.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\check;

use qtype_archlab\local\engine\convert as engine;

/**
 * Conversions and arithmetic of numbers.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class convert extends base {
    #[\Override]
    public function expected_data(): array {
        $names = engine::asks_flags($this->config) ? ['answer', 'carry', 'overflow'] : ['answer'];
        return array_fill_keys($names, PARAM_RAW_TRIMMED);
    }

    #[\Override]
    public function grade(array $parts): array {
        return engine::check($this->config, $parts);
    }

    #[\Override]
    public function model_answer(): array {
        return engine::model_answer($this->config);
    }

    #[\Override]
    public function summarise(array $parts): string {
        $texts = [];
        foreach ($parts as $name => $text) {
            if ($text !== '') {
                $texts[] = $name === 'answer' ? $text : get_string($name, 'qtype_archlab') . ': ' . $text;
            }
        }
        return implode('; ', $texts);
    }

    #[\Override]
    public function controls(\question_attempt $qa, array $parts, \question_display_options $options): string {
        $label = ($this->config['mode'] ?? '') === 'signed'
            ? get_string('answer_decimal', 'qtype_archlab')
            : get_string('answer_base', 'qtype_archlab', $this->config['to'] ?? '');
        $html = $this->text_input($qa, 'answer', $label, $parts['answer'], (bool) $options->readonly);
        foreach (['carry', 'overflow'] as $flag) {
            if (isset($parts[$flag])) {
                $html .= $this->choice(
                    $qa,
                    $flag,
                    get_string($flag, 'qtype_archlab'),
                    ['0' => '0', '1' => '1'],
                    $parts[$flag],
                    (bool) $options->readonly
                );
            }
        }
        return $html;
    }

    #[\Override]
    public static function add_elements(\MoodleQuickForm $mform): array {
        $modes = [];
        foreach (engine::MODES as $mode) {
            $modes[$mode] = get_string('mode_' . $mode, 'qtype_archlab');
        }
        $bases = array_combine(engine::BASES, engine::BASES);
        $mform->addElement('select', 'checkmode', get_string('checkmode', 'qtype_archlab'), $modes);
        $mform->addElement('text', 'checkvalue', get_string('checkvalue', 'qtype_archlab'), ['size' => 36]);
        $mform->setType('checkvalue', PARAM_RAW_TRIMMED);
        $mform->addElement('text', 'checkvalue2', get_string('checkvalue2', 'qtype_archlab'), ['size' => 36]);
        $mform->setType('checkvalue2', PARAM_RAW_TRIMMED);
        $mform->addElement('select', 'checkfrom', get_string('checkfrom', 'qtype_archlab'), $bases);
        $mform->setDefault('checkfrom', 10);
        $mform->addElement('select', 'checkto', get_string('checkto', 'qtype_archlab'), $bases);
        $mform->setDefault('checkto', 2);
        $mform->addElement('text', 'checkwidth', get_string('checkwidth', 'qtype_archlab'), ['size' => 4]);
        $mform->setType('checkwidth', PARAM_RAW_TRIMMED);
        $mform->setDefault('checkwidth', 8);
        $mform->addElement('advcheckbox', 'checkflags', get_string('checkflags', 'qtype_archlab'));
        $mform->hideIf('checkvalue2', 'checkmode', 'in', ['base', 'twos', 'signed']);
        $mform->hideIf('checkflags', 'checkmode', 'in', ['base', 'twos', 'signed']);
        $mform->hideIf('checkwidth', 'checkmode', 'eq', 'base');
        $mform->hideIf('checkfrom', 'checkmode', 'eq', 'twos');
        $mform->hideIf('checkto', 'checkmode', 'eq', 'signed');
        return ['checkmode', 'checkvalue', 'checkvalue2', 'checkfrom', 'checkto', 'checkwidth', 'checkflags'];
    }

    #[\Override]
    public static function config_from_form(array $data): array {
        $mode = (string) ($data['checkmode'] ?? 'base');
        $arithmetic = $mode === 'add' || $mode === 'sub';
        $config = ['mode' => $mode, 'value' => trim((string) ($data['checkvalue'] ?? ''))];
        if ($arithmetic) {
            $config['value2'] = trim((string) ($data['checkvalue2'] ?? ''));
            $config['flags'] = !empty($data['checkflags']);
        }
        if ($mode !== 'twos') {
            $config['from'] = self::whole($data['checkfrom'] ?? '');
        }
        if ($mode !== 'signed') {
            $config['to'] = self::whole($data['checkto'] ?? '');
        }
        if ($mode !== 'base') {
            $config['width'] = self::whole($data['checkwidth'] ?? '');
        }
        return $config;
    }

    #[\Override]
    public static function form_from_config(array $config): array {
        $fields = [];
        foreach (['mode', 'value', 'value2', 'from', 'to', 'width', 'flags'] as $key) {
            if (isset($config[$key])) {
                $fields['check' . $key] = $config[$key];
            }
        }
        return $fields;
    }

    #[\Override]
    public static function form_errors(array $data): array {
        $errors = [];
        foreach (engine::solve(self::config_from_form($data))['errors'] as $code) {
            if ($code === 'mode') {
                $errors['checkmode'] = get_string('required');
            } else {
                $errors['check' . $code] = get_string('error_' . $code, 'qtype_archlab');
            }
        }
        return $errors;
    }
}
