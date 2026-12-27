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
 * The fields of the question edit form filled from a ready exercise of filter_archlab.
 * The names and formats are those of form_from_config() in classes/local/check.
 *
 * @module     qtype_archlab/presetfields-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const MODES = {convert: 'base', twos: 'twos', add: 'add'};
const DEVICES = ['disk', 'usb', 'optical', 'network'];
const REQUIRABLE = ['date', 'time', 'virtualization', 'xmp', 'secureBoot', 'password', 'fan', 'overclock'];
const MUST_HAVE = ['wifi', 'optical'];
const PORTS = ['hdmi', 'dp', 'vga', 'usb_a', 'usb_c', 'rj45', 'audio'];

const lines = (list) => (list || []).join('\n');

const MATCHES = {
    'convert': (module, tool) => module === 'numbers' && tool in MODES,
    'cpu_run': (module, tool) => module === 'cpu' && tool === 'run',
    'irq_trace': (module, tool) => module === 'cpu' && tool === 'irq',
    'build': (module, tool) => module === 'build' && tool !== 'ports',
    'bios_state': (module, tool) => module === 'bios' && tool !== 'diagnose',
    'fault_id': (module, tool) => module === 'bios' && tool === 'diagnose',
    'schedule': (module) => module === 'processes',
    'paging': (module) => module === 'memory',
    'fs_perm': (module) => module === 'files',
    'machine_state': (module) => module === 'install',
};

const FIELDS = {
    'convert': ({scene}) => ({
        checkmode: scene.tool === 'add' && scene.op === 'sub' ? 'sub' : MODES[scene.tool],
        checkvalue: scene.value ?? scene.a,
        checkvalue2: scene.b ?? '',
        checkfrom: scene.from ?? scene.base ?? 10,
        checkto: scene.to ?? scene.base ?? 2,
        checkwidth: scene.width ?? 8,
        checkflags: scene.tool === 'add',
    }),
    'cpu_run': ({scene}) => {
        // The keys that come while the exercise runs wait in the keyboard of the test.
        const keys = (scene.events || []).filter((e) => e.device === 'key').map((e) => String.fromCharCode(e.value)).join('');
        return {checksolution: scene.program, checktests: keys ? `keys=${keys}` : ''};
    },
    'irq_trace': ({scene}) => {
        // In the exercise the reader presses the button; the question needs the moments.
        const presses = /\.vector\s+2\b/.test(scene.program) ? ['3 button', '20 button'] : [];
        return {checkprogram: scene.program, checktimer: scene.timer ?? 0, checkevents: lines(presses)};
    },
    'build': ({scene, spec, constraints}) => ({
        checkcase: scene.case,
        checkstock: lines(scene.stock),
        checksetup: lines(scene.setup),
        checkpurpose: spec.purpose ?? '',
        checkbudget: spec.budgetMinor === undefined ? '' : (spec.budgetMinor / 100).toFixed(2),
        ...Object.fromEntries(MUST_HAVE.map((v) => [`checkmusthave${v}`, (spec.mustHave || []).includes(v)])),
        ...Object.fromEntries(PORTS.map((v) => [`checkports${v}`, (spec.ports || []).includes(v)])),
        checkassembly: constraints.mode ?? 'guided',
        checksteporder: !!constraints.stepOrder,
        checkreport: !!constraints.report,
    }),
    'bios_state': ({scene, spec}) => {
        const machine = scene.machine || {};
        const required = (value) => {
            if (typeof value === 'boolean') {
                return value ? 'on' : 'off';
            }
            return value ?? '';
        };
        return {
            checkbiosvirt: machine.virt !== false,
            checkbiosxmp: machine.xmp !== false,
            checkbiosoverclock: machine.overclock !== false,
            ...Object.fromEntries(DEVICES.map((d) => [`checkbiosbootable${d}`, (machine.bootable || []).includes(d)])),
            ...Object.fromEntries(DEVICES.map((d) => [`checkbiosunsigned${d}`, (machine.unsigned || []).includes(d)])),
            checkbiosstart: scene.settings ? JSON.stringify(scene.settings) : '',
            ...Object.fromEntries(REQUIRABLE.map((key) => [`checkbiosset${key}`, required(spec.set?.[key])])),
            checkbiosfirst: spec.bootFirst ?? '',
            checkbiosfrom: spec.bootsFrom ?? '',
            checkbiosstable: !!spec.stable,
        };
    },
    'fault_id': ({scene, spec}) => ({checkfault: scene.fault, checkfaultsteps: spec.maxSteps ?? ''}),
    'schedule': ({scene}) => ({
        schedalgo: scene.algo,
        schedquantum: scene.quantum ?? 2,
        schedprocs: lines(scene.procs.map((p) => `${p.id} ${p.arrival} ${p.burst} ${p.priority ?? 1}`)),
    }),
    'paging': ({scene}) => {
        const text = (list) => (list || []).map((n) => (n < 0 ? '-' : n)).join(' ');
        return {
            pagetool: scene.tool,
            pagealgo: scene.algo ?? 'fifo',
            pageframes: scene.frames ?? 3,
            pagelist: text(scene.refs ?? scene.addresses),
            pagesize: scene.pageSize ?? 1024,
            pagetable: text(scene.table),
            pageaddress: scene.address ?? 0,
            pagelines: scene.lines ?? 4,
            pageways: scene.ways ?? 1,
            pageblock: scene.block ?? 1,
        };
    },
    'fs_perm': ({scene}) => {
        const ops = scene.ops || [];
        // Who becomes the owner is the one whose access is worth asking about.
        const owner = ops.find((op) => op.op === 'chown' && op.owner)?.owner;
        return {
            fsnodes: lines(scene.nodes.map((n) => `${n.path} ${n.type} ${n.owner} ${n.group} ${n.mode}`)),
            fsusers: lines(Object.entries(scene.users || {}).map(([name, groups]) => `${name}: ${groups.join(' ')}`.trim())),
            fsops: lines(ops.map((op) => (op.op === 'chmod' ? `chmod ${op.path} ${op.mode}`
                : `chown ${op.path} ${op.owner ?? '-'} ${op.group ?? '-'}`))),
            fspath: (ops[0] || scene.nodes[0]).path,
            fsaskmode: true,
            fsaskaccess: !!owner,
            fsuser: owner ?? '',
            fsaccess: 'r',
        };
    },
    'machine_state': ({scene, spec, constraints}) => ({
        machinecomputer: scene.computer,
        machinesetup: lines(scene.setup),
        machinechecks: lines(spec.checks),
        machinereport: !!constraints.report,
    }),
};

/**
 * Whether a ready exercise can become a question of a check type.
 *
 * @param {Object} preset
 * @param {string} checktype
 * @returns {boolean}
 */
export const matchesType = (preset, checktype) =>
    !!MATCHES[checktype]?.(preset.module, preset.scene?.tool);

/**
 * The form fields of a check type for a ready exercise.
 *
 * @param {string} checktype
 * @param {Object} config scenario of the exercise
 * @returns {Object} field name to value; a checkbox has a boolean
 */
export const presetFields = (checktype, config) =>
    FIELDS[checktype]({scene: {}, spec: {}, constraints: {}, ...config});
