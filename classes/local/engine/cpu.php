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
 * The ARC-8 machine.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * Twin of filter_archlab/engine/cpu without the trace of the animation.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cpu {
    /** @var int[] 256 bytes of memory. */
    public array $memory;
    /** @var int Accumulator. */
    public int $a = 0;
    /** @var int Second register. */
    public int $b = 0;
    /** @var int Program counter. */
    public int $pc = 0;
    /** @var int Stack pointer. */
    public int $sp = isa::STACK_TOP;
    /** @var array Flags z, n, c, v and i, each 0 or 1. */
    public array $flags = ['z' => 0, 'n' => 0, 'c' => 0, 'v' => 0, 'i' => 0];
    /** @var bool Whether the machine stands. */
    public bool $halted = false;
    /** @var bool Whether it stands on an unknown instruction. */
    public bool $fault = false;
    /** @var int Instructions done. */
    public int $count = 0;
    /** @var int[] Bytes sent to the screen. */
    public array $output = [];
    /** @var array Interrupts taken: number, returnpc, flags and sp. */
    public array $interrupts = [];

    /** @var int[] Characters that wait in the keyboard. */
    private array $keys = [];
    /** @var int Whether the button was pressed. */
    private int $button = 0;
    /** @var bool[] Interrupts that wait. */
    private array $pending = [false, false, false];
    /** @var int Instructions between two timer interrupts. */
    private int $timer;
    /** @var int Instruction at which the timer was set. */
    private int $timerbase = 0;
    /** @var array Events to come, in their order. */
    private array $events;
    /** @var array Mnemonic and mode by opcode. */
    private array $decode = [];

    /**
     * A machine after reset.
     *
     * @param int[] $memory 256 bytes
     * @param int $timer instructions between two timer interrupts, 0 for none
     * @param array $events each with at, device (key or button) and value
     */
    public function __construct(array $memory, int $timer = 0, array $events = []) {
        $this->memory = $memory;
        $this->timer = $timer;
        // The sort is stable: events of the same moment keep their order.
        $events = array_map(fn($event) => (array) $event, array_values($events));
        usort($events, fn($a, $b) => ($a['at'] ?? 0) <=> ($b['at'] ?? 0));
        $this->events = $events;
        foreach (isa::INSTRUCTIONS as [$opcode, $name, $mode]) {
            $this->decode[$opcode] = [$name, $mode];
        }
    }

    /**
     * The flags as a byte: Z, N, C, V, I from bit 0.
     *
     * @return int
     */
    public function flag_byte(): int {
        $f = $this->flags;
        return $f['z'] | ($f['n'] << 1) | ($f['c'] << 2) | ($f['v'] << 3) | ($f['i'] << 4);
    }

    /**
     * Do one instruction, or enter a waiting interrupt.
     */
    public function step(): void {
        if ($this->halted) {
            return;
        }
        $this->deliver();
        $waiting = array_search(true, $this->pending, true);
        if ($this->flags['i'] && $waiting !== false) {
            $this->interrupt($waiting);
            return;
        }
        $instruction = $this->decode[$this->fetch()] ?? null;
        if ($instruction === null) {
            $this->halted = true;
            $this->fault = true;
            return;
        }
        [$name, $mode] = $instruction;
        $operand = in_array($mode, isa::OPERAND_MODES, true) ? $this->fetch() : 0;
        $this->count++;
        $this->execute($name, $mode, $operand);
        if ($this->timer > 0 && $this->count > $this->timerbase && ($this->count - $this->timerbase) % $this->timer === 0) {
            $this->pending[0] = true;
        }
    }

    /**
     * Run until the machine halts or the limit of steps is reached.
     *
     * @param int $limit instructions and interrupt entries
     * @return string halted, fault or limit
     */
    public function run(int $limit): string {
        for ($i = 0; $i < $limit && !$this->halted; $i++) {
            $this->step();
        }
        if ($this->fault) {
            return 'fault';
        }
        return $this->halted ? 'halted' : 'limit';
    }

    /**
     * The byte at the program counter.
     *
     * @return int
     */
    private function fetch(): int {
        $byte = $this->memory[$this->pc];
        $this->pc = ($this->pc + 1) & 255;
        return $byte;
    }

    /**
     * Hand over the events that are due.
     */
    private function deliver(): void {
        while ($this->events && ($this->events[0]['at'] ?? 0) <= $this->count) {
            $event = array_shift($this->events);
            if (($event['device'] ?? null) === 'key') {
                $this->keys[] = (int) ($event['value'] ?? 0) & 255;
                $this->pending[1] = true;
            } else {
                $this->button = 1;
                $this->pending[2] = true;
            }
        }
    }

    /**
     * Put a byte on the stack.
     *
     * @param int $value
     */
    private function push(int $value): void {
        $this->memory[$this->sp] = $value;
        $this->sp = ($this->sp - 1) & 255;
    }

    /**
     * Take a byte from the stack.
     *
     * @return int
     */
    private function pop(): int {
        $this->sp = ($this->sp + 1) & 255;
        return $this->memory[$this->sp];
    }

    /**
     * Enter an interrupt.
     *
     * @param int $number
     */
    private function interrupt(int $number): void {
        $this->pending[$number] = false;
        $entry = ['number' => $number, 'returnpc' => $this->pc, 'flags' => $this->flag_byte()];
        $this->push($this->pc);
        $this->push($this->flag_byte());
        $this->flags['i'] = 0;
        $entry['sp'] = $this->sp;
        $this->pc = $this->memory[isa::VECTORS + $number];
        $this->interrupts[] = $entry;
    }

    /**
     * Set the zero and negative flags.
     *
     * @param int $value
     * @return int the value
     */
    private function zn(int $value): int {
        $this->flags['z'] = $value === 0 ? 1 : 0;
        $this->flags['n'] = $value >> 7;
        return $value;
    }

    /**
     * Addition or subtraction with all flags.
     *
     * @param bool $subtract
     * @param int $operand
     * @return int the result
     */
    private function arithmetic(bool $subtract, int $operand): int {
        $r = $subtract ? u32::sub_flags($this->a, $operand, 8) : u32::add_flags($this->a, $operand, 8);
        $this->flags['c'] = (int) $r['carry'];
        $this->flags['v'] = (int) $r['overflow'];
        return $this->zn($r['result']);
    }

    /**
     * The flags of a logic operation.
     *
     * @param int $value
     * @return int the value
     */
    private function logic(int $value): int {
        $this->flags['c'] = 0;
        $this->flags['v'] = 0;
        return $this->zn($value);
    }

    /**
     * Add or subtract one; the carry flag stays.
     *
     * @param int $value
     * @param bool $subtract
     * @return int the result
     */
    private function count_one(int $value, bool $subtract): int {
        $r = $subtract ? u32::sub_flags($value, 1, 8) : u32::add_flags($value, 1, 8);
        $this->flags['v'] = (int) $r['overflow'];
        return $this->zn($r['result']);
    }

    /**
     * Do an instruction.
     *
     * @param string $name mnemonic
     * @param string $mode addressing mode
     * @param int $v the operand: an immediate, an address or a port
     */
    private function execute(string $name, string $mode, int $v): void {
        // The second operand of an ALU instruction: B, an immediate, or a byte of memory.
        $source = $mode === 'b' ? $this->b : ($mode === 'dir' ? $this->memory[$v] : $v);
        // The register of an instruction that names one.
        $register = $mode === 'b' ? 'b' : 'a';
        switch ($name) {
            case 'HLT':
                $this->halted = true;
                break;
            case 'LDA':
                $this->a = $mode === 'imm' ? $v : $this->memory[$mode === 'ind' ? $this->b : $v];
                break;
            case 'LDB':
                $this->b = $mode === 'imm' ? $v : $this->memory[$v];
                break;
            case 'STA':
                $this->memory[$mode === 'ind' ? $this->b : $v] = $this->a;
                break;
            case 'TAB':
                $this->b = $this->a;
                break;
            case 'TBA':
                $this->a = $this->b;
                break;
            case 'ADD':
                $this->a = $this->arithmetic(false, $source);
                break;
            case 'SUB':
                $this->a = $this->arithmetic(true, $source);
                break;
            case 'CMP':
                $this->arithmetic(true, $source);
                break;
            case 'AND':
                $this->a = $this->logic($this->a & $source);
                break;
            case 'OR':
                $this->a = $this->logic($this->a | $source);
                break;
            case 'XOR':
                $this->a = $this->logic($this->a ^ $source);
                break;
            case 'NOT':
                $this->a = $this->logic(~$this->a & 255);
                break;
            case 'SHL':
                $this->flags['c'] = $this->a >> 7;
                $this->flags['v'] = 0;
                $this->a = $this->zn(($this->a << 1) & 255);
                break;
            case 'SHR':
                $this->flags['c'] = $this->a & 1;
                $this->flags['v'] = 0;
                $this->a = $this->zn($this->a >> 1);
                break;
            case 'INC':
            case 'DEC':
                $this->$register = $this->count_one($this->$register, $name === 'DEC');
                break;
            case 'JMP':
                $this->pc = $v;
                break;
            case 'JZ':
                $this->pc = $this->flags['z'] ? $v : $this->pc;
                break;
            case 'JNZ':
                $this->pc = $this->flags['z'] ? $this->pc : $v;
                break;
            case 'JC':
                $this->pc = $this->flags['c'] ? $v : $this->pc;
                break;
            case 'JN':
                $this->pc = $this->flags['n'] ? $v : $this->pc;
                break;
            case 'CALL':
                $this->push($this->pc);
                $this->pc = $v;
                break;
            case 'RET':
                $this->pc = $this->pop();
                break;
            case 'PUSH':
                $this->push($this->$register);
                break;
            case 'POP':
                $this->$register = $this->pop();
                break;
            case 'IN':
                $this->input($v);
                break;
            case 'OUT':
                if ($v === isa::PORTS['screen']) {
                    $this->output[] = $this->a;
                } else if ($v === isa::PORTS['timer']) {
                    $this->timer = $this->a;
                    $this->timerbase = $this->count;
                }
                break;
            case 'EI':
                $this->flags['i'] = 1;
                break;
            case 'DI':
                $this->flags['i'] = 0;
                break;
            case 'IRET':
                $f = $this->pop();
                $this->flags = ['z' => $f & 1, 'n' => ($f >> 1) & 1, 'c' => ($f >> 2) & 1, 'v' => ($f >> 3) & 1,
                    'i' => ($f >> 4) & 1];
                $this->pc = $this->pop();
                break;
        }
    }

    /**
     * Read a port into A.
     *
     * @param int $port
     */
    private function input(int $port): void {
        if ($port === isa::PORTS['keydata']) {
            $this->a = $this->keys ? array_shift($this->keys) : 0;
        } else if ($port === isa::PORTS['keystatus']) {
            $this->a = $this->keys ? 1 : 0;
        } else if ($port === isa::PORTS['button']) {
            $this->a = $this->button;
            $this->button = 0;
        } else {
            $this->a = 0;
        }
    }
}
