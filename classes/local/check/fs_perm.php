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

use qtype_archlab\local\engine\fs;

/**
 * The student works out the mode of a file after chmod and chown, and whether a user can read, write or run it.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class fs_perm extends base {
    #[\Override]
    public function expected_data(): array {
        return array_fill_keys(array_keys(fs::expected($this->config) ?? []), PARAM_RAW_TRIMMED);
    }

    #[\Override]
    public function grade(array $parts): array {
        return fs::check($this->config, $parts);
    }

    #[\Override]
    public function model_answer(): array {
        return fs::expected($this->config) ?? [];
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
        $scene = fs::normalize($this->config['scene'] ?? null);
        $spec = $this->config['spec'] ?? [];
        if (!$scene) {
            return '';
        }
        $rows = [];
        foreach ($scene['nodes'] as $n) {
            $kind = get_string($n['type'] === 'd' ? 'word_dir' : 'word_file', 'filter_archlab');
            $rows[] = [s($n['path']), $kind, s($n['owner']), s($n['group']), fs::octal($n['mode'])];
        }
        $html = $this->table([get_string('head_path', 'filter_archlab'), get_string('head_type', 'filter_archlab'),
            get_string('head_owner', 'filter_archlab'), get_string('head_group', 'filter_archlab'),
            get_string('head_octal', 'filter_archlab')], $rows);
        $users = [];
        foreach ($scene['users'] as $name => $groups) {
            $users[] = s($name) . ': ' . s(implode(' ', $groups));
        }
        $html .= \html_writer::alist($users);
        $commands = [];
        foreach ($scene['ops'] as $op) {
            $commands[] = $op['op'] === 'chmod' ? 'chmod ' . s($op['mode']) . ' ' . s($op['path'])
                : 'chown ' . s(($op['owner'] ?? '') . ':' . ($op['group'] ?? '')) . ' ' . s($op['path']);
        }
        if ($commands) {
            $html .= \html_writer::tag('p', get_string('stmt_commands', 'qtype_archlab')) . \html_writer::alist($commands);
        }
        $readonly = (bool) $options->readonly;
        foreach (array_keys($this->expected_data()) as $name) {
            if ($name === 'mode') {
                $html .= \html_writer::tag('p', get_string('stmt_mode', 'qtype_archlab', s($spec['path'])));
                $label = get_string('answer_mode', 'qtype_archlab');
                $html .= $this->text_input($qa, 'mode', $label, $parts['mode'] ?? '', $readonly);
            } else {
                $label = get_string('stmt_access', 'qtype_archlab', (object) ['user' => s($spec['user']),
                    'access' => get_string('access_' . $spec['access'], 'filter_archlab'), 'path' => s($spec['path'])]);
                $choices = ['yes' => get_string('word_yes', 'filter_archlab'), 'no' => get_string('word_no', 'filter_archlab')];
                $html .= $this->choice($qa, 'access', $label, $choices, $parts['access'] ?? '', $readonly);
            }
        }
        return $html;
    }

    #[\Override]
    public static function add_elements(\MoodleQuickForm $mform): array {
        $code = ['rows' => 4, 'cols' => 50, 'class' => 'text-monospace font-monospace'];
        $mform->addElement('textarea', 'fsnodes', get_string('fsnodes', 'qtype_archlab'), $code);
        $mform->setType('fsnodes', PARAM_RAW);
        $mform->addElement('static', 'fsnodesnote', '', get_string('fsnodes_note', 'qtype_archlab'));
        $mform->addElement('textarea', 'fsusers', get_string('fsusers', 'qtype_archlab'), ['rows' => 3] + $code);
        $mform->setType('fsusers', PARAM_RAW);
        $mform->addElement('static', 'fsusersnote', '', get_string('fsusers_note', 'qtype_archlab'));
        $mform->addElement('textarea', 'fsops', get_string('fsops', 'qtype_archlab'), ['rows' => 3] + $code);
        $mform->setType('fsops', PARAM_RAW);
        $mform->addElement('static', 'fsopsnote', '', get_string('fsops_note', 'qtype_archlab'));
        $mform->addElement('text', 'fspath', get_string('fspath', 'qtype_archlab'), ['size' => 40]);
        $mform->setType('fspath', PARAM_RAW_TRIMMED);
        $mform->addElement('advcheckbox', 'fsaskmode', get_string('fsaskmode', 'qtype_archlab'));
        $mform->setDefault('fsaskmode', 1);
        $mform->addElement('advcheckbox', 'fsaskaccess', get_string('fsaskaccess', 'qtype_archlab'));
        $mform->addElement('text', 'fsuser', get_string('fsuser', 'qtype_archlab'), ['size' => 16]);
        $mform->setType('fsuser', PARAM_RAW_TRIMMED);
        $mform->hideIf('fsuser', 'fsaskaccess', 'eq', 0);
        $access = [];
        foreach (fs::ACCESS as $a) {
            $access[$a] = get_string('access_' . $a, 'filter_archlab');
        }
        $mform->addElement('select', 'fsaccess', get_string('fsaccess', 'qtype_archlab'), $access);
        $mform->hideIf('fsaccess', 'fsaskaccess', 'eq', 0);
        return ['fsnodes', 'fsnodesnote', 'fsusers', 'fsusersnote', 'fsops', 'fsopsnote', 'fspath', 'fsaskmode',
            'fsaskaccess', 'fsuser', 'fsaccess'];
    }

    /**
     * The words of a line.
     *
     * @param string $line
     * @return string[]
     */
    private static function words(string $line): array {
        return array_values(array_filter(preg_split('/[\s,;]+/', $line), fn($w) => $w !== ''));
    }

    #[\Override]
    public static function config_from_form(array $data): array {
        $nodes = [];
        foreach (self::lines($data['fsnodes'] ?? '') as $line) {
            $w = self::words($line);
            $nodes[] = ['path' => $w[0], 'type' => $w[1] ?? null, 'owner' => $w[2] ?? null, 'group' => $w[3] ?? null,
                'mode' => $w[4] ?? null];
        }
        $users = [];
        foreach (self::lines($data['fsusers'] ?? '') as $line) {
            $parts = explode(':', $line, 2);
            $users[trim($parts[0])] = self::words($parts[1] ?? '');
        }
        $ops = [];
        foreach (self::lines($data['fsops'] ?? '') as $line) {
            $w = self::words($line);
            if (($w[0] ?? '') === 'chown') {
                $op = ['op' => 'chown', 'path' => $w[1] ?? '', 'owner' => ($w[2] ?? '-') === '-' ? null : $w[2],
                    'group' => ($w[3] ?? '-') === '-' ? null : $w[3]];
                $ops[] = array_filter($op, fn($v) => $v !== null);
            } else {
                $ops[] = ['op' => $w[0], 'path' => $w[1] ?? '', 'mode' => $w[2] ?? null];
            }
        }
        $spec = ['path' => $data['fspath'] ?? '', 'asks' => ['mode' => !empty($data['fsaskmode']),
            'access' => !empty($data['fsaskaccess'])]];
        if (!empty($data['fsaskaccess'])) {
            $spec += ['user' => $data['fsuser'] ?? '', 'access' => $data['fsaccess'] ?? 'r'];
        }
        // An empty list of users would be written as a list, not as an object.
        $scene = ['tool' => 'perms', 'nodes' => $nodes, 'ops' => $ops];
        if ($users) {
            $scene['users'] = $users;
        }
        return ['schema' => 'archlab-v1', 'module' => 'files', 'scene' => $scene, 'spec' => $spec];
    }

    #[\Override]
    public static function form_from_config(array $config): array {
        $scene = $config['scene'] ?? [];
        $nodes = [];
        foreach ((array) ($scene['nodes'] ?? []) as $n) {
            $nodes[] = $n['path'] . ' ' . ($n['type'] ?? 'f') . ' ' . $n['owner'] . ' ' . $n['group'] . ' ' . $n['mode'];
        }
        $users = [];
        foreach ((array) ($scene['users'] ?? []) as $name => $groups) {
            $users[] = trim($name . ': ' . implode(' ', $groups));
        }
        $ops = [];
        foreach ((array) ($scene['ops'] ?? []) as $op) {
            $ops[] = $op['op'] === 'chmod' ? 'chmod ' . $op['path'] . ' ' . $op['mode']
                : 'chown ' . $op['path'] . ' ' . ($op['owner'] ?? '-') . ' ' . ($op['group'] ?? '-');
        }
        $spec = $config['spec'] ?? [];
        return ['fsnodes' => implode("\n", $nodes), 'fsusers' => implode("\n", $users), 'fsops' => implode("\n", $ops),
            'fspath' => $spec['path'] ?? '', 'fsaskmode' => (int) ($spec['asks']['mode'] ?? 1),
            'fsaskaccess' => (int) !empty($spec['asks']['access']), 'fsuser' => $spec['user'] ?? '',
            'fsaccess' => $spec['access'] ?? 'r'];
    }

    #[\Override]
    public static function form_errors(array $data): array {
        $config = self::config_from_form($data);
        $errors = [];
        $scene = fs::normalize($config['scene']);
        if (!$scene || fs::apply($scene) === null) {
            $errors['fsnodes'] = get_string('error_scene_fs', 'qtype_archlab');
        } else if (!fs::expected($config)) {
            $errors['fspath'] = get_string('error_fspath', 'qtype_archlab');
        } else if (
            !empty($data['fsaskaccess']) && $config['spec']['user'] !== 'root'
                && !array_key_exists($config['spec']['user'], $scene['users'])
        ) {
            $errors['fsuser'] = get_string('error_fsuser', 'qtype_archlab');
        }
        if (!$errors && !array_filter($config['spec']['asks'])) {
            $errors['fsaskmode'] = get_string('error_asks', 'qtype_archlab');
        }
        return $errors;
    }
}
