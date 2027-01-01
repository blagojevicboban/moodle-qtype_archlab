# Changelog

## 1.1.0 (2027-01-01)

- New option *Lab Tutor hints* of a question: with the plugin `local_labtutor` 0.8.0 or later installed and switched on, students can ask for hints on that question, also in a quiz. Off by default. The option is kept in Moodle XML and in backups.

## 1.0.2 (2026-12-28)

- Added preset loader and live scenario preview (*Start from preset* / *Load preset* / *Try scenario*) to the question editing form (`templates/preset_tools.mustache`, `amd/src/edit.js` + `edit-lazy.js`).
- Extracted OS installation assertion evaluator into `classes/local/engine/install_checks.php` matching `filter_archlab`.
- Serbian Cyrillic: placeholders of ten strings were transliterated, so names and numbers were missing in the questions.
- Added Privacy API and golden vector parity PHPUnit tests (`tests/privacy/provider_test.php`, `tests/fixtures_parity_test.php`).

## 1.0.1 (2026-12-25)

- Import of Moodle XML: white space between two characters that need escaping (for example a space between `&` and `<`, or a line break between two HTML tags) was lost. The export now writes every field in a `<text>` element. Files of earlier versions can still be imported, without PHP warnings.

## 1.0.0 (2026-12-13)

First stable release, in step with filter_archlab 1.0.0. All ten checks have a PHP twin that passes the same JSON cases as the JavaScript engine.

## 0.8.0 (2026-12-11)

The `build` and `machine_state` checks can ask for an explanation, which the teacher reads (it is not marked
automatically), and `build` can start with parts already in, for tasks of finding what is wrong.

## 0.7.0 (2026-12-11)

The `machine_state` check: the student installs and configures a computer, the server carries out the same commands
and every assertion met is a part of the mark. The form needs a solution that meets the assertions. PHP twin of the
engine, tested on the same vectors as the JavaScript one.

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
