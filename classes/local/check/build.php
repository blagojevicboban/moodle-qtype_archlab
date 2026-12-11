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
 * The build check.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\check;

use qtype_archlab\local\engine\build as engine;
use qtype_archlab\local\engine\catalog;
use qtype_archlab\local\engine\solver;

/**
 * The student assembles a computer in the workspace of filter_archlab; the server replays what was put in and judges it.
 *
 * The definition is a build scenario of the archlab-v1 format.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class build extends base {
    /** Longest build as text in characters. */
    private const MAX_BUILD = 3000;

    /** Most parts a question gives the student. */
    private const MAX_STOCK = 64;

    /** What a customer can require. */
    private const MUST_HAVE = ['wifi', 'optical'];

    /** Ports a customer can require. */
    private const PORTS = ['hdmi', 'dp', 'vga', 'usb_a', 'usb_c', 'rj45', 'audio'];

    #[\Override]
    public function expected_data(): array {
        return ['assembly' => PARAM_RAW_TRIMMED];
    }

    #[\Override]
    public function is_answered(string $name, string $text): bool {
        return $text !== '' && strlen($text) <= self::MAX_BUILD;
    }

    #[\Override]
    public function grade(array $parts): array {
        $text = substr($parts['assembly'] ?? '', 0, self::MAX_BUILD);
        $result = engine::check($this->config, engine::parse($text));
        return ['right' => $result['right'], 'total' => $result['total']];
    }

    #[\Override]
    public function model_answer(): array {
        $build = solver::solve($this->config);
        return $build ? ['assembly' => engine::serialize($build)] : [];
    }

    #[\Override]
    public function summarise(array $parts): string {
        $catalog = catalog::get();
        $names = [];
        foreach (engine::parse($parts['assembly'] ?? '') as $entry) {
            $prefix = isset($catalog['parts'][$entry['part']]) ? 'part_' : 'supply_';
            $known = isset($catalog['parts'][$entry['part']]) || isset($catalog['supplies'][$entry['part']]);
            $names[] = $known ? get_string($prefix . $entry['part'], 'filter_archlab') : $entry['part'];
        }
        return $names ? get_string('answer_assembly', 'qtype_archlab', implode('; ', $names)) : '';
    }

    #[\Override]
    public function controls(\question_attempt $qa, array $parts, \question_display_options $options): string {
        global $PAGE;
        $id = $qa->get_qt_field_name('workspace');
        $input = ['type' => 'hidden', 'name' => $qa->get_qt_field_name('assembly'), 'value' => $parts['assembly']];
        if ($options->readonly) {
            $input['readonly'] = 'readonly';
        }
        $PAGE->requires->js_call_amd('filter_archlab/question', 'init', [$id]);
        return \html_writer::div(
            \html_writer::empty_tag('input', $input) . \html_writer::div('', '', ['data-region' => 'workspace']),
            '',
            ['id' => $id, 'data-config' => json_encode($this->config)]
        );
    }

    #[\Override]
    public static function add_elements(\MoodleQuickForm $mform): array {
        $catalog = catalog::get();
        $cases = [];
        foreach (array_keys($catalog['cases']) as $case) {
            $cases[$case] = get_string('case_' . $case, 'filter_archlab');
        }
        $mform->addElement('select', 'checkcase', get_string('checkcase', 'qtype_archlab'), $cases);
        $mform->addElement('textarea', 'checkstock', get_string('checkstock', 'qtype_archlab'), ['rows' => 12, 'cols' => 40]);
        $mform->setType('checkstock', PARAM_RAW);
        $known = implode(', ', array_keys($catalog['parts']));
        $mform->addElement('static', 'checkstocknote', '', get_string('checkstock_note', 'qtype_archlab', $known));
        $purposes = ['' => get_string('checkpurpose_none', 'qtype_archlab')];
        foreach (array_keys($catalog['purposes']) as $purpose) {
            $purposes[$purpose] = get_string('purpose_' . $purpose, 'filter_archlab');
        }
        $mform->addElement('select', 'checkpurpose', get_string('checkpurpose', 'qtype_archlab'), $purposes);
        $mform->addElement('text', 'checkbudget', get_string('checkbudget', 'qtype_archlab'), ['size' => 10]);
        $mform->setType('checkbudget', PARAM_RAW_TRIMMED);
        $names = ['checkcase', 'checkstock', 'checkstocknote', 'checkpurpose', 'checkbudget'];
        foreach (['checkmusthave' => ['has_', self::MUST_HAVE], 'checkports' => ['port_', self::PORTS]] as $group => $list) {
            [$prefix, $values] = $list;
            $boxes = [];
            foreach ($values as $value) {
                $label = get_string($prefix . $value, 'filter_archlab');
                $boxes[] = $mform->createElement('advcheckbox', $group . $value, '', $label);
            }
            $mform->addGroup($boxes, $group . 'group', get_string($group, 'qtype_archlab'), ' ', false);
            $names[] = $group . 'group';
        }
        $modes = [];
        foreach (['guided', 'free'] as $mode) {
            $modes[$mode] = get_string('checkassembly_' . $mode, 'qtype_archlab');
        }
        $mform->addElement('select', 'checkassembly', get_string('checkassembly', 'qtype_archlab'), $modes);
        $mform->addElement('advcheckbox', 'checksteporder', get_string('checksteporder', 'qtype_archlab'));
        $mform->setDefault('checksteporder', 1);
        return array_merge($names, ['checkassembly', 'checksteporder']);
    }

    #[\Override]
    public static function config_from_form(array $data): array {
        $spec = [];
        if (!empty($data['checkpurpose'])) {
            $spec['purpose'] = $data['checkpurpose'];
        }
        $budget = self::money($data['checkbudget'] ?? '');
        if ($budget !== null) {
            $spec['budgetMinor'] = $budget;
        }
        foreach (['mustHave' => ['checkmusthave', self::MUST_HAVE], 'ports' => ['checkports', self::PORTS]] as $key => $list) {
            [$group, $values] = $list;
            $spec[$key] = array_values(array_filter($values, fn($value) => !empty($data[$group . $value])));
        }
        return [
            'schema' => 'archlab-v1',
            'module' => 'build',
            'scene' => ['case' => $data['checkcase'] ?? 'atx_mid', 'stock' => array_values(self::lines($data['checkstock'] ?? ''))],
            'spec' => $spec,
            'constraints' => ['mode' => ($data['checkassembly'] ?? '') === 'free' ? 'free' : 'guided',
                'stepOrder' => !empty($data['checksteporder'])],
        ];
    }

    #[\Override]
    public static function form_from_config(array $config): array {
        $spec = $config['spec'] ?? [];
        $budget = $spec['budgetMinor'] ?? null;
        $fields = [
            'checkcase' => $config['scene']['case'] ?? 'atx_mid',
            'checkstock' => implode("\n", $config['scene']['stock'] ?? []),
            'checkpurpose' => $spec['purpose'] ?? '',
            'checkbudget' => $budget === null ? '' : sprintf('%d.%02d', intdiv($budget, 100), $budget % 100),
            'checkassembly' => $config['constraints']['mode'] ?? 'guided',
            'checksteporder' => (int) !empty($config['constraints']['stepOrder']),
        ];
        foreach (self::MUST_HAVE as $value) {
            $fields['checkmusthave' . $value] = (int) in_array($value, $spec['mustHave'] ?? [], true);
        }
        foreach (self::PORTS as $value) {
            $fields['checkports' . $value] = (int) in_array($value, $spec['ports'] ?? [], true);
        }
        return $fields;
    }

    #[\Override]
    public static function form_errors(array $data): array {
        $errors = [];
        $parts = catalog::get()['parts'];
        $stock = self::lines($data['checkstock'] ?? '');
        foreach ($stock as $line) {
            if (!isset($parts[$line])) {
                $errors['checkstock'] = get_string('error_stockline', 'qtype_archlab', s($line));
                break;
            }
        }
        if (!$stock || count($stock) > self::MAX_STOCK) {
            $errors['checkstock'] = get_string('error_stockcount', 'qtype_archlab', self::MAX_STOCK);
        }
        $budget = trim((string) ($data['checkbudget'] ?? ''));
        if ($budget !== '' && self::money($budget) === null) {
            $errors['checkbudget'] = get_string('error_budget', 'qtype_archlab');
        }
        if (!$errors && !solver::solve(self::config_from_form($data))) {
            $errors['checkstock'] = get_string('error_unsolvable', 'qtype_archlab');
        }
        return $errors;
    }

    /**
     * An amount such as "900" or "900,50" in the smallest unit of money, without floating point.
     *
     * @param mixed $text
     * @return int|null
     */
    private static function money($text): ?int {
        if (!preg_match('/^(\d{1,7})(?:[.,](\d{1,2}))?\z/', trim((string) $text), $m)) {
            return null;
        }
        return (int) $m[1] * 100 + (int) str_pad($m[2] ?? '', 2, '0');
    }
}
