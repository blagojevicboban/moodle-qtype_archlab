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
 * Language strings for qtype_archlab, language 'en'.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['answer_assembly'] = 'Assembled: {$a}';
$string['answer_base'] = 'Answer in base {$a}';
$string['answer_decimal'] = 'Answer (decimal)';
$string['answer_diagnosis'] = 'The bad part: {$a}';
$string['answer_flags'] = 'Flags saved on the stack';
$string['answer_pc'] = 'Program counter saved on the stack';
$string['answer_program'] = 'Your ARC-8 program';
$string['answer_settings'] = 'Settings: {$a}';
$string['answer_sp'] = 'SP when the handler starts';
$string['answer_step'] = 'Step {$a}';
$string['carry'] = 'Carry (borrow) flag';
$string['checkaskflags'] = 'Ask the saved flags';
$string['checkaskorder'] = 'Ask the order of the steps';
$string['checkaskpc'] = 'Ask the saved program counter';
$string['checkasksp'] = 'Ask the stack pointer';
$string['checkassembly'] = 'Assembly';
$string['checkassembly_free'] = 'Free';
$string['checkassembly_guided'] = 'Guided';
$string['checkbootable'] = 'Can start from';
$string['checkbootfirst'] = 'First to start from';
$string['checkbootsfrom'] = 'The computer starts from';
$string['checkbudget'] = 'Budget';
$string['checkcase'] = 'Case';
$string['checkevents'] = 'Events of the devices';
$string['checkevents_note'] = 'One event on a line: the number of done instructions, then "button", "key A" or "key #32" (the code of the character).';
$string['checkfault'] = 'The fault';
$string['checkflags'] = 'Also ask the carry and overflow flags';
$string['checkfrom'] = 'Base of the given number(s)';
$string['checkheader'] = 'ArchLab: check';
$string['checkmaxbytes'] = 'Longest program in bytes (empty: no limit)';
$string['checkmaxsteps'] = 'Most steps for the second mark (empty: none)';
$string['checkmode'] = 'What is checked';
$string['checkmusthave'] = 'Must have';
$string['checkoverclock'] = 'The processor can be overclocked';
$string['checkports'] = 'Ports that must work';
$string['checkprogram'] = 'Program with an interrupt handler';
$string['checkpurpose'] = 'Purpose';
$string['checkpurpose_none'] = 'Not given';
$string['checkrequire'] = 'What the student must set';
$string['checkrequire_any'] = 'Does not matter';
$string['checksolution'] = 'Model solution';
$string['checkstable'] = 'The computer must work steadily';
$string['checkstart'] = 'Starting settings (JSON, optional)';
$string['checkstart_note'] = 'For example {"secureBoot": true, "boot": ["disk", "usb", "optical", "network"]}. What you leave out has its default value.';
$string['checksteporder'] = 'The order of the steps is judged';
$string['checkstock'] = 'Parts the student gets';
$string['checkstock_note'] = 'One part id per line, as many lines as there are pieces. Known ids: {$a}';
$string['checktests'] = 'Tests';
$string['checktests_note'] = 'One test on a line, for example "200=2 201=3 keys=ok": bytes of memory set before the start, then the characters that wait in the keyboard. "-" is a test that sets nothing; no lines means one such test.';
$string['checktimer'] = 'Timer interrupt every N instructions (0: off)';
$string['checkto'] = 'Base of the answer';
$string['checktype'] = 'Kind of check';
$string['checkunsigned'] = 'The system is not signed on';
$string['checkvalue'] = 'Given number (A)';
$string['checkvalue2'] = 'Second number (B)';
$string['checkvirt'] = 'The processor supports virtualization';
$string['checkwatcha'] = 'Compare register A';
$string['checkwatchb'] = 'Compare register B';
$string['checkwatchmemory'] = 'Compare these memory addresses';
$string['checkwatchoutput'] = 'Compare what is written to the screen';
$string['checkwidth'] = 'Width in bits';
$string['checkxmp'] = 'The memory has an XMP profile';
$string['correctansweris'] = 'The correct answer is: {$a}';
$string['error_asks'] = 'Ask at least one thing.';
$string['error_bios_unsolvable'] = 'These settings cannot meet the requirements on this computer.';
$string['error_budget'] = 'Write an amount, for example 900 or 900.50.';
$string['error_eventcount'] = 'At most {$a} events.';
$string['error_eventline'] = 'Line {$a} is not an event.';
$string['error_from'] = 'This base cannot be used here.';
$string['error_maxbytes'] = 'A whole number from 1 to 256, or nothing.';
$string['error_maxsteps'] = 'Write a whole number from 1 to 80, or leave it empty.';
$string['error_nohalt'] = 'The model solution does not halt on every test within the limit.';
$string['error_nointerrupt'] = 'The program takes no interrupt: set the vector, enable interrupts and give the timer or an event.';
$string['error_nothing'] = 'Require at least one thing.';
$string['error_solution'] = 'The model solution cannot be assembled. Tell your teacher.';
$string['error_start'] = 'The starting settings are not right.';
$string['error_stockcount'] = 'Give 1 to {$a} parts.';
$string['error_stockline'] = 'There is no such part: {$a}';
$string['error_testcount'] = 'At most {$a} tests.';
$string['error_testline'] = 'Line {$a} is not a test.';
$string['error_timer'] = 'A whole number from 0 to 255.';
$string['error_to'] = 'This base cannot be used here.';
$string['error_unsolvable'] = 'No right computer can be assembled from these parts for these requirements.';
$string['error_value'] = 'This is not a number of the chosen base that fits.';
$string['error_value2'] = 'This is not a number of the chosen base that fits.';
$string['error_watch'] = 'Choose something to compare.';
$string['error_watchmemory'] = 'Addresses from 0 to 255, separated by commas.';
$string['error_width'] = 'The width must be a whole number from 2 to 32.';
$string['errorline'] = 'Line {$a->line}: {$a->message}';
$string['eventbutton'] = 'The button is pressed after {$a} instructions.';
$string['eventkey'] = 'The key {$a->key} is pressed after {$a->at} instructions.';
$string['fault_battery_dead'] = 'Dead CMOS battery';
$string['fault_cooler_fan'] = 'Stopped cooler fan';
$string['fault_disk_cable'] = 'Bad disk cable';
$string['fault_disk_failing'] = 'Failing disk';
$string['fault_gpu_dead'] = 'Dead graphics card';
$string['fault_psu_dead'] = 'Dead power supply';
$string['fault_psu_weak'] = 'Weak power supply (low 12 V)';
$string['fault_ram_bad'] = 'Bad memory';
$string['maxbytes'] = 'The program may take at most {$a} bytes.';
$string['mode_add'] = 'A + B in a given width';
$string['mode_base'] = 'Conversion to another base';
$string['mode_signed'] = 'Bits to a signed decimal number';
$string['mode_sub'] = 'A − B in a given width';
$string['mode_twos'] = 'Signed number to two\'s complement';
$string['overflow'] = 'Overflow flag';
$string['pleaseenteranswer'] = 'Please answer every part.';
$string['pluginname'] = 'ArchLab';
$string['pluginname_help'] = 'Questions about computer systems checked on the server: number conversions and arithmetic, programs for the ARC-8 processor and the mechanism of interrupts.';
$string['pluginnameadding'] = 'Adding an ArchLab question';
$string['pluginnameediting'] = 'Editing an ArchLab question';
$string['pluginnamesummary'] = 'Questions about computer systems, checked on the server.';
$string['privacy:metadata'] = 'The ArchLab question type does not store any personal data.';
$string['programtoolong'] = 'The program is longer than allowed.';
$string['testspassed'] = 'Tests passed: {$a->right} of {$a->total}.';
$string['timerevery'] = 'The timer interrupts every {$a} instructions.';
$string['type_bios_state'] = 'BIOS setup';
$string['type_build'] = 'Computer assembly';
$string['type_convert'] = 'Number conversion and arithmetic';
$string['type_cpu_run'] = 'Write an ARC-8 program';
$string['type_fault_id'] = 'Finding a fault';
$string['type_irq_trace'] = 'Mechanism of an interrupt';
