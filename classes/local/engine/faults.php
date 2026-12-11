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
 * Faults of a computer and the ways of finding them: twin of filter_archlab/engine/faults.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * What the measurements show for each fault, what swapping a part does, and how an answer is marked.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class faults {
    /** Longest answer in characters. */
    public const MAX_TEXT = 1000;

    /**
     * What a measurement shows for a fault.
     *
     * @param string $fault
     * @param string $tool beep, rails, smart or temps
     * @return array
     */
    public static function measure(string $fault, string $tool): array {
        $data = diag::get();
        $own = $data['faults'][$fault];
        if ($tool === 'beep') {
            return [
                'beep' => array_key_exists('beep', $own) ? $own['beep'] : $data['healthy']['beep'],
                'post' => array_key_exists('post', $own) ? $own['post'] : $data['healthy']['post'],
            ];
        }
        return array_key_exists($tool, $own) ? $own[$tool] : $data['healthy'][$tool];
    }

    /**
     * Whether a text is an action: a measurement or the swap of a part.
     *
     * @param mixed $action
     * @return bool
     */
    public static function valid_action($action): bool {
        $data = diag::get();
        return is_string($action) && (in_array($action, $data['tools'], true)
            || (str_starts_with($action, 'swap:') && in_array(substr($action, 5), $data['parts'], true)));
    }

    /**
     * What an action costs, in steps.
     *
     * @param string $action
     * @return int
     */
    public static function cost(string $action): int {
        return str_starts_with($action, 'swap:') ? diag::get()['swapCost'] : 1;
    }

    /**
     * What an action shows for a fault.
     *
     * @param string $fault
     * @param string $action
     * @return array a measurement, or fixed for a swap
     */
    public static function act(string $fault, string $action): array {
        if (str_starts_with($action, 'swap:')) {
            return ['fixed' => diag::get()['faults'][$fault]['part'] === substr($action, 5)];
        }
        return self::measure($fault, $action);
    }

    /**
     * The answer as text.
     *
     * @param string[] $actions
     * @param string $diagnosis a part or an empty text
     * @return string
     */
    public static function serialize(array $actions, string $diagnosis): string {
        return json_encode(['a' => array_values($actions), 'd' => $diagnosis], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * The answer of a text.
     *
     * @param mixed $text
     * @return array|null actions and diagnosis; null when the text is not acceptable
     */
    public static function parse($text): ?array {
        if (!is_string($text) || strlen($text) > self::MAX_TEXT) {
            return null;
        }
        $data = json_decode($text, true, 8);
        $diag = diag::get();
        $shape = is_array($data) && !array_is_list($data) && count($data) === 2 && isset($data['a'], $data['d']);
        $actions = $shape && is_array($data['a']) && array_is_list($data['a']) && count($data['a']) <= $diag['maxActions'];
        $part = $shape && ($data['d'] === '' || in_array($data['d'], $diag['parts'], true));
        if (!$actions || !$part) {
            return null;
        }
        foreach ($data['a'] as $action) {
            if (!self::valid_action($action)) {
                return null;
            }
        }
        return ['actions' => $data['a'], 'diagnosis' => $data['d']];
    }

    /**
     * The steps of a list of actions.
     *
     * @param string[] $actions
     * @return int
     */
    public static function steps(array $actions): int {
        return array_sum(array_map([self::class, 'cost'], $actions));
    }

    /**
     * Mark an answer: one for the right part, and one more when it took no more steps than allowed.
     *
     * @param array $config the scenario: scene.fault and spec.maxSteps
     * @param array|null $answer
     * @return array right, total and steps
     */
    public static function check(array $config, ?array $answer): array {
        $spec = is_array($config['spec'] ?? null) ? $config['spec'] : [];
        $limit = array_key_exists('maxSteps', $spec) ? $spec['maxSteps'] : null;
        $total = $limit === null ? 1 : 2;
        if ($answer === null) {
            return ['right' => 0, 'total' => $total, 'steps' => 0];
        }
        $used = self::steps($answer['actions']);
        $found = $answer['diagnosis'] === (diag::get()['faults'][$config['scene']['fault']]['part'] ?? null);
        return ['right' => $found ? 1 + ($limit !== null && $used <= $limit ? 1 : 0) : 0, 'total' => $total, 'steps' => $used];
    }
}
