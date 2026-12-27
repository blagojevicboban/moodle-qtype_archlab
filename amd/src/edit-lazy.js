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
 * Preset loader and live scenario preview for the ArchLab question edit form.
 *
 * @module     qtype_archlab/edit-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Notification from 'core/notification';
import {getStrings} from 'core/str';
import {PRESETS, presetById, presetStringKey} from 'filter_archlab/presets-lazy';
import {loadMount} from 'filter_archlab/viewer-lazy';

const matchesType = (preset, checktype) => {
    const s = preset.scene || {};
    switch (checktype) {
        case 'convert':
            return preset.module === 'numbers';
        case 'cpu_run':
            return preset.module === 'cpu' && !s.irq && s.tool !== 'transfer';
        case 'irq_trace':
            return preset.module === 'cpu' && !!s.irq;
        case 'build':
            return preset.module === 'build' && s.tool !== 'ports';
        case 'bios_state':
            return preset.module === 'bios' && s.tool !== 'diagnose';
        case 'fault_id':
            return preset.module === 'bios' && s.tool === 'diagnose';
        case 'schedule':
            return preset.module === 'processes';
        case 'paging':
            return preset.module === 'memory';
        case 'fs_perm':
            return preset.module === 'files';
        case 'machine_state':
            return preset.module === 'install';
        default:
            return false;
    }
};

const setField = (form, name, value) => {
    if (value === undefined || value === null) {
        return;
    }
    const el = form.querySelector(`[name="${name}"]`);
    if (!el) {
        return;
    }
    if (el.type === 'checkbox') {
        el.checked = !!value;
    } else {
        el.value = String(value);
    }
    el.dispatchEvent(new Event('change', {bubbles: true}));
};

const applyPresetToForm = (form, checktype, cfg) => {
    const scene = cfg.scene || {};
    const spec = cfg.spec || {};
    const cons = cfg.constraints || {};
    if (checktype === 'build') {
        setField(form, 'checkcase', scene.case);
        setField(form, 'checkstock', (scene.stock || []).join('\n'));
        setField(form, 'checksetup', (scene.installed || []).map((e) => `${e.part} ${e.slot}`).join('\n'));
        setField(form, 'checkpurpose', spec.purpose);
        setField(form, 'checkbudget', spec.budgetMinor);
        setField(form, 'checkassembly', cons.mode);
        setField(form, 'checksteporder', cons.stepOrder);
        setField(form, 'checkreport', cons.report);
    } else if (checktype === 'fault_id') {
        setField(form, 'checkfault', scene.fault);
    } else if (checktype === 'bios_state') {
        const start = Object.entries(scene.start || {}).map(([k, v]) => `${k} ${v}`).join('\n');
        setField(form, 'checkbiosstart', start);
    } else if (checktype === 'machine_state') {
        setField(form, 'machinecomputer', scene.computer);
        setField(form, 'machinesetup', (scene.setup || []).join('\n'));
        setField(form, 'machinechecks', (spec.checks || []).join('\n'));
        setField(form, 'machinereport', cons.report);
    } else if (checktype === 'schedule') {
        setField(form, 'schedalgo', scene.algo);
        setField(form, 'schedquantum', scene.quantum);
        setField(form, 'schedprocs', (scene.procs || [])
            .map((p) => `${p.id} ${p.arrival} ${p.burst}${p.priority !== undefined ? ` ${p.priority}` : ''}`).join('\n'));
    } else if (checktype === 'cpu_run') {
        setField(form, 'checksolution', scene.program);
    } else if (checktype === 'irq_trace') {
        setField(form, 'checkprogram', scene.program);
    } else if (checktype === 'paging') {
        setField(form, 'pagetool', scene.tool || 'paging');
        setField(form, 'pagealgo', scene.algo);
    }
};

/**
 * Initialize preset loader and live scenario preview on the edit form.
 *
 * @param {string} id container element id
 */
export const init = async(id) => {
    const root = document.getElementById(id);
    if (!root) {
        return;
    }
    const form = root.closest('form');
    const typeSelect = form?.querySelector('select[name="checktype"]');
    const presetSelect = root.querySelector('[data-region="preset-select"]');
    const previewHost = root.querySelector('[data-region="preview"]');
    if (!form || !typeSelect || !presetSelect || !previewHost) {
        return;
    }

    const labels = await getStrings(PRESETS.map((p) => ({key: presetStringKey(p.preset), component: 'filter_archlab'})));
    const labelMap = new Map(PRESETS.map((p, i) => [p.preset, labels[i]]));

    const refreshList = () => {
        const type = typeSelect.value;
        const list = PRESETS.filter((p) => matchesType(p, type));
        presetSelect.textContent = '';
        list.forEach((p) => {
            const opt = document.createElement('option');
            opt.value = p.preset;
            opt.textContent = `${labelMap.get(p.preset) || p.preset} (${p.preset})`;
            presetSelect.append(opt);
        });
        previewHost.textContent = '';
    };

    typeSelect.addEventListener('change', refreshList);
    refreshList();

    root.querySelector('[data-action="load-preset"]')?.addEventListener('click', () => {
        const cfg = presetById(presetSelect.value);
        if (cfg) {
            applyPresetToForm(form, typeSelect.value, cfg);
        }
    });

    root.querySelector('[data-action="try-scenario"]')?.addEventListener('click', async() => {
        const cfg = presetById(presetSelect.value);
        if (!cfg) {
            return;
        }
        try {
            const mount = await loadMount(cfg.module);
            if (!mount) {
                return;
            }
            previewHost.textContent = '';
            const title = labelMap.get(cfg.preset) || cfg.preset;
            await mount(previewHost, cfg, title, {});
        } catch (err) {
            Notification.exception(err);
        }
    });
};
