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

$string['aihints'] = 'Lab Tutor hints';
$string['aihints_desc'] = 'Allow students to ask Lab Tutor for progressive hints on this question';
$string['aihints_help'] = 'When enabled and the optional Lab Tutor plugin (local_labtutor) is active on the site, students may ask for progressive hints without seeing the solution.';
$string['answer_access'] = 'Allowed?';
$string['answer_assembly'] = 'Assembled: {$a}';
$string['answer_base'] = 'Answer in base {$a}';
$string['answer_decimal'] = 'Answer (decimal)';
$string['answer_diagnosis'] = 'The bad part: {$a}';
$string['answer_faults'] = 'Number of page faults';
$string['answer_flags'] = 'Flags saved on the stack';
$string['answer_frames'] = 'Pages in the frames at the end (frame 1 first, - for an empty one)';
$string['answer_hits'] = 'Number of cache hits';
$string['answer_mode'] = 'Mode of the file afterwards (three octal digits)';
$string['answer_order'] = 'Order the processes run in (names separated by commas)';
$string['answer_pc'] = 'Program counter saved on the stack';
$string['answer_physical'] = 'Physical address (decimal, 0x hexadecimal, or the word fault)';
$string['answer_program'] = 'Your ARC-8 program';
$string['answer_report'] = 'Explanation: {$a}';
$string['answer_settings'] = 'Settings: {$a}';
$string['answer_sp'] = 'SP when the handler starts';
$string['answer_step'] = 'Step {$a}';
$string['answer_turn'] = 'Total turnaround time';
$string['answer_wait'] = 'Total waiting time';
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
$string['checkreport'] = 'Ask for an explanation (the teacher reads it; it is not marked automatically)';
$string['checkrequire'] = 'What the student must set';
$string['checkrequire_any'] = 'Does not matter';
$string['checksetup'] = 'Parts already in';
$string['checksetup_note'] = 'One per line as part@place, for a task of finding what is wrong; leave empty to start with nothing.';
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
$string['computer_laptop'] = 'Laptop on battery (4 GB, UEFI, 256 GB disk)';
$string['computer_netbook'] = 'Netbook (1 GB, 32-bit, 32 GB disk)';
$string['computer_new'] = 'New computer (8 GB, UEFI, TPM, empty 500 GB disk)';
$string['computer_office'] = 'Office computer with OS-W 10 and data, and an empty second disk';
$string['computer_old'] = 'Old computer (4 GB, legacy, no TPM, 160 GB MBR disk)';
$string['correctansweris'] = 'The correct answer is: {$a}';
$string['error_alreadymet'] = 'Every assertion is already true before the student does anything.';
$string['error_asks'] = 'Ask at least one thing.';
$string['error_assertion'] = 'Line {$a} is not a known assertion.';
$string['error_bios_unsolvable'] = 'These settings cannot meet the requirements on this computer.';
$string['error_budget'] = 'Write an amount, for example 900 or 900.50.';
$string['error_checkcount'] = 'Give from 1 to {$a} assertions.';
$string['error_command'] = 'Line {$a->line} is refused: {$a->reason}';
$string['error_commandcount'] = 'Give from 1 to {$a} commands.';
$string['error_eventcount'] = 'At most {$a} events.';
$string['error_eventline'] = 'Line {$a} is not an event.';
$string['error_from'] = 'This base cannot be used here.';
$string['error_fspath'] = 'The file asked about is not in the list.';
$string['error_fsuser'] = 'The user is not in the list of users.';
$string['error_maxbytes'] = 'A whole number from 1 to 256, or nothing.';
$string['error_maxsteps'] = 'Write a whole number from 1 to 80, or leave it empty.';
$string['error_nohalt'] = 'The model solution does not halt on every test within the limit.';
$string['error_nointerrupt'] = 'The program takes no interrupt: set the vector, enable interrupts and give the timer or an event.';
$string['error_nothing'] = 'Require at least one thing.';
$string['error_scene_fs'] = 'The files are not right: check the paths, the names, the modes and the commands.';
$string['error_scene_memory'] = 'These values are not acceptable: check the ranges, the powers of two and the lists.';
$string['error_scene_sched'] = 'The processes are not right: 1 to 8 lines, names all different, arrival 0 to 100, burst 1 to 30, priority 0 to 9, quantum 1 to 10.';
$string['error_setup'] = 'Some of these parts cannot go in, or two lines name the same place.';
$string['error_setupright'] = 'With these parts the computer is already right.';
$string['error_solution'] = 'The model solution cannot be assembled. Tell your teacher.';
$string['error_start'] = 'The starting settings are not right.';
$string['error_stockcount'] = 'Give 1 to {$a} parts.';
$string['error_stockline'] = 'There is no such part: {$a}';
$string['error_testcount'] = 'At most {$a} tests.';
$string['error_testline'] = 'Line {$a} is not a test.';
$string['error_timer'] = 'A whole number from 0 to 255.';
$string['error_to'] = 'This base cannot be used here.';
$string['error_toomanylines'] = 'At most {$a} lines.';
$string['error_unmet'] = 'The solution does not meet the assertion in line {$a}.';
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
$string['fsaccess'] = 'Access';
$string['fsaskaccess'] = 'Ask whether a user may do something';
$string['fsaskmode'] = 'Ask the mode afterwards';
$string['fsnodes'] = 'Files';
$string['fsnodes_note'] = 'One to a line: path, f or d, owner, group, mode (three octal digits). For example /srv/a.txt f ana staff 640.';
$string['fsops'] = 'Commands';
$string['fsops_note'] = 'chmod path mode (octal or such as u+x,g-w) or chown path owner group, with a dash for what stays.';
$string['fspath'] = 'File asked about';
$string['fsuser'] = 'User';
$string['fsusers'] = 'Users';
$string['fsusers_note'] = 'One to a line: name, a colon and the groups. For example marko: dev staff. root may be left out.';
$string['loadpreset'] = 'Load preset';
$string['machinechecks'] = 'What has to be true at the end';
$string['machinechecks_note'] = 'One assertion per line; each is an equal part of the mark. For example: installed osw_11, table d1 gpt, user osw_11 ana, minlength osw_11 8, kept data.';
$string['machinecomputer'] = 'Computer';
$string['machinesetup'] = 'Commands done before the student starts';
$string['machinesetup_note'] = 'Optional, one per line, for example to start from an installed system. The commands are listed in the documentation of filter_archlab (docs/SEMANTICS.md).';
$string['machineshow'] = 'Show the assertions to the student';
$string['machinesolution'] = 'One right solution';
$string['machinesolution_note'] = 'One command per line, for example fw bootfirst usb, boot usb osw_11, table d1 gpt. It must meet every assertion; the student never receives it.';
$string['maxbytes'] = 'The program may take at most {$a} bytes.';
$string['mode_add'] = 'A + B in a given width';
$string['mode_base'] = 'Conversion to another base';
$string['mode_signed'] = 'Bits to a signed decimal number';
$string['mode_sub'] = 'A − B in a given width';
$string['mode_twos'] = 'Signed number to two\'s complement';
$string['overflow'] = 'Overflow flag';
$string['pageaddress'] = 'Logical address';
$string['pagealgo'] = 'Replacement rule';
$string['pageblock'] = 'Block size in addresses (a power of two)';
$string['pageframes'] = 'Number of frames (1 to 8)';
$string['pagelines'] = 'Cache lines (a power of two)';
$string['pagelist'] = 'Pages used, or addresses read, separated by spaces';
$string['pagesize'] = 'Page size in bytes (a power of two, 16 to 4096)';
$string['pagetable'] = 'Frame of each page, a dash if not in memory';
$string['pagetool'] = 'What is asked';
$string['pageways'] = 'Lines in a set (1 is direct mapped)';
$string['pleaseenteranswer'] = 'Please answer every part.';
$string['pluginname'] = 'ArchLab';
$string['pluginname_help'] = 'Questions about computer systems checked on the server: number conversions and arithmetic, programs for the ARC-8 processor, interrupts, assembling a computer, the BIOS, finding faults, process scheduling, page replacement, caches and file permissions.';
$string['pluginnameadding'] = 'Adding an ArchLab question';
$string['pluginnameediting'] = 'Editing an ArchLab question';
$string['pluginnamesummary'] = 'Questions about computer systems, checked on the server.';
$string['presettools'] = 'Start from preset';
$string['privacy:metadata'] = 'The ArchLab question type does not store any personal data.';
$string['programtoolong'] = 'The program is longer than allowed.';
$string['report'] = 'Explain what you did and why';
$string['report_model'] = '(your explanation, read by the teacher)';
$string['sched_note'] = 'Time is counted in whole units. Waiting time is finish minus arrival minus burst, turnaround time is finish minus arrival. A tie goes to the process that comes first in the list. When the processor is idle, leave it out of the order.';
$string['sched_quantum'] = 'The time quantum is {$a}.';
$string['sched_statement'] = 'Processes are scheduled by this rule: {$a->algo}. {$a->quantum}';
$string['schedalgo'] = 'Rule';
$string['schedaskorder'] = 'Ask the order of running';
$string['schedaskturn'] = 'Ask the total turnaround time';
$string['schedaskwait'] = 'Ask the total waiting time';
$string['schedprocs'] = 'Processes';
$string['schedprocs_note'] = 'One process to a line: name, arrival, burst and priority. The priority is optional, a lower number runs first. At most 8 processes; names are lowercase letters, digits and underscores.';
$string['schedquantum'] = 'Time quantum (round robin)';
$string['stmt_access'] = 'Can {$a->user} use the access {$a->access} on {$a->path}?';
$string['stmt_cache'] = 'A cache of {$a->lines} lines in sets of {$a->ways}, blocks of {$a->block} addresses, rule {$a->algo}. It is empty at the start. Addresses read: {$a->list}.';
$string['stmt_commands'] = 'These commands are run in order:';
$string['stmt_mode'] = 'What is the mode of {$a} afterwards?';
$string['stmt_paging'] = 'Rule: {$a->algo}. {$a->frames} frames, empty at the start. Pages are used in this order: {$a->refs}.';
$string['stmt_translate'] = 'The page size is {$a->size} bytes. The frame of each page, page 0 first, a dash if the page is not in memory: {$a->table}. Logical address: {$a->address}.';
$string['testspassed'] = 'Tests passed: {$a->right} of {$a->total}.';
$string['timerevery'] = 'The timer interrupts every {$a} instructions.';
$string['tryscenario'] = 'Try scenario';
$string['type_bios_state'] = 'BIOS setup';
$string['type_build'] = 'Computer assembly';
$string['type_convert'] = 'Number conversion and arithmetic';
$string['type_cpu_run'] = 'Write an ARC-8 program';
$string['type_fault_id'] = 'Finding a fault';
$string['type_fs_perm'] = 'File permissions';
$string['type_irq_trace'] = 'Mechanism of an interrupt';
$string['type_machine_state'] = 'Installation and configuration of an operating system';
$string['type_paging'] = 'Memory: pages and cache';
$string['type_schedule'] = 'Process scheduling';
