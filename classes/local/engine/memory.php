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
 * Memory: twin of filter_archlab/engine/memory.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * Page replacement, address translation by a page table, and a cache, in whole numbers.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class memory {
    /** The tools. */
    public const TOOLS = ['paging', 'translate', 'cache'];

    /** The page replacement rules. */
    public const PAGING_ALGOS = ['fifo', 'lru', 'opt'];

    /** The cache replacement rules. */
    public const CACHE_ALGOS = ['fifo', 'lru'];

    /**
     * Whether a value is a whole number in a range.
     *
     * @param mixed $n
     * @param int $min
     * @param int $max
     * @return bool
     */
    private static function range($n, int $min, int $max): bool {
        return is_int($n) && $n >= $min && $n <= $max;
    }

    /**
     * Whether a value is a power of two.
     *
     * @param mixed $n
     * @return bool
     */
    private static function is_power($n): bool {
        return is_int($n) && $n >= 1 && ($n & ($n - 1)) === 0;
    }

    /**
     * Whether a value is a list of whole numbers in a range.
     *
     * @param mixed $list
     * @param int $min
     * @param int $max
     * @param int $most
     * @return bool
     */
    private static function numbers($list, int $min, int $max, int $most): bool {
        if (!is_array($list) || !array_is_list($list) || count($list) < 1 || count($list) > $most) {
            return false;
        }
        foreach ($list as $n) {
            if (!self::range($n, $min, $max)) {
                return false;
            }
        }
        return true;
    }

    /**
     * The scenario in a safe form, or null when it is not acceptable.
     *
     * @param mixed $scene
     * @return array|null
     */
    public static function normalize($scene): ?array {
        $tool = is_array($scene) ? ($scene['tool'] ?? null) : null;
        if ($tool === 'paging') {
            $good = in_array($scene['algo'] ?? null, self::PAGING_ALGOS, true) && self::range($scene['frames'] ?? null, 1, 8)
                && self::numbers($scene['refs'] ?? null, 0, 99, 40);
            return $good ? ['tool' => $tool, 'algo' => $scene['algo'], 'frames' => $scene['frames'],
                'refs' => $scene['refs']] : null;
        }
        if ($tool === 'translate') {
            $size = $scene['pageSize'] ?? null;
            $good = self::is_power($size) && self::range($size, 16, 4096) && self::numbers($scene['table'] ?? null, -1, 255, 16)
                && self::range($scene['address'] ?? null, 0, 65535);
            return $good ? ['tool' => $tool, 'pageSize' => $size, 'table' => $scene['table'],
                'address' => $scene['address']] : null;
        }
        if ($tool === 'cache') {
            $ways = array_key_exists('ways', $scene) ? $scene['ways'] : 1;
            $algo = array_key_exists('algo', $scene) ? $scene['algo'] : 'lru';
            $good = in_array($algo, self::CACHE_ALGOS, true) && self::is_power($scene['lines'] ?? null)
                && self::range($scene['lines'], 1, 64) && self::is_power($ways) && $ways <= $scene['lines']
                && self::is_power($scene['block'] ?? null) && self::range($scene['block'], 1, 64)
                && self::numbers($scene['addresses'] ?? null, 0, 4095, 40);
            return $good ? ['tool' => $tool, 'algo' => $algo, 'lines' => $scene['lines'], 'ways' => $ways,
                'block' => $scene['block'], 'addresses' => $scene['addresses']] : null;
        }
        return null;
    }

    /**
     * Page replacement. A fault fills the first empty frame, otherwise the frame of the victim: FIFO takes the page loaded
     * longest ago, LRU the page used longest ago, OPT the page whose next use is farthest (never: farthest of all).
     * A tie goes to the lower frame index.
     *
     * @param array $scene a paging scenario
     * @return array rows, faults and frames
     */
    public static function paging(array $scene): array {
        $count = $scene['frames'];
        $frames = array_fill(0, $count, null);
        $loaded = array_fill(0, $count, 0);
        $used = array_fill(0, $count, 0);
        $rows = [];
        $faults = 0;
        foreach ($scene['refs'] as $t => $page) {
            $slot = array_search($page, $frames, true);
            $hit = $slot !== false;
            $evicted = null;
            if (!$hit) {
                $faults++;
                $slot = array_search(null, $frames, true);
                if ($slot === false) {
                    $scores = [];
                    for ($i = 0; $i < $count; $i++) {
                        if ($scene['algo'] === 'fifo') {
                            $scores[$i] = $loaded[$i];
                        } else if ($scene['algo'] === 'lru') {
                            $scores[$i] = $used[$i];
                        } else {
                            $next = array_search($frames[$i], array_slice($scene['refs'], $t + 1), true);
                            // Never used again: farthest of all.
                            $scores[$i] = $next === false ? -PHP_INT_MAX : -($next + $t + 1);
                        }
                    }
                    $slot = 0;
                    for ($i = 1; $i < $count; $i++) {
                        if ($scores[$i] < $scores[$slot]) {
                            $slot = $i;
                        }
                    }
                    $evicted = $frames[$slot];
                }
                $frames[$slot] = $page;
                $loaded[$slot] = $t + 1;
            }
            $used[$slot] = $t + 1;
            $rows[] = ['page' => $page, 'hit' => $hit, 'evicted' => $evicted, 'frames' => $frames];
        }
        return ['rows' => $rows, 'faults' => $faults, 'frames' => $frames];
    }

    /**
     * Address translation.
     *
     * @param array $scene a translate scenario
     * @return array page, offset, frame and physical (null on a page fault)
     */
    public static function translate(array $scene): array {
        $page = intdiv($scene['address'], $scene['pageSize']);
        $offset = $scene['address'] % $scene['pageSize'];
        $frame = $page < count($scene['table']) ? $scene['table'][$page] : -1;
        return ['page' => $page, 'offset' => $offset, 'frame' => $frame,
            'physical' => $frame < 0 ? null : $frame * $scene['pageSize'] + $offset];
    }

    /**
     * A cache of lines grouped in sets.
     *
     * @param array $scene a cache scenario
     * @return array rows, hits and sets
     */
    public static function cache(array $scene): array {
        $sets = intdiv($scene['lines'], $scene['ways']);
        $lines = [];
        for ($s = 0; $s < $sets; $s++) {
            $lines[$s] = array_fill(0, $scene['ways'], ['block' => null, 'loaded' => 0, 'used' => 0]);
        }
        $rows = [];
        $hits = 0;
        foreach ($scene['addresses'] as $t => $address) {
            $block = intdiv($address, $scene['block']);
            $set = $block % $sets;
            $tag = intdiv($block, $sets);
            $way = false;
            foreach ($lines[$set] as $i => $line) {
                if ($line['block'] === $block) {
                    $way = $i;
                    break;
                }
            }
            $hit = $way !== false;
            if ($hit) {
                $hits++;
            } else {
                $way = array_search(null, array_column($lines[$set], 'block'), true);
                if ($way === false) {
                    $key = $scene['algo'] === 'fifo' ? 'loaded' : 'used';
                    $way = 0;
                    foreach ($lines[$set] as $i => $line) {
                        if ($line[$key] < $lines[$set][$way][$key]) {
                            $way = $i;
                        }
                    }
                }
                $lines[$set][$way]['block'] = $block;
                $lines[$set][$way]['loaded'] = $t + 1;
            }
            $lines[$set][$way]['used'] = $t + 1;
            $rows[] = ['address' => $address, 'block' => $block, 'set' => $set, 'tag' => $tag, 'hit' => $hit];
        }
        return ['rows' => $rows, 'hits' => $hits, 'sets' => $sets];
    }

    /**
     * The right answers of a question about the memory.
     *
     * @param array $config scene
     * @return array|null answer text by ask
     */
    public static function expected(array $config): ?array {
        $scene = self::normalize($config['scene'] ?? null);
        if (!$scene) {
            return null;
        }
        if ($scene['tool'] === 'paging') {
            $run = self::paging($scene);
            return ['faults' => (string) $run['faults'],
                'frames' => implode(',', array_map(fn($f) => $f === null ? '-' : (string) $f, $run['frames']))];
        }
        if ($scene['tool'] === 'translate') {
            $run = self::translate($scene);
            return ['physical' => $run['physical'] === null ? 'fault' : (string) $run['physical']];
        }
        return ['hits' => (string) self::cache($scene)['hits']];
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
        if ($ask === 'frames') {
            return implode(',', array_filter(preg_split('/[\s,;]+/', $text), fn($part) => $part !== '')) === $right;
        }
        if ($right === 'fault') {
            return $text === 'fault';
        }
        if (!preg_match('/^(?:0x([0-9a-f]{1,8})|0b([01]{1,32})|(\d{1,9}))\z/', $text, $m)) {
            return false;
        }
        if (($m[1] ?? '') !== '') {
            $value = hexdec($m[1]);
        } else if (($m[2] ?? '') !== '') {
            $value = bindec($m[2]);
        } else {
            $value = (int) $m[3];
        }
        return (string) $value === $right;
    }

    /**
     * Grade a response: one point for every ask of the tool.
     *
     * @param array $config
     * @param array $response faults, frames, physical or hits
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
