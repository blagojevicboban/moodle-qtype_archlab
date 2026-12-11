# ArchLab question type (qtype_archlab)

Quiz questions about computer systems, checked on the server by running the same engine as
[filter_archlab](https://github.com/blagojevicboban/moodle-filter_archlab) in PHP.

**Status: 0.2.0 alpha.** One check, `convert`: conversion between the bases 2, 8, 10 and 16; a signed number to two's
complement and back; addition and subtraction in a width of 2 to 32 bits, optionally with the carry and overflow flags
as parts of the mark. The teacher gives the numbers and the server computes the answer.

Needs `filter_archlab`. Moodle 4.5 to 5.3, 64-bit PHP 8.2 or later. Put the plugin in `question/type/archlab`.

License: GNU GPL v3 or later.
