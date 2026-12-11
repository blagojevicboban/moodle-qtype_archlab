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
 * The data of the BIOS and faults engines.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * Reads data/diag.json, which is written from filter_archlab/engine/faults and engine/bios so that both sides know the same
 * faults and settings.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class diag {
    /**
     * The data.
     *
     * @return array with the keys faults, parts, tools, rails, healthy, swapCost, maxActions and bios
     */
    public static function get(): array {
        static $data = null;
        $data ??= json_decode(file_get_contents(__DIR__ . '/../../../data/diag.json'), true, 16, JSON_THROW_ON_ERROR);
        return $data;
    }
}
