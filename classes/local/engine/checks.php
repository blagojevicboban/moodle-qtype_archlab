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
 * The cpu_run and irq_trace checks.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * Twin of filter_archlab/engine/checks, tested with the same vectors.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class checks {
    /** The steps of the interrupt mechanism, in their order. */
    public const IRQ_STEPS = ['finish', 'save_pc', 'save_flags', 'disable', 'vector', 'handler', 'restore_flags',
        'restore_pc', 'resume'];

    /** What an irq_trace question can ask. */
    public const IRQ_ASKS = ['order', 'pc', 'flags', 'sp'];

    /** The most steps a check may run. */
    public const MAX_STEPS = 100000;

    /**
     * The limit of steps of a definition.
     *
     * @param array $config
     * @return int
     */
    private static function limit(array $config): int {
        return min((int) ($config['maxSteps'] ?? 0) ?: 1000, self::MAX_STEPS);
    }

    /**
     * Run a program on one test and give what the test compares.
     *
     * @param int[] $bytes
     * @param array $test memory set before the start and keys that wait at the start
     * @param array $watch a, b, output, memory
     * @param int $limit
     * @return array status and observed
     */
    private static function run_test(array $bytes, array $test, array $watch, int $limit): array {
        foreach ((array) ($test['memory'] ?? []) as $address => $value) {
            if ((int) $address >= 0 && (int) $address <= 255) {
                $bytes[(int) $address] = (int) $value & 255;
            }
        }
        $events = [];
        foreach (mb_str_split((string) ($test['keys'] ?? '')) as $char) {
            if ($char !== '') {
                $events[] = ['at' => 0, 'device' => 'key', 'value' => \core_text::utf8ord($char)];
            }
        }
        $machine = new cpu($bytes, 0, $events);
        $status = $machine->run($limit);
        $addresses = array_values((array) ($watch['memory'] ?? []));
        return ['status' => $status, 'observed' => [
            empty($watch['a']) ? null : $machine->a,
            empty($watch['b']) ? null : $machine->b,
            empty($watch['output']) ? null : $machine->output,
            array_map(fn($address) => $machine->memory[$address] ?? null, $addresses),
        ]];
    }

    /**
     * Grade a program: on every test it must halt and leave what the model solution leaves.
     *
     * @param array $config solution, watch, tests, maxSteps, maxBytes
     * @param array $response program
     * @return array right and total, and error and line when the programs cannot be run
     */
    public static function cpu_run(array $config, array $response): array {
        $tests = !empty($config['tests']) ? array_values((array) $config['tests']) : [[]];
        $total = count($tests);
        $solution = asm::assemble($config['solution'] ?? null);
        $program = asm::assemble($response['program'] ?? null);
        if ($solution['errors']) {
            return ['right' => 0, 'total' => $total, 'error' => 'solution'];
        }
        if ($program['errors']) {
            return ['right' => 0, 'total' => $total, 'error' => $program['errors'][0]['code'],
                'line' => $program['errors'][0]['line']];
        }
        if (!empty($config['maxBytes']) && $program['size'] > $config['maxBytes']) {
            return ['right' => 0, 'total' => $total, 'error' => 'size'];
        }
        $watch = (array) ($config['watch'] ?? []);
        $limit = self::limit($config);
        $right = 0;
        foreach ($tests as $test) {
            $expected = self::run_test($solution['bytes'], (array) $test, $watch, $limit);
            $got = self::run_test($program['bytes'], (array) $test, $watch, $limit);
            $right += $got['status'] === 'halted' && $got['observed'] === $expected['observed'] ? 1 : 0;
        }
        return ['right' => $right, 'total' => $total];
    }

    /**
     * The first interrupt a program takes.
     *
     * @param array $config program, timer, events, maxSteps
     * @return array|null number, returnpc, flags and sp
     */
    public static function first_interrupt(array $config): ?array {
        $program = asm::assemble($config['program'] ?? null);
        if ($program['errors']) {
            return null;
        }
        $machine = new cpu($program['bytes'], (int) ($config['timer'] ?? 0), (array) ($config['events'] ?? []));
        $limit = self::limit($config);
        for ($i = 0; $i < $limit && !$machine->halted && !$machine->interrupts; $i++) {
            $machine->step();
        }
        return $machine->interrupts[0] ?? null;
    }

    /**
     * The parts an irq_trace definition asks.
     *
     * @param array $config
     * @return string[]
     */
    public static function irq_asks(array $config): array {
        return array_values(array_filter(self::IRQ_ASKS, fn($key) => !empty($config['asks'][$key])));
    }

    /**
     * Grade the answers about an interrupt.
     *
     * @param array $config program, timer, events, asks
     * @param array $response order (step ids with commas), pc, flags and sp
     * @return array right and total
     */
    public static function irq_trace(array $config, array $response): array {
        $asks = self::irq_asks($config);
        $total = max(count($asks), 1);
        $entry = self::first_interrupt($config);
        if (!$entry) {
            return ['right' => 0, 'total' => $total];
        }
        $expected = ['pc' => $entry['returnpc'], 'flags' => $entry['flags'], 'sp' => $entry['sp']];
        $right = 0;
        foreach ($asks as $key) {
            if ($key === 'order') {
                $right += ($response['order'] ?? null) === implode(',', self::IRQ_STEPS) ? 1 : 0;
                continue;
            }
            $text = is_string($response[$key] ?? null) ? trim($response[$key]) : '';
            $base = preg_match('/^0[xX]/', $text) ? 16 : (preg_match('/^0[bB]/', $text) ? 2 : 10);
            $number = convert::parse_number($text, $base);
            $right += $number !== null && $number['value'] === $expected[$key] ? 1 : 0;
        }
        return ['right' => $right, 'total' => $total];
    }
}
