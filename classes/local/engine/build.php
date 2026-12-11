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
 * Assembly of a computer.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * Twin of filter_archlab/engine/build, tested with the same vectors. A build is a list of entries with the keys part, slot
 * and turn; a scenario is an array with the keys scene, spec and constraints.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class build {
    /** Most entries of a build. */
    public const MAX_STEPS = 64;

    /** What every computer needs, in the order it is counted. */
    public const REQUIRED = ['standoffs', 'board', 'cpu', 'paste', 'cooler', 'ram', 'storage', 'psu', 'atx24', 'cpu8',
        'front'];

    /** Percent of the draw a power supply must reach. */
    private const RESERVE = 130;

    /**
     * The text form of a build.
     *
     * @param array $build
     * @return string
     */
    public static function serialize(array $build): string {
        return implode(',', array_map(
            fn($e) => $e['part'] . '@' . $e['slot'] . (empty($e['turn']) ? '' : '@' . $e['turn']),
            $build
        ));
    }

    /**
     * Read the text form; entries that are not of the form are left out.
     *
     * @param string $text
     * @return array
     */
    public static function parse(string $text): array {
        $build = [];
        foreach (array_slice(explode(',', $text), 0, self::MAX_STEPS) as $item) {
            if (preg_match('/^([a-z0-9_]{1,64})@([a-z0-9_]{1,32})(?:@([1-3]))?\z/', trim($item), $m)) {
                $build[] = ['part' => $m[1], 'slot' => $m[2], 'turn' => (int) ($m[3] ?? 0)];
            }
        }
        return $build;
    }

    /**
     * Why an entry cannot be added to a build, or null.
     *
     * @param array $config
     * @param array $build the entries so far
     * @param array $entry
     * @return string|null reason code
     */
    public static function refusal(array $config, array $build, array $entry): ?string {
        $catalog = catalog::get();
        $scene = $config['scene'];
        $constraints = $config['constraints'] ?? [];
        $box = $catalog['cases'][$scene['case']] ?? $catalog['cases']['atx_mid'];
        $slot = $entry['slot'];
        $item = $catalog['parts'][$entry['part']] ?? null;
        if (count($build) >= self::MAX_STEPS) {
            return 'toomany';
        }
        if ($item) {
            $used = count(array_filter($build, fn($e) => $e['part'] === $entry['part']));
            if ($used >= count(array_keys($scene['stock'], $entry['part'], true))) {
                return 'stock';
            }
            if (!in_array($slot, $catalog['slots'][$item['type']], true)) {
                return 'place';
            }
        } else if (!isset($catalog['supplies'][$entry['part']])) {
            return 'stock';
        } else if (!in_array($slot, $catalog['supplies'][$entry['part']], true)) {
            return 'place';
        }
        if (in_array($slot, array_column($build, 'slot'), true)) {
            return 'taken';
        }
        $board = self::in_slot($build, 'board');
        $type = $item['type'] ?? null;
        $onboard = in_array($type, ['cpu', 'ram', 'm2', 'gpu', 'card'], true)
            || in_array($slot, ['paste', 'atx24', 'cpu8', 'front'], true) || str_starts_with($slot, 'data_');
        if ($onboard && !$board) {
            return 'noboard';
        }
        if (($slot === 'paste' || $type === 'cooler') && !self::in_slot($build, 'cpu')) {
            return 'nocpu';
        }
        if ($slot === 'paste' && self::in_slot($build, 'cooler')) {
            return 'covered';
        }
        if ($type === 'board' && !in_array($item['form'], $box['forms'], true)) {
            return 'form';
        }
        if ($type === 'cpu' && $item['socket'] !== $board['socket']) {
            return 'socket';
        }
        if ($type === 'cooler') {
            if (!in_array($board['socket'], $item['sockets'], true)) {
                return 'coolersocket';
            }
            if ($item['height'] > $box['coolerMm']) {
                return 'coolerheight';
            }
        }
        if ($type === 'ram') {
            if ($item['ram'] !== $board['ram']) {
                return 'ramtype';
            }
            if ($board['ramSlots'] === 2 && ($slot === 'a1' || $slot === 'b1')) {
                return 'noslot';
            }
        }
        $lacks = ['m2b' => ['m2', 2], 'pcie1a' => ['pcie1', 1], 'pcie1b' => ['pcie1', 2]][$slot] ?? null;
        if ($lacks && $board[$lacks[0]] < $lacks[1]) {
            return 'noslot';
        }
        if ($type === 'gpu' && $item['length'] > $box['gpuMm']) {
            return 'gpulength';
        }
        if ($type !== null && isset($catalog['turns'][$type]) && !empty($entry['turn'])) {
            return 'notch';
        }
        if (str_starts_with($slot, 'gpupower')) {
            $gpu = self::in_slot($build, 'pcie16');
            $psu = self::in_slot($build, 'psu');
            if (!$gpu || (int) substr($slot, -1) > $gpu['power']) {
                return 'noconnector';
            }
            $plugs = count(array_filter($build, fn($e) => str_starts_with($e['slot'], 'gpupower')));
            if (!$psu || $plugs >= $psu['pcie']) {
                return 'nopsuplug';
            }
        }
        if (($slot === 'atx24' || $slot === 'cpu8') && !self::in_slot($build, 'psu')) {
            return 'nopsu';
        }
        if (preg_match('/^(data|power)_(bay\d+)\z/', $slot, $drive)) {
            if (!self::in_slot($build, $drive[2])) {
                return 'nodrive';
            }
            if ($drive[1] === 'power' && !self::in_slot($build, 'psu')) {
                return 'nopsu';
            }
        }
        $guided = ($constraints['mode'] ?? null) !== 'free';
        if ($guided && $slot === 'board' && !self::in_slot($build, 'standoffs')) {
            return 'nostandoffs';
        }
        if ($guided && !empty($constraints['stepOrder'])) {
            foreach ($build as $e) {
                if (self::stage($e['slot']) > self::stage($slot)) {
                    return 'order';
                }
            }
        }
        return null;
    }

    /**
     * The entries of a build that can be made, in order; the others are dropped.
     *
     * @param array $config
     * @param array $entries
     * @return array
     */
    public static function replay(array $config, array $entries): array {
        $build = [];
        foreach ($entries as $entry) {
            if (self::refusal($config, $build, $entry) === null) {
                $build[] = $entry;
            }
        }
        return $build;
    }

    /**
     * Everything that is judged in a finished or unfinished build.
     *
     * @param array $config
     * @param array $entries
     * @return array with the keys missing, problems, price, draw, right, total
     */
    public static function check(array $config, array $entries): array {
        $catalog = catalog::get();
        $scene = $config['scene'];
        $spec = $config['spec'] ?? [];
        $constraints = $config['constraints'] ?? [];
        $build = self::replay($config, $entries);
        $box = $catalog['cases'][$scene['case']] ?? $catalog['cases']['atx_mid'];
        $slots = array_column($build, 'slot');
        $items = [];
        $of = [];
        foreach ($build as $entry) {
            $item = $catalog['parts'][$entry['part']] ?? null;
            if ($item) {
                $items[] = $item;
                $of[$item['type']][] = $item;
            }
        }
        $drives = array_values(array_intersect(['bay25', 'bay35', 'bay525'], $slots));
        $present = [
            'ram' => !empty($of['ram']),
            'storage' => !empty($of['m2']) || !empty($of['ssd25']) || !empty($of['hdd35']),
        ];
        $missing = array_values(array_filter(
            self::REQUIRED,
            fn($name) => !($present[$name] ?? in_array($name, $slots, true))
        ));
        $price = $box['price'] + array_sum(array_column($items, 'price'));
        $draw = array_sum(array_column($items, 'draw'));
        $cpu = $of['cpu'][0] ?? null;
        $cooler = $of['cooler'][0] ?? null;
        $psu = $of['psu'][0] ?? null;
        $gpu = $of['gpu'][0] ?? null;

        // What makes the computer fail to work or work badly.
        $problems = [];
        if ($cpu && $cooler && $cooler['rating'] < $cpu['draw']) {
            $problems[] = 'cooling';
        }
        if ($psu && $psu['watts'] * 100 < $draw * self::RESERVE) {
            $problems[] = 'power';
        }
        if ($cpu && !$cpu['graphics'] && !$gpu) {
            $problems[] = 'novideo';
        }
        for ($n = 1; $gpu && $n <= $gpu['power']; $n++) {
            if (!in_array('gpupower' . $n, $slots, true)) {
                $problems[] = 'gpupower';
                break;
            }
        }
        foreach ($drives as $drive) {
            if (!in_array('data_' . $drive, $slots, true) || !in_array('power_' . $drive, $slots, true)) {
                $problems[] = 'drivecables';
                break;
            }
        }
        $ram = implode(',', array_values(array_intersect(['a1', 'a2', 'b1', 'b2'], $slots)));
        $sticks = count($of['ram'] ?? []);
        if (($sticks === 1 && $ram !== 'a2') || ($sticks === 2 && $ram !== 'a2,b2')) {
            $problems[] = 'channels';
        }

        // What the customer asked for.
        $unmet = [];
        $need = isset($spec['purpose']) ? $catalog['purposes'][$spec['purpose']] ?? null : null;
        if ($need) {
            if (array_sum(array_column($of['ram'] ?? [], 'gb')) < $need['ramGb']) {
                $unmet[] = 'ramsize';
            }
            if ($need['gpu'] && !$gpu) {
                $unmet[] = 'needgpu';
            }
            if (!empty($need['ssd']) && empty($of['m2']) && empty($of['ssd25'])) {
                $unmet[] = 'needssd';
            }
            if (!empty($need['hdd']) && empty($of['hdd35'])) {
                $unmet[] = 'needhdd';
            }
        }
        $has = [];
        $ports = [];
        // The video outputs of the board work only with a processor that has graphics.
        $video = ['hdmi', 'dp', 'vga'];
        foreach ($items as $item) {
            $has = array_merge($has, $item['has'] ?? []);
            $own = $item['ports'] ?? [];
            if ($item['type'] === 'board' && !($cpu && $cpu['graphics'])) {
                $own = array_diff($own, $video);
            }
            $ports = array_merge($ports, $own);
        }
        if (array_diff($spec['mustHave'] ?? [], $has)) {
            $unmet[] = 'musthave';
        }
        if (array_diff($spec['ports'] ?? [], $ports)) {
            $unmet[] = 'ports';
        }

        // With checked order a step back counts against the build also in free assembly.
        $back = false;
        $highest = 0;
        foreach ($build as $entry) {
            $back = $back || self::stage($entry['slot']) < $highest;
            $highest = max($highest, self::stage($entry['slot']));
        }

        $budget = !isset($spec['budgetMinor']) || $price <= $spec['budgetMinor'];
        $ordered = empty($constraints['stepOrder']) || !$back;
        $verdicts = [!$problems, !$unmet, $budget, $ordered];
        return [
            'missing' => $missing,
            'problems' => array_merge($problems, $unmet, $budget ? [] : ['budget'], $ordered ? [] : ['order']),
            'price' => $price,
            'draw' => $draw,
            'right' => count(self::REQUIRED) - count($missing) + ($missing ? 0 : count(array_filter($verdicts))),
            'total' => count(self::REQUIRED) + count($verdicts),
        ];
    }

    /**
     * The first stage of guided assembly a place belongs to.
     *
     * @param string $slot
     * @return int
     */
    private static function stage(string $slot): int {
        foreach (catalog::get()['stages'] as $index => $stage) {
            if (in_array($slot, $stage, true)) {
                return $index;
            }
        }
        return -1;
    }

    /**
     * The part in a place, the entry itself when it is a supply, or null.
     *
     * @param array $build
     * @param string $slot
     * @return array|null
     */
    private static function in_slot(array $build, string $slot): ?array {
        foreach ($build as $entry) {
            if ($entry['slot'] === $slot) {
                return catalog::get()['parts'][$entry['part']] ?? $entry;
            }
        }
        return null;
    }
}
