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

use qtype_archlab\local\engine\bios as engine;
use qtype_archlab\local\engine\diag;

/**
 * The student sets the BIOS of a computer in the workspace of filter_archlab; the server judges the saved settings.
 *
 * The definition is a bios scenario with the tool setup.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class bios_state extends base {
    /** The settings with a choice of values in the form. */
    private const CHOICES = ['virtualization', 'xmp', 'secureBoot', 'password'];

    /** The settings a scenario can fix, in the order they are counted. */
    private const REQUIRABLE = ['date', 'time', 'virtualization', 'xmp', 'secureBoot', 'password', 'fan', 'overclock'];

    #[\Override]
    public function expected_data(): array {
        return ['settings' => PARAM_RAW_TRIMMED];
    }

    #[\Override]
    public function is_answered(string $name, string $text): bool {
        return $text !== '' && engine::parse($text) !== null;
    }

    #[\Override]
    public function grade(array $parts): array {
        $result = engine::check($this->config, engine::parse($parts['settings'] ?? ''));
        return ['right' => $result['right'], 'total' => $result['total']];
    }

    #[\Override]
    public function model_answer(): array {
        $settings = engine::solve($this->config);
        return $settings ? ['settings' => engine::serialize($settings)] : [];
    }

    #[\Override]
    public function summarise(array $parts): string {
        $settings = engine::parse($parts['settings'] ?? '');
        if (!$settings) {
            return '';
        }
        $on = fn($key) => get_string($settings[$key] ? 'value_on' : 'value_off', 'filter_archlab');
        $boot = array_map(fn($device) => get_string('boot_' . $device, 'filter_archlab'), $settings['boot']);
        $text = $settings['date'] . ' ' . $settings['time'] . '; ' . get_string('set_boot', 'filter_archlab') . ': '
            . implode(' > ', $boot);
        foreach (['virtualization', 'xmp', 'secureBoot'] as $key) {
            $text .= '; ' . get_string('set_' . $key, 'filter_archlab') . ': ' . $on($key);
        }
        return get_string('answer_settings', 'qtype_archlab', $text);
    }

    #[\Override]
    public function controls(\question_attempt $qa, array $parts, \question_display_options $options): string {
        global $PAGE;
        $id = $qa->get_qt_field_name('workspace');
        $input = ['type' => 'hidden', 'name' => $qa->get_qt_field_name('settings'), 'value' => $parts['settings']];
        if ($options->readonly) {
            $input['readonly'] = 'readonly';
        }
        $PAGE->requires->js_call_amd('filter_archlab/question', 'init', [$id, 'bios_state']);
        return \html_writer::div(
            \html_writer::empty_tag('input', $input) . \html_writer::div('', '', ['data-region' => 'workspace']),
            '',
            ['id' => $id, 'data-config' => json_encode($this->config)]
        );
    }

    /**
     * A group of boxes, one for each place to start from.
     *
     * @param \MoodleQuickForm $mform
     * @param string $name
     * @param string $label
     * @return string the name of the group
     */
    private static function device_boxes(\MoodleQuickForm $mform, string $name, string $label): string {
        $boxes = [];
        foreach (diag::get()['bios']['devices'] as $device) {
            $boxes[] = $mform->createElement('advcheckbox', $name . $device, '', get_string('boot_' . $device, 'filter_archlab'));
        }
        $mform->addGroup($boxes, $name . 'group', $label, ' ', false);
        return $name . 'group';
    }

    /**
     * The choices of a setting that can be required.
     *
     * @param string $key
     * @return array
     */
    private static function required_choices(string $key): array {
        $any = ['' => get_string('checkrequire_any', 'qtype_archlab')];
        $data = diag::get()['bios'];
        if (in_array($key, self::CHOICES, true)) {
            return $any + ['on' => get_string('value_on', 'filter_archlab'), 'off' => get_string('value_off', 'filter_archlab')];
        }
        if ($key === 'fan') {
            $names = array_map(fn($fan) => get_string('fan_' . $fan, 'filter_archlab'), $data['fans']);
            return $any + array_combine($data['fans'], $names);
        }
        $choices = [];
        foreach ($data['overclocks'] as $value) {
            $choices[(string) $value] = $value === 0 ? get_string('oc_none', 'filter_archlab')
                : get_string('oc_plus', 'filter_archlab', $value);
        }
        return $any + $choices;
    }

    #[\Override]
    public static function add_elements(\MoodleQuickForm $mform): array {
        $names = [self::device_boxes($mform, 'checkbiosbootable', get_string('checkbootable', 'qtype_archlab')),
            self::device_boxes($mform, 'checkbiosunsigned', get_string('checkunsigned', 'qtype_archlab'))];
        $abilities = ['checkbiosvirt' => 'checkvirt', 'checkbiosxmp' => 'checkxmp', 'checkbiosoverclock' => 'checkoverclock'];
        foreach ($abilities as $name => $label) {
            $mform->addElement('advcheckbox', $name, get_string($label, 'qtype_archlab'));
            $mform->setDefault($name, 1);
            $names[] = $name;
        }
        $mform->addElement('textarea', 'checkbiosstart', get_string('checkstart', 'qtype_archlab'), ['rows' => 4, 'cols' => 50]);
        $mform->setType('checkbiosstart', PARAM_RAW);
        $mform->addElement('static', 'checkbiosstartnote', '', get_string('checkstart_note', 'qtype_archlab'));
        $names[] = 'checkbiosstart';
        $names[] = 'checkbiosstartnote';
        $mform->addElement('static', 'checkbiosrequire', get_string('checkrequire', 'qtype_archlab'), '');
        $names[] = 'checkbiosrequire';
        foreach (self::REQUIRABLE as $key) {
            $name = 'checkbiosset' . $key;
            $label = get_string('set_' . $key, 'filter_archlab');
            if ($key === 'date' || $key === 'time') {
                $mform->addElement('text', $name, $label, ['size' => 12]);
                $mform->setType($name, PARAM_RAW_TRIMMED);
            } else {
                $mform->addElement('select', $name, $label, self::required_choices($key));
            }
            $names[] = $name;
        }
        $any = ['' => get_string('checkrequire_any', 'qtype_archlab')];
        foreach (['checkbiosfirst' => 'checkbootfirst', 'checkbiosfrom' => 'checkbootsfrom'] as $name => $label) {
            $choices = $any;
            foreach (diag::get()['bios']['devices'] as $device) {
                $choices[$device] = get_string('boot_' . $device, 'filter_archlab');
            }
            $mform->addElement('select', $name, get_string($label, 'qtype_archlab'), $choices);
            $names[] = $name;
        }
        $mform->addElement('advcheckbox', 'checkbiosstable', get_string('checkstable', 'qtype_archlab'));
        $names[] = 'checkbiosstable';
        return $names;
    }

    #[\Override]
    public static function config_from_form(array $data): array {
        $devices = diag::get()['bios']['devices'];
        $pick = fn($group) => array_values(array_filter($devices, fn($d) => !empty($data[$group . $d])));
        $scene = ['tool' => 'setup', 'machine' => [
            'virt' => !empty($data['checkbiosvirt']), 'xmp' => !empty($data['checkbiosxmp']),
            'overclock' => !empty($data['checkbiosoverclock']),
            'bootable' => $pick('checkbiosbootable'), 'unsigned' => $pick('checkbiosunsigned'),
        ]];
        $start = json_decode((string) ($data['checkbiosstart'] ?? ''), true);
        if (is_array($start) && $start) {
            $scene['settings'] = $start;
        }
        $set = [];
        foreach (self::REQUIRABLE as $key) {
            $value = trim((string) ($data['checkbiosset' . $key] ?? ''));
            if ($value === '') {
                continue;
            }
            if (in_array($key, self::CHOICES, true)) {
                $set[$key] = $value === 'on';
            } else if ($key === 'overclock') {
                $set[$key] = (int) $value;
            } else {
                $set[$key] = $value;
            }
        }
        $spec = [];
        if ($set) {
            $spec['set'] = $set;
        }
        foreach (['bootFirst' => 'checkbiosfirst', 'bootsFrom' => 'checkbiosfrom'] as $key => $field) {
            if (!empty($data[$field])) {
                $spec[$key] = $data[$field];
            }
        }
        if (!empty($data['checkbiosstable'])) {
            $spec['stable'] = true;
        }
        return ['schema' => 'archlab-v1', 'module' => 'bios', 'scene' => $scene, 'spec' => $spec];
    }

    #[\Override]
    public static function form_from_config(array $config): array {
        $machine = engine::machine_of($config['scene']['machine'] ?? null);
        $spec = $config['spec'] ?? [];
        $fields = [
            'checkbiosvirt' => (int) $machine['virt'], 'checkbiosxmp' => (int) $machine['xmp'],
            'checkbiosoverclock' => (int) $machine['overclock'],
            'checkbiosstart' => empty($config['scene']['settings']) ? '' : json_encode($config['scene']['settings']),
            'checkbiosfirst' => $spec['bootFirst'] ?? '', 'checkbiosfrom' => $spec['bootsFrom'] ?? '',
            'checkbiosstable' => (int) !empty($spec['stable']),
        ];
        foreach (diag::get()['bios']['devices'] as $device) {
            $fields['checkbiosbootable' . $device] = (int) in_array($device, $machine['bootable'], true);
            $fields['checkbiosunsigned' . $device] = (int) in_array($device, $machine['unsigned'], true);
        }
        foreach (self::REQUIRABLE as $key) {
            $value = $spec['set'][$key] ?? null;
            if (is_bool($value)) {
                $value = $value ? 'on' : 'off';
            }
            $fields['checkbiosset' . $key] = $value === null ? '' : (string) $value;
        }
        return $fields;
    }

    #[\Override]
    public static function form_errors(array $data): array {
        $errors = [];
        $start = trim((string) ($data['checkbiosstart'] ?? ''));
        if ($start !== '' && engine::with_defaults(json_decode($start, true)) === null) {
            $errors['checkbiosstart'] = get_string('error_start', 'qtype_archlab');
        }
        foreach (['date' => 'valid_date', 'time' => 'valid_time'] as $key => $test) {
            $value = trim((string) ($data['checkbiosset' . $key] ?? ''));
            if ($value !== '' && !engine::$test($value)) {
                $errors['checkbiosset' . $key] = get_string($key === 'date' ? 'bios_baddate' : 'bios_badtime', 'filter_archlab');
            }
        }
        if ($errors) {
            return $errors;
        }
        $config = self::config_from_form($data);
        if (!engine::requirements($config['spec'])) {
            return ['checkbiosstable' => get_string('error_nothing', 'qtype_archlab')];
        }
        if (!engine::solve($config)) {
            return ['checkbiosstable' => get_string('error_bios_unsolvable', 'qtype_archlab')];
        }
        return [];
    }
}
