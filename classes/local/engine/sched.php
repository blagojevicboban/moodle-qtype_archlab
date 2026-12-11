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
 * Process scheduling: twin of filter_archlab/engine/sched.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * FCFS, SJF, SRTF, round robin and priority, with waiting and turnaround times in whole time units.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class sched {
    /** The algorithms. */
    public const ALGOS = ['fcfs', 'sjf', 'srtf', 'rr', 'priority'];

    /** What a question can ask. */
    public const ASKS = ['order', 'wait', 'turn'];

    /**
     * The scenario in a safe form, or null when it is not acceptable.
     *
     * @param mixed $scene
     * @return array|null
     */
    public static function normalize($scene): ?array {
        if (
            !is_array($scene) || !in_array($scene['algo'] ?? null, self::ALGOS, true)
                || !is_array($scene['procs'] ?? null) || !array_is_list($scene['procs'])
                || count($scene['procs']) < 1 || count($scene['procs']) > 8
        ) {
            return null;
        }
        $quantum = array_key_exists('quantum', $scene) ? $scene['quantum'] : 2;
        if (!is_int($quantum) || $quantum < 1 || $quantum > 10) {
            return null;
        }
        $ids = [];
        $procs = [];
        foreach ($scene['procs'] as $p) {
            $priority = is_array($p) && array_key_exists('priority', $p) ? $p['priority'] : 1;
            $good = is_array($p) && is_string($p['id'] ?? null) && preg_match('/^[a-z0-9_]{1,16}\z/', $p['id'])
                && !isset($ids[$p['id']])
                && is_int($p['arrival'] ?? null) && $p['arrival'] >= 0 && $p['arrival'] <= 100
                && is_int($p['burst'] ?? null) && $p['burst'] >= 1 && $p['burst'] <= 30
                && is_int($priority) && $priority >= 0 && $priority <= 9;
            if (!$good) {
                return null;
            }
            $ids[$p['id']] = true;
            $procs[] = ['id' => $p['id'], 'arrival' => $p['arrival'], 'burst' => $p['burst'], 'priority' => $priority];
        }
        return ['algo' => $scene['algo'], 'quantum' => $quantum, 'procs' => $procs];
    }

    /**
     * The sort key of a process: smaller is better.
     *
     * @param string $algo
     * @param array $p
     * @param int $index
     * @param int $remaining
     * @return int[]
     */
    private static function key_of(string $algo, array $p, int $index, int $remaining): array {
        return match ($algo) {
            'sjf' => [$p['burst'], $p['arrival'], $index],
            'srtf' => [$remaining, $p['arrival'], $index],
            'priority' => [$p['priority'], $p['arrival'], $index],
            default => [$p['arrival'], $index],
        };
    }

    /**
     * Whether a key is smaller than another.
     *
     * @param int[] $a
     * @param int[] $b
     * @return bool
     */
    private static function less(array $a, array $b): bool {
        for ($i = 0; $i < max(count($a), count($b)); $i++) {
            if (($a[$i] ?? 0) !== ($b[$i] ?? 0)) {
                return ($a[$i] ?? 0) < ($b[$i] ?? 0);
            }
        }
        return false;
    }

    /**
     * Run a scenario one time unit at a time.
     *
     * @param array $scene a scenario that normalize() accepted
     * @return array slices, stats, totalWait, totalTurn and order
     */
    public static function simulate(array $scene): array {
        $algo = $scene['algo'];
        $quantum = $scene['quantum'];
        $procs = $scene['procs'];
        $n = count($procs);
        $remaining = array_column($procs, 'burst');
        $finish = array_fill(0, $n, 0);
        $queue = [];
        $unit = [];
        $current = -1;
        $used = 0;
        $done = 0;
        for ($t = 0; $done < $n && $t < 100000; $t++) {
            if ($algo === 'rr') {
                foreach ($procs as $i => $p) {
                    if ($p['arrival'] === $t) {
                        $queue[] = $i;
                    }
                }
            }
            if ($current >= 0 && $remaining[$current] === 0) {
                $finish[$current] = $t;
                $done++;
                $current = -1;
            } else if ($current >= 0 && $algo === 'rr' && $used === $quantum) {
                $queue[] = $current;
                $current = -1;
            }
            if ($done === $n) {
                break;
            }
            if ($algo === 'rr') {
                if ($current < 0 && $queue) {
                    $current = array_shift($queue);
                    $used = 0;
                }
            } else if ($current < 0 || $algo === 'srtf') {
                $best = -1;
                foreach ($procs as $i => $p) {
                    if ($p['arrival'] > $t || $remaining[$i] === 0) {
                        continue;
                    }
                    if (
                        $best < 0 || self::less(
                            self::key_of($algo, $p, $i, $remaining[$i]),
                            self::key_of($algo, $procs[$best], $best, $remaining[$best])
                        )
                    ) {
                        $best = $i;
                    }
                }
                if ($algo === 'srtf' && $current >= 0 && $best >= 0 && $remaining[$current] <= $remaining[$best]) {
                    $best = $current;
                }
                $current = $best;
            }
            $unit[] = $current;
            if ($current >= 0) {
                $remaining[$current]--;
                $used++;
            }
        }
        $slices = [];
        foreach ($unit as $t => $index) {
            $id = $index < 0 ? '' : $procs[$index]['id'];
            $last = count($slices) - 1;
            if ($last >= 0 && $slices[$last]['id'] === $id) {
                $slices[$last]['end'] = $t + 1;
            } else {
                $slices[] = ['id' => $id, 'start' => $t, 'end' => $t + 1];
            }
        }
        $stats = [];
        foreach ($procs as $i => $p) {
            $stats[] = ['id' => $p['id'], 'arrival' => $p['arrival'], 'burst' => $p['burst'], 'finish' => $finish[$i],
                'turn' => $finish[$i] - $p['arrival'], 'wait' => $finish[$i] - $p['arrival'] - $p['burst']];
        }
        $order = [];
        foreach ($slices as $slice) {
            if ($slice['id'] !== '') {
                $order[] = $slice['id'];
            }
        }
        return ['slices' => $slices, 'stats' => $stats, 'totalWait' => array_sum(array_column($stats, 'wait')),
            'totalTurn' => array_sum(array_column($stats, 'turn')), 'order' => $order];
    }

    /**
     * The right answers of a schedule question.
     *
     * @param array $config scene and spec
     * @return array|null answer text by ask
     */
    public static function expected(array $config): ?array {
        $scene = self::normalize($config['scene'] ?? null);
        if (!$scene) {
            return null;
        }
        $run = self::simulate($scene);
        $all = ['order' => implode(',', $run['order']), 'wait' => (string) $run['totalWait'], 'turn' => (string) $run['totalTurn']];
        $asks = $config['spec']['asks'] ?? null;
        $want = [];
        foreach (self::ASKS as $ask) {
            if (!is_array($asks) || !empty($asks[$ask])) {
                $want[$ask] = $all[$ask];
            }
        }
        return $want;
    }

    /**
     * Whether a typed answer is the right one.
     *
     * @param string $ask
     * @param string $right
     * @param mixed $typed
     * @return bool
     */
    private static function same(string $ask, string $right, $typed): bool {
        $text = is_string($typed) ? \core_text::strtolower(trim($typed)) : '';
        if ($ask === 'order') {
            return implode(',', array_filter(preg_split('/[\s,;]+/', $text), fn($part) => $part !== '')) === $right;
        }
        return preg_match('/^\d{1,6}\z/', $text) === 1 && (string) (int) $text === $right;
    }

    /**
     * Grade a response: one point for every ask.
     *
     * @param array $config
     * @param array $response order, wait, turn
     * @return array right and total
     */
    public static function check(array $config, array $response): array {
        $want = self::expected($config);
        if (!$want) {
            return ['right' => 0, 'total' => 1];
        }
        $right = 0;
        foreach ($want as $ask => $text) {
            $right += self::same($ask, $text, $response[$ask] ?? null) ? 1 : 0;
        }
        return ['right' => $right, 'total' => count($want)];
    }
}
