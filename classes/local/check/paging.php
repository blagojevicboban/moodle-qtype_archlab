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

use qtype_archlab\local\engine\memory;

/**
 * The student works out page replacement, an address translation or the hits of a cache.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class paging extends base {
    /** What each tool asks. */
    private const ASKS = ['paging' => ['faults', 'frames'], 'translate' => ['physical'], 'cache' => ['hits']];

    /**
     * The tool of the question.
     *
     * @return string
     */
    private function tool(): string {
        $tool = $this->config['scene']['tool'] ?? 'paging';
        return isset(self::ASKS[$tool]) ? $tool : 'paging';
    }

    #[\Override]
    public function expected_data(): array {
        return array_fill_keys(self::ASKS[$this->tool()], PARAM_RAW_TRIMMED);
    }

    #[\Override]
    public function grade(array $parts): array {
        return memory::check($this->config, $parts);
    }

    #[\Override]
    public function model_answer(): array {
        return memory::expected($this->config) ?? [];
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

    /**
     * A list of numbers as text; a negative number is a page that is not in memory.
     *
     * @param array $list
     * @return string
     */
    private static function words(array $list): string {
        return s(implode(' ', array_map(fn($n) => $n < 0 ? '-' : $n, $list)));
    }

    #[\Override]
    public function controls(\question_attempt $qa, array $parts, \question_display_options $options): string {
        $scene = memory::normalize($this->config['scene'] ?? null);
        if (!$scene) {
            return '';
        }
        $algo = isset($scene['algo']) ? get_string('algo_' . $scene['algo'], 'filter_archlab') : '';
        if ($scene['tool'] === 'paging') {
            $text = get_string('stmt_paging', 'qtype_archlab', (object) ['algo' => $algo, 'frames' => $scene['frames'],
                'refs' => self::words($scene['refs'])]);
        } else if ($scene['tool'] === 'translate') {
            $text = get_string('stmt_translate', 'qtype_archlab', (object) ['size' => $scene['pageSize'],
                'table' => self::words($scene['table']), 'address' => $scene['address']]);
        } else {
            $text = get_string('stmt_cache', 'qtype_archlab', (object) ['lines' => $scene['lines'], 'ways' => $scene['ways'],
                'block' => $scene['block'], 'algo' => $algo, 'list' => self::words($scene['addresses'])]);
        }
        $html = \html_writer::tag('p', $text);
        foreach (array_keys($this->expected_data()) as $name) {
            $label = get_string('answer_' . $name, 'qtype_archlab');
            $html .= $this->text_input($qa, $name, $label, $parts[$name] ?? '', (bool) $options->readonly);
        }
        return $html;
    }

    #[\Override]
    public static function add_elements(\MoodleQuickForm $mform): array {
        $tools = [];
        foreach (memory::TOOLS as $tool) {
            $tools[$tool] = get_string('tool_' . $tool, 'filter_archlab');
        }
        $algos = [];
        foreach (memory::PAGING_ALGOS as $algo) {
            $algos[$algo] = get_string('algo_' . $algo, 'filter_archlab');
        }
        $mform->addElement('select', 'pagetool', get_string('pagetool', 'qtype_archlab'), $tools);
        $mform->addElement('select', 'pagealgo', get_string('pagealgo', 'qtype_archlab'), $algos);
        $mform->hideIf('pagealgo', 'pagetool', 'eq', 'translate');
        $fields = [
            'pageframes' => ['paging', '3'], 'pagelist' => ['paging cache', '7 0 1 2 0 3 0 4'],
            'pagesize' => ['translate', '1024'], 'pagetable' => ['translate', '5 2 - 7'],
            'pageaddress' => ['translate', '1030'], 'pagelines' => ['cache', '4'], 'pageways' => ['cache', '2'],
            'pageblock' => ['cache', '4'],
        ];
        $names = ['pagetool', 'pagealgo'];
        foreach ($fields as $name => [$for, $default]) {
            $mform->addElement('text', $name, get_string($name, 'qtype_archlab'), ['size' => $name === 'pagelist' ? 50 : 20]);
            $mform->setType($name, PARAM_RAW_TRIMMED);
            $mform->setDefault($name, $default);
            foreach (array_diff(memory::TOOLS, explode(' ', $for)) as $other) {
                $mform->hideIf($name, 'pagetool', 'eq', $other);
            }
            $names[] = $name;
        }
        return $names;
    }

    /**
     * Whole numbers written with spaces; a dash stands for a page that is not in memory when $dash is true.
     *
     * @param mixed $text
     * @param bool $dash
     * @return array numbers; a word that is not a number stays a text, so that the scenario is refused
     */
    private static function numbers($text, bool $dash = false): array {
        $list = [];
        foreach (array_filter(preg_split('/[\s,;]+/', (string) $text), fn($w) => $w !== '') as $w) {
            if ($dash && $w === '-') {
                $list[] = -1;
            } else {
                $list[] = preg_match('/^\d{1,6}\z/', $w) ? (int) $w : $w;
            }
        }
        return $list;
    }

    #[\Override]
    public static function config_from_form(array $data): array {
        $tool = $data['pagetool'] ?? 'paging';
        $num = fn($name) => self::whole($data[$name] ?? '') ?? ($data[$name] ?? '');
        if ($tool === 'translate') {
            $scene = ['tool' => $tool, 'pageSize' => $num('pagesize'), 'table' => self::numbers($data['pagetable'] ?? '', true),
                'address' => $num('pageaddress')];
        } else if ($tool === 'cache') {
            $scene = ['tool' => $tool, 'algo' => ($data['pagealgo'] ?? 'lru') === 'fifo' ? 'fifo' : 'lru',
                'lines' => $num('pagelines'), 'ways' => $num('pageways'), 'block' => $num('pageblock'),
                'addresses' => self::numbers($data['pagelist'] ?? '')];
        } else {
            $scene = ['tool' => 'paging', 'algo' => $data['pagealgo'] ?? 'fifo', 'frames' => $num('pageframes'),
                'refs' => self::numbers($data['pagelist'] ?? '')];
        }
        return ['schema' => 'archlab-v1', 'module' => 'memory', 'scene' => $scene];
    }

    #[\Override]
    public static function form_from_config(array $config): array {
        $scene = $config['scene'] ?? [];
        $text = fn($list) => implode(' ', array_map(fn($n) => $n < 0 ? '-' : $n, (array) $list));
        return ['pagetool' => $scene['tool'] ?? 'paging', 'pagealgo' => $scene['algo'] ?? 'fifo',
            'pageframes' => (string) ($scene['frames'] ?? '3'), 'pagelist' => $text($scene['refs'] ?? $scene['addresses'] ?? []),
            'pagesize' => (string) ($scene['pageSize'] ?? '1024'), 'pagetable' => $text($scene['table'] ?? []),
            'pageaddress' => (string) ($scene['address'] ?? '0'), 'pagelines' => (string) ($scene['lines'] ?? '4'),
            'pageways' => (string) ($scene['ways'] ?? '1'), 'pageblock' => (string) ($scene['block'] ?? '1')];
    }

    #[\Override]
    public static function form_errors(array $data): array {
        if (memory::normalize(self::config_from_form($data)['scene'])) {
            return [];
        }
        $field = ['paging' => 'pagelist', 'translate' => 'pagetable', 'cache' => 'pagelist'][$data['pagetool'] ?? 'paging'];
        return [$field => get_string('error_scene_memory', 'qtype_archlab')];
    }
}
