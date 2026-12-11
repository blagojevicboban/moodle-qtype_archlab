# Changelog

## 0.6.0 (2026-12-11)

Checks `schedule`, `paging` (page replacement, translation, cache) and `fs_perm`, with PHP twins of the engines tested
against the same vectors as JavaScript.

## 0.5.0 (2026-12-11)

Two checks: `bios_state` (the saved settings against the goals) and `fault_id` (the diagnosed part and the number of
steps). PHP twins of the BIOS and fault engines, tested on the same vectors as the JavaScript ones.

## 0.4.0 (2026-12-11)

The `build` check: the student assembles a computer and the server replays and judges it. The form refuses requirements
that cannot be met with the chosen parts.

## 0.3.0 (2026-12-11)

Two checks: `cpu_run`, a program the student writes, run on the teacher's tests and compared with a model
solution, and `irq_trace`, the order of the steps of an interrupt and what is saved on the stack. The form now asks
the kind of check first.

## 0.2.0 (2026-12-11)

The first check, `convert`: base conversion, two's complement both ways, addition and subtraction with carry and
overflow flags. Form, XML import and export, backup and restore.

## 0.1.0 (2026-12-11)

First version, the skeleton of the plugin: the PHP twins of the format and of the arithmetic. No check yet, so the type is not offered when a question is added.
