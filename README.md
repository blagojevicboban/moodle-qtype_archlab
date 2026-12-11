# ArchLab question type (qtype_archlab)

Quiz questions about computer systems, checked on the server by running the same engine as
[filter_archlab](https://github.com/blagojevicboban/moodle-filter_archlab) in PHP.

**Status: 0.6.0 alpha.** Nine checks (`schedule`, `paging` and `fs_perm` are the newest):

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

Needs `filter_archlab`. Moodle 4.5 to 5.3, 64-bit PHP 8.2 or later. Put the plugin in `question/type/archlab`.

License: GNU GPL v3 or later.
