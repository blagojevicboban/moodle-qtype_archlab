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
import {matchesType, presetFields} from './presetfields-lazy';

/**
 * Write one field of the form.
 *
 * @param {HTMLElement} form
 * @param {string} name
 * @param {string|number|boolean} value
 */
const setField = (form, name, value) => {
    // An advcheckbox is a hidden input and a checkbox of the same name.
    const el = form.querySelector(`input[type="checkbox"][name="${name}"]`) || form.querySelector(`[name="${name}"]`);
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
            Object.entries(presetFields(typeSelect.value, cfg)).forEach(([name, value]) => setField(form, name, value));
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
