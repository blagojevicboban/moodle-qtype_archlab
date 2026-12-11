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
 * A right build for a scenario.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * Tries the combinations of the parts in stock until the check of the build is satisfied.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class solver {
    /**
     * A build with full marks, or null when the parts do not allow one.
     *
     * @param array $config
     * @return array|null
     */
    public static function solve(array $config): ?array {
        $catalog = catalog::get();
        $stock = [];
        foreach ($config['scene']['stock'] as $id) {
            if (isset($catalog['parts'][$id])) {
                $stock[$catalog['parts'][$id]['type']][$id] = true;
            }
        }
        $ids = fn(string $type) => array_keys($stock[$type] ?? []);
        $optional = fn(string $type) => array_merge([null], $ids($type));
        $spec = $config['spec'] ?? [];
        $need = isset($spec['purpose']) ? $catalog['purposes'][$spec['purpose']] ?? [] : [];
        $musthave = $spec['mustHave'] ?? [];

        // One drive, with a hard disk beside it when the purpose asks for one.
        $drives = [];
        foreach (['m2', 'ssd25', 'hdd35'] as $type) {
            foreach ($ids($type) as $id) {
                $drives[] = [$type => $id];
                foreach (!empty($need['hdd']) && $type !== 'hdd35' ? $ids('hdd35') : [] as $disk) {
                    $drives[] = [$type => $id, 'hdd35' => $disk];
                }
            }
        }
        $memory = [];
        foreach ($ids('ram') as $id) {
            $memory[] = [['part' => $id, 'slot' => 'a2']];
            $memory[] = [['part' => $id, 'slot' => 'a2'], ['part' => $id, 'slot' => 'b2']];
        }
        $optical = in_array('optical', $musthave, true) ? $ids('optical') : [null];
        $cards = in_array('wifi', $musthave, true) ? $optional('card') : [null];

        foreach ($ids('board') as $board) {
            foreach ($ids('cpu') as $cpu) {
                foreach ($ids('cooler') as $cooler) {
                    $head = [['part' => 'standoffs', 'slot' => 'standoffs'], ['part' => $board, 'slot' => 'board'],
                        ['part' => $cpu, 'slot' => 'cpu'], ['part' => 'paste', 'slot' => 'paste'],
                        ['part' => $cooler, 'slot' => 'cooler']];
                    // Skip the whole branch when these do not go together.
                    if (count(build::replay($config, $head)) < count($head)) {
                        continue;
                    }
                    foreach ($memory as $ram) {
                        foreach ($drives as $drive) {
                            foreach ($optional('gpu') as $gpu) {
                                foreach ($ids('psu') as $psu) {
                                    foreach ($cards as $card) {
                                        foreach ($optical as $disc) {
                                            $bays = $drive + ['optical' => $disc];
                                            $entries = self::order($head, $ram, $bays, $gpu, $card, $psu);
                                            $result = build::check($config, $entries);
                                            if ($result['right'] === $result['total']) {
                                                return build::replay($config, $entries);
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        return null;
    }

    /**
     * The chosen parts and their cables in the order of guided assembly.
     *
     * @param array $head standoffs to cooler
     * @param array $ram entries of the memory
     * @param array $drive part id by type of drive
     * @param string|null $gpu
     * @param string|null $card
     * @param string $psu
     * @return array
     */
    private static function order(array $head, array $ram, array $drive, ?string $gpu, ?string $card, string $psu): array {
        $catalog = catalog::get();
        $entries = array_merge($head, $ram);
        $add = function (string $part, string $slot) use (&$entries): void {
            $entries[] = ['part' => $part, 'slot' => $slot];
        };
        if (!empty($drive['m2'])) {
            $add($drive['m2'], 'm2a');
        }
        if ($gpu !== null) {
            $add($gpu, 'pcie16');
        }
        if ($card !== null) {
            $add($card, 'pcie1a');
        }
        $add($psu, 'psu');
        $add('cable_atx24', 'atx24');
        $add('cable_cpu8', 'cpu8');
        for ($n = 1; $gpu !== null && $n <= $catalog['parts'][$gpu]['power']; $n++) {
            $add('cable_pcie8', 'gpupower' . $n);
        }
        $bays = array_filter(['bay25' => $drive['ssd25'] ?? null, 'bay35' => $drive['hdd35'] ?? null,
            'bay525' => $drive['optical'] ?? null]);
        foreach ($bays as $bay => $id) {
            $add($id, $bay);
        }
        foreach (array_keys($bays) as $bay) {
            $add('cable_sata_data', 'data_' . $bay);
        }
        foreach (array_keys($bays) as $bay) {
            $add('cable_sata_power', 'power_' . $bay);
        }
        $add('cable_front', 'front');
        return $entries;
    }
}
