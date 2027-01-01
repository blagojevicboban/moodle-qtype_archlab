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
 * Strings for component 'qtype_archlab', language 'de'.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Lab-Tutor-Hinweise';
$string['aihints_desc'] = 'Lernenden erlauben, bei dieser Frage schrittweise Hinweise vom Lab Tutor anzufordern';
$string['aihints_help'] = 'Wenn aktiviert und das optionale Plugin Lab Tutor (local_labtutor) auf der Website aktiv ist, können Lernende schrittweise Hinweise anfordern, ohne die Lösung zu sehen.';
$string['answer_access'] = 'Erlaubt?';
$string['answer_assembly'] = 'Zusammengestellt: {$a}';
$string['answer_base'] = 'Antwort zur Basis {$a}';
$string['answer_decimal'] = 'Antwort (dezimal)';
$string['answer_diagnosis'] = 'Das defekte Bauteil: {$a}';
$string['answer_faults'] = 'Anzahl der Seitenfehler';
$string['answer_flags'] = 'Auf dem Stack gesicherte Flags';
$string['answer_frames'] = 'Seiten in den Rahmen am Ende (Rahmen 1 zuerst, - für leer)';
$string['answer_hits'] = 'Anzahl der Cache-Treffer';
$string['answer_mode'] = 'Dateimodus danach (drei Oktalziffern)';
$string['answer_order'] = 'Ausführungsreihenfolge der Prozesse (Namen durch Kommas getrennt)';
$string['answer_pc'] = 'Auf dem Stack gesicherter Programmzähler';
$string['answer_physical'] = 'Physische Adresse (dezimal, 0x hexadezimal oder das Wort fault)';
$string['answer_program'] = 'Ihr ARC-8-Programm';
$string['answer_report'] = 'Erklärung: {$a}';
$string['answer_settings'] = 'Einstellungen: {$a}';
$string['answer_sp'] = 'SP beim Start des Handlers';
$string['answer_step'] = 'Schritt {$a}';
$string['answer_turn'] = 'Gesamte Durchlaufzeit';
$string['answer_wait'] = 'Gesamte Wartezeit';
$string['carry'] = 'Übertragsflag (Carry/Borrow)';
$string['checkaskflags'] = 'Gesicherte Flags abfragen';
$string['checkaskorder'] = 'Reihenfolge der Schritte abfragen';
$string['checkaskpc'] = 'Gesicherten Programmzähler abfragen';
$string['checkasksp'] = 'Stackpointer abfragen';
$string['checkassembly'] = 'Zusammenbau';
$string['checkassembly_free'] = 'Frei';
$string['checkassembly_guided'] = 'Geführt';
$string['checkbootable'] = 'Kann starten von';
$string['checkbootfirst'] = 'Zuerst starten von';
$string['checkbootsfrom'] = 'Der Computer startet von';
$string['checkbudget'] = 'Budget';
$string['checkcase'] = 'Gehäuse';
$string['checkevents'] = 'Geräteereignisse';
$string['checkevents_note'] = 'Ein Ereignis pro Zeile: Anzahl ausgeführter Befehle, dann "button", "key A" oder "key #32" (Zeichencode).';
$string['checkfault'] = 'Der Fehler';
$string['checkflags'] = 'Auch Carry- und Overflow-Flag abfragen';
$string['checkfrom'] = 'Basis der gegebenen Zahl(en)';
$string['checkheader'] = 'ArchLab: Prüfung';
$string['checkmaxbytes'] = 'Maximale Programmlänge in Bytes (leer: kein Limit)';
$string['checkmaxsteps'] = 'Maximale Schritte für den zweiten Punkt (leer: keine)';
$string['checkmode'] = 'Was wird geprüft';
$string['checkmusthave'] = 'Muss enthalten';
$string['checkoverclock'] = 'Der Prozessor kann übertaktet werden';
$string['checkports'] = 'Anschlüsse, die funktionieren müssen';
$string['checkprogram'] = 'Programm mit Interrupt-Handler';
$string['checkpurpose'] = 'Verwendungszweck';
$string['checkpurpose_none'] = 'Nicht angegeben';
$string['checkreport'] = 'Nach einer Erklärung fragen (wird von der Lehrkraft gelesen, nicht automatisch bewertet)';
$string['checkrequire'] = 'Was Lernende einstellen müssen';
$string['checkrequire_any'] = 'Egal';
$string['checksetup'] = 'Bereits verbaute Teile';
$string['checksetup_note'] = 'Eines pro Zeile als teil@platz, für eine Fehlersuche; leer lassen, um ohne Teile zu beginnen.';
$string['checksolution'] = 'Musterlösung';
$string['checkstable'] = 'Der Computer muss stabil laufen';
$string['checkstart'] = 'Starteinstellungen (JSON, optional)';
$string['checkstart_note'] = 'Zum Beispiel {"secureBoot": true, "boot": ["disk", "usb", "optical", "network"]}. Ausgelassene Werte behalten ihren Standard.';
$string['checksteporder'] = 'Die Reihenfolge der Schritte wird bewertet';
$string['checkstock'] = 'Teile, die Lernende erhalten';
$string['checkstock_note'] = 'Eine Teil-ID pro Zeile, so viele Zeilen wie Stücke. Bekannte IDs: {$a}';
$string['checktests'] = 'Tests';
$string['checktests_note'] = 'Ein Test pro Zeile, z. B. "200=2 201=3 keys=ok": vor dem Start gesetzte Speicherbytes, dann die wartenden Tastaturzeichen. "-" ist ein Test ohne Vorgaben; ohne Zeilen wird ein solcher Test ausgeführt.';
$string['checktimer'] = 'Timer-Interrupt alle N Befehle (0: aus)';
$string['checkto'] = 'Basis der Antwort';
$string['checktype'] = 'Prüfungsart';
$string['checkunsigned'] = 'Das System ist nicht signiert';
$string['checkvalue'] = 'Gegebene Zahl (A)';
$string['checkvalue2'] = 'Zweite Zahl (B)';
$string['checkvirt'] = 'Der Prozessor unterstützt Virtualisierung';
$string['checkwatcha'] = 'Register A vergleichen';
$string['checkwatchb'] = 'Register B vergleichen';
$string['checkwatchmemory'] = 'Diese Speicheradressen vergleichen';
$string['checkwatchoutput'] = 'Bildschirmausgabe vergleichen';
$string['checkwidth'] = 'Breite in Bits';
$string['checkxmp'] = 'Der Arbeitsspeicher hat ein XMP-Profil';
$string['computer_laptop'] = 'Laptop im Akkubetrieb (4 GB, UEFI, 256-GB-Festplatte)';
$string['computer_netbook'] = 'Netbook (1 GB, 32-Bit, 32-GB-Festplatte)';
$string['computer_new'] = 'Neuer Computer (8 GB, UEFI, TPM, leere 500-GB-Festplatte)';
$string['computer_office'] = 'Bürocomputer mit OS-W 10 und Daten sowie leerer zweiter Festplatte';
$string['computer_old'] = 'Alter Computer (4 GB, Legacy, kein TPM, 160-GB-MBR-Festplatte)';
$string['correctansweris'] = 'Die richtige Antwort ist: {$a}';
$string['error_alreadymet'] = 'Jede Zusicherung ist bereits erfüllt, bevor Lernende etwas tun.';
$string['error_asks'] = 'Fragen Sie mindestens eine Sache ab.';
$string['error_assertion'] = 'Zeile {$a} ist keine bekannte Zusicherung.';
$string['error_bios_unsolvable'] = 'Diese Einstellungen können die Anforderungen auf diesem Computer nicht erfüllen.';
$string['error_budget'] = 'Geben Sie einen Betrag ein, z. B. 900 oder 900.50.';
$string['error_checkcount'] = 'Geben Sie 1 bis {$a} Zusicherungen an.';
$string['error_command'] = 'Zeile {$a->line} abgelehnt: {$a->reason}';
$string['error_commandcount'] = 'Geben Sie 1 bis {$a} Befehle an.';
$string['error_eventcount'] = 'Höchstens {$a} Ereignisse.';
$string['error_eventline'] = 'Zeile {$a} ist kein Ereignis.';
$string['error_from'] = 'Diese Basis kann hier nicht verwendet werden.';
$string['error_fspath'] = 'Die abgefragte Datei steht nicht in der Liste.';
$string['error_fsuser'] = 'Der Benutzer steht nicht in der Benutzerliste.';
$string['error_maxbytes'] = 'Eine ganze Zahl von 1 bis 256, oder leer.';
$string['error_maxsteps'] = 'Geben Sie eine ganze Zahl von 1 bis 80 ein oder lassen Sie das Feld leer.';
$string['error_nohalt'] = 'Die Musterlösung hält nicht bei jedem Test innerhalb des Limits an.';
$string['error_nointerrupt'] = 'Das Programm erhält keinen Interrupt: Setzen Sie den Vektor, aktivieren Sie Interrupts und geben Sie einen Timer oder ein Ereignis an.';
$string['error_nothing'] = 'Fordern Sie mindestens eine Bedingung.';
$string['error_scene_fs'] = 'Die Dateien sind nicht korrekt: Prüfen Sie Pfade, Namen, Modi und Befehle.';
$string['error_scene_memory'] = 'Diese Werte sind unzulässig: Prüfen Sie Bereiche, Zweierpotenzen und Listen.';
$string['error_scene_sched'] = 'Die Prozesse sind nicht korrekt: 1 bis 8 Zeilen, eindeutige Namen, Ankunft 0 bis 100, Dauer 1 bis 30, Priorität 0 bis 9, Quantum 1 bis 10.';
$string['error_setup'] = 'Einige dieser Teile passen nicht hinein oder zwei Zeilen nennen denselben Platz.';
$string['error_setupright'] = 'Mit diesen Teilen ist der Computer bereits fehlerfrei.';
$string['error_solution'] = 'Die Musterlösung kann nicht assembliert werden. Informieren Sie Ihre Lehrkraft.';
$string['error_start'] = 'Die Starteinstellungen sind nicht korrekt.';
$string['error_stockcount'] = 'Geben Sie 1 bis {$a} Teile an.';
$string['error_stockline'] = 'Ein solches Teil gibt es nicht: {$a}';
$string['error_testcount'] = 'Höchstens {$a} Tests.';
$string['error_testline'] = 'Zeile {$a} ist kein Test.';
$string['error_timer'] = 'Eine ganze Zahl von 0 bis 255.';
$string['error_to'] = 'Diese Basis kann hier nicht verwendet werden.';
$string['error_toomanylines'] = 'Höchstens {$a} Zeilen.';
$string['error_unmet'] = 'Die Lösung erfüllt die Zusicherung in Zeile {$a} nicht.';
$string['error_unsolvable'] = 'Aus diesen Teilen lässt sich kein passender Computer für diese Anforderungen bauen.';
$string['error_value'] = 'Dies ist keine passende Zahl in der gewählten Basis.';
$string['error_value2'] = 'Dies ist keine passende Zahl in der gewählten Basis.';
$string['error_watch'] = 'Wählen Sie etwas zum Vergleichen aus.';
$string['error_watchmemory'] = 'Adressen von 0 bis 255, durch Kommas getrennt.';
$string['error_width'] = 'Die Breite muss eine ganze Zahl von 2 bis 32 sein.';
$string['errorline'] = 'Zeile {$a->line}: {$a->message}';
$string['eventbutton'] = 'Die Taste wird nach {$a} Befehlen gedrückt.';
$string['eventkey'] = 'Die Taste {$a->key} wird nach {$a->at} Befehlen gedrückt.';
$string['fault_battery_dead'] = 'Leere CMOS-Batterie';
$string['fault_cooler_fan'] = 'Stehender Lüfter';
$string['fault_disk_cable'] = 'Defektes Festplattenkabel';
$string['fault_disk_failing'] = 'Ausfallende Festplatte';
$string['fault_gpu_dead'] = 'Defekte Grafikkarte';
$string['fault_psu_dead'] = 'Defektes Netzteil';
$string['fault_psu_weak'] = 'Schwaches Netzteil (niedrige 12 V)';
$string['fault_ram_bad'] = 'Defekter Arbeitsspeicher';
$string['fsaccess'] = 'Zugriff';
$string['fsaskaccess'] = 'Abfragen, ob ein Benutzer etwas tun darf';
$string['fsaskmode'] = 'Modus danach abfragen';
$string['fsnodes'] = 'Dateien';
$string['fsnodes_note'] = 'Eine pro Zeile: Pfad, f oder d, Eigentümer, Gruppe, Modus (drei Oktalziffern). Beispiel: /srv/a.txt f ana staff 640.';
$string['fsops'] = 'Befehle';
$string['fsops_note'] = 'chmod Pfad Modus (oktal oder z. B. u+x,g-w) oder chown Pfad Eigentümer Gruppe, mit Bindestrich für Unverändertes.';
$string['fspath'] = 'Abgefragte Datei';
$string['fsuser'] = 'Benutzer';
$string['fsusers'] = 'Benutzer';
$string['fsusers_note'] = 'Einer pro Zeile: Name, Doppelpunkt und Gruppen. Beispiel: marko: dev staff. root kann weggelassen werden.';
$string['loadpreset'] = 'Vorlage laden';
$string['machinechecks'] = 'Was am Ende wahr sein muss';
$string['machinechecks_note'] = 'Eine Zusicherung pro Zeile; jede zählt gleich viel. Beispiel: installed osw_11, table d1 gpt, user osw_11 ana, minlength osw_11 8, kept data.';
$string['machinecomputer'] = 'Computer';
$string['machinesetup'] = 'Befehle vor Beginn der Lernenden';
$string['machinesetup_note'] = 'Optional, einer pro Zeile, z. B. um mit einem installierten System zu starten. Die Befehle stehen in der Dokumentation von filter_archlab (docs/SEMANTICS.md).';
$string['machineshow'] = 'Zusicherungen den Lernenden anzeigen';
$string['machinesolution'] = 'Eine richtige Lösung';
$string['machinesolution_note'] = 'Ein Befehl pro Zeile, z. B. fw bootfirst usb, boot usb osw_11, table d1 gpt. Sie muss jede Zusicherung erfüllen; Lernende erhalten sie nie.';
$string['maxbytes'] = 'Das Programm darf höchstens {$a} Bytes groß sein.';
$string['mode_add'] = 'A + B in gegebener Breite';
$string['mode_base'] = 'Umwandlung in eine andere Basis';
$string['mode_signed'] = 'Bits in eine vorzeichenbehaftete Dezimalzahl';
$string['mode_sub'] = 'A − B in gegebener Breite';
$string['mode_twos'] = 'Vorzeichenbehaftete Zahl ins Zweierkomplement';
$string['overflow'] = 'Überlaufflag (Overflow)';
$string['pageaddress'] = 'Logische Adresse';
$string['pagealgo'] = 'Ersetzungsstrategie';
$string['pageblock'] = 'Blockgröße in Adressen (Zweierpotenz)';
$string['pageframes'] = 'Anzahl der Rahmen (1 bis 8)';
$string['pagelines'] = 'Cache-Zeilen (Zweierpotenz)';
$string['pagelist'] = 'Verwendete Seiten oder gelesene Adressen, durch Leerzeichen getrennt';
$string['pagesize'] = 'Seitengröße in Bytes (Zweierpotenz, 16 bis 4096)';
$string['pagetable'] = 'Rahmen jeder Seite, Bindestrich falls nicht im Speicher';
$string['pagetool'] = 'Was wird gefragt';
$string['pageways'] = 'Zeilen pro Satz (1 = direkt abgebildet)';
$string['pleaseenteranswer'] = 'Bitte beantworten Sie jeden Teil.';
$string['pluginname'] = 'ArchLab';
$string['pluginname_help'] = 'Serverseitig geprüfte Fragen zu Computersystemen: Zahlendarstellung und Arithmetik, Programme für den ARC-8-Prozessor, Interrupts, PC-Zusammenbau, BIOS, Fehlersuche, Prozess-Scheduling, Seitenersetzung, Caches und Dateiberechtigungen.';
$string['pluginnameadding'] = 'ArchLab-Frage hinzufügen';
$string['pluginnameediting'] = 'ArchLab-Frage bearbeiten';
$string['pluginnamesummary'] = 'Serverseitig geprüfte Fragen zu Computersystemen.';
$string['presettools'] = 'Mit Vorlage beginnen';
$string['privacy:metadata'] = 'Der Fragetyp ArchLab speichert keine personenbezogenen Daten.';
$string['programtoolong'] = 'Das Programm ist länger als erlaubt.';
$string['report'] = 'Erklären Sie, was Sie getan haben und warum';
$string['report_model'] = '(Ihre Erklärung, von der Lehrkraft gelesen)';
$string['sched_note'] = 'Die Zeit wird in ganzen Einheiten gezählt. Wartezeit ist Ende minus Ankunft minus Dauer, Durchlaufzeit ist Ende minus Ankunft. Bei Gleichstand gewinnt der Prozess, der zuerst in der Liste steht. Leerlauf des Prozessors wird nicht in die Reihenfolge aufgenommen.';
$string['sched_quantum'] = 'Das Zeitquantum beträgt {$a}.';
$string['sched_statement'] = 'Prozesse werden nach dieser Regel geplant: {$a->algo}. {$a->quantum}';
$string['schedalgo'] = 'Regel';
$string['schedaskorder'] = 'Ausführungsreihenfolge abfragen';
$string['schedaskturn'] = 'Gesamte Durchlaufzeit abfragen';
$string['schedaskwait'] = 'Gesamte Wartezeit abfragen';
$string['schedprocs'] = 'Prozesse';
$string['schedprocs_note'] = 'Ein Prozess pro Zeile: Name, Ankunft, Dauer und Priorität. Priorität ist optional, kleinere Zahl läuft zuerst. Höchstens 8 Prozesse; Namen bestehen aus Kleinbuchstaben, Ziffern und Unterstrichen.';
$string['schedquantum'] = 'Zeitquantum (Round Robin)';
$string['stmt_access'] = 'Darf {$a->user} den Zugriff {$a->access} auf {$a->path} ausführen?';
$string['stmt_cache'] = 'Ein Cache mit {$a->lines} Zeilen in Sätzen zu {$a->ways}, Blöcke mit {$a->block} Adressen, Regel {$a->algo}. Am Anfang leer. Gelesene Adressen: {$a->list}.';
$string['stmt_commands'] = 'Diese Befehle werden der Reihe nach ausgeführt:';
$string['stmt_mode'] = 'Welchen Modus hat {$a} danach?';
$string['stmt_paging'] = 'Regel: {$a->algo}. {$a->frames} Rahmen, am Anfang leer. Seiten werden in dieser Reihenfolge verwendet: {$a->refs}.';
$string['stmt_translate'] = 'Die Seitengröße beträgt {$a->size} Bytes. Rahmen jeder Seite (Seite 0 zuerst, Bindestrich falls nicht im Speicher): {$a->table}. Logische Adresse: {$a->address}.';
$string['testspassed'] = 'Bestandene Tests: {$a->right} von {$a->total}.';
$string['timerevery'] = 'Der Timer unterbricht alle {$a} Befehle.';
$string['tryscenario'] = 'Szenario testen';
$string['type_bios_state'] = 'BIOS-Konfiguration';
$string['type_build'] = 'Computer-Zusammenbau';
$string['type_convert'] = 'Zahlendarstellung und Arithmetik';
$string['type_cpu_run'] = 'ARC-8-Programm schreiben';
$string['type_fault_id'] = 'Fehlersuche';
$string['type_fs_perm'] = 'Dateiberechtigungen';
$string['type_irq_trace'] = 'Interrupt-Mechanismus';
$string['type_machine_state'] = 'Installation und Konfiguration eines Betriebssystems';
$string['type_paging'] = 'Speicher: Seiten und Cache';
$string['type_schedule'] = 'Prozess-Scheduling';
