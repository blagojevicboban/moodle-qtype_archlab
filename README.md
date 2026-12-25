# ArchLab question type (qtype_archlab)

**Website:** [ArchLab on CodeLab Edu](https://codelabedu.com/computer-architecture-os-moodle) · [playground](https://codelabedu.com/play-archlab) · [free question packs](https://codelabedu.com/packs)

Quiz questions about computer systems, checked on the server by running the same engine as
[filter_archlab](https://github.com/blagojevicboban/moodle-filter_archlab) in PHP.

**Status: 1.0.0 stable.** Ten checks (`machine_state` is the newest):

- `convert`: conversion between the bases 2, 8, 10 and 16; a signed number to two's complement and back; addition and
  subtraction in a width of 2 to 32 bits, optionally with the carry and overflow flags as parts of the mark. The teacher
  gives the numbers and the server computes the answer.
- `cpu_run`: the student writes a program for the 8-bit processor ARC-8. The server runs it and the teacher's solution
  on every test and compares the screen, registers or memory; each test is a part of the mark.
- `irq_trace`: the student puts the steps of an interrupt in order and says which program counter, flags and stack
  pointer the handler finds.

- `build`: the student assembles a computer in the drawing of the case; the server replays it and judges the required
  parts, compatibility, the customer's requirements, the budget and the order. The teacher chooses the case, the parts
  and the requirements; the form refuses requirements that no computer from those parts can meet.
- `schedule`, `paging`, `fs_perm`: the table of a scheduling algorithm, page replacement, translation or a cache, and
  the mode and access after chmod and chown.
- `machine_state`: the student installs and configures a computer; the server carries out the same commands and every
  assertion met is a part of the mark. The teacher gives the computer, the assertions and one solution that meets them;
  the commands are listed in `docs/SEMANTICS.md` of `filter_archlab`, section 10.
- `bios_state`, `fault_id`: the saved BIOS settings against the goals, and the diagnosed part and number of steps.

Needs `filter_archlab`. Moodle 4.5 to 5.3, 64-bit PHP 8.2 or later. Put the plugin in `question/type/archlab`.

License: GNU GPL v3 or later.

## Support the project

This plugin is free and open source, and every feature in it stays free. If it is useful in your teaching, you can support its development:

- [Sponsor on GitHub](https://github.com/sponsors/blagojevicboban)
- [Donate via PayPal](https://paypal.me/blagojevicboban)

A donation is voluntary. It does not unlock features or buy support. Bug reports and ideas are just as welcome in the issue tracker of this repository.
