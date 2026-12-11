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
 * The catalogue of computer parts.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * Reads data/catalog.json, which is written from filter_archlab/engine/parts so that both sides know the same parts.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class catalog {
    /**
     * The catalogue.
     *
     * @return array with the keys cases, parts, supplies, slots, stages, turns, purposes, devices
     */
    public static function get(): array {
        static $catalog = null;
        $catalog ??= json_decode(file_get_contents(__DIR__ . '/../../../data/catalog.json'), true, 16, JSON_THROW_ON_ERROR);
        return $catalog;
    }
}
