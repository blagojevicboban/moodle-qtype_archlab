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
 * Language strings for qtype_archlab, language 'sr_lt'.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['answer_assembly'] = 'Sklopljeno: {$a}';
$string['answer_base'] = 'Odgovor u osnovi {$a}';
$string['answer_decimal'] = 'Odgovor (dekadno)';
$string['answer_diagnosis'] = 'Neispravan deo: {$a}';
$string['answer_flags'] = 'Flegovi sačuvani na steku';
$string['answer_pc'] = 'Programski brojač sačuvan na steku';
$string['answer_program'] = 'Tvoj ARC-8 program';
$string['answer_settings'] = 'Podešavanja: {$a}';
$string['answer_sp'] = 'SP kada rutina krene';
$string['answer_step'] = 'Korak {$a}';
$string['carry'] = 'Fleg prenosa (pozajmice)';
$string['checkaskflags'] = 'Pitaj za sačuvane flegove';
$string['checkaskorder'] = 'Pitaj za redosled koraka';
$string['checkaskpc'] = 'Pitaj za sačuvani programski brojač';
$string['checkasksp'] = 'Pitaj za pokazivač steka';
$string['checkassembly'] = 'Sklapanje';
$string['checkassembly_free'] = 'Slobodno';
$string['checkassembly_guided'] = 'Vođeno';
$string['checkbootable'] = 'Može da se pokrene sa';
$string['checkbootfirst'] = 'Prvo se pokreće sa';
$string['checkbootsfrom'] = 'Računar se pokreće sa';
$string['checkbudget'] = 'Budžet';
$string['checkcase'] = 'Kućište';
$string['checkevents'] = 'Događaji uređaja';
$string['checkevents_note'] = 'Jedan događaj u redu: broj izvršenih instrukcija, pa „button“, „key A“ ili „key #32“ (kod znaka).';
$string['checkfault'] = 'Kvar';
$string['checkflags'] = 'Pitaj i za flegove prenosa i prekoračenja';
$string['checkfrom'] = 'Osnova zadatih brojeva';
$string['checkheader'] = 'ArchLab: provera';
$string['checkmaxbytes'] = 'Najduži program u bajtovima (prazno: bez ograničenja)';
$string['checkmaxsteps'] = 'Najviše koraka za drugi bod (prazno: nema)';
$string['checkmode'] = 'Šta se proverava';
$string['checkmusthave'] = 'Obavezno ima';
$string['checkoverclock'] = 'Procesor može da se ubrzava';
$string['checkports'] = 'Priključci koji moraju da rade';
$string['checkprogram'] = 'Program sa prekidnom rutinom';
$string['checkpurpose'] = 'Namena';
$string['checkpurpose_none'] = 'Nije zadata';
$string['checkrequire'] = 'Šta učenik mora da podesi';
$string['checkrequire_any'] = 'Nije bitno';
$string['checksolution'] = 'Uzorno rešenje';
$string['checkstable'] = 'Računar mora da radi stabilno';
$string['checkstart'] = 'Početna podešavanja (JSON, nije obavezno)';
$string['checkstart_note'] = 'Na primer {"secureBoot": true, "boot": ["disk", "usb", "optical", "network"]}. Ono što izostavite ima podrazumevanu vrednost.';
$string['checksteporder'] = 'Redosled koraka se ocenjuje';
$string['checkstock'] = 'Delovi koje učenik dobija';
$string['checkstock_note'] = 'Po jedna oznaka dela u redu, onoliko redova koliko ima komada. Poznate oznake: {$a}';
$string['checktests'] = 'Testovi';
$string['checktests_note'] = 'Jedan test u redu, na primer „200=2 201=3 keys=ok“: bajtovi memorije postavljeni pre pokretanja, zatim znakovi koji čekaju u tastaturi. „-“ je test koji ništa ne postavlja; bez redova postoji jedan takav test.';
$string['checktimer'] = 'Prekid tajmera na svakih N instrukcija (0: isključen)';
$string['checkto'] = 'Osnova odgovora';
$string['checktype'] = 'Vrsta provere';
$string['checkunsigned'] = 'Sistem nije potpisan na';
$string['checkvalue'] = 'Zadati broj (A)';
$string['checkvalue2'] = 'Drugi broj (B)';
$string['checkvirt'] = 'Procesor podržava virtuelizaciju';
$string['checkwatcha'] = 'Poredi registar A';
$string['checkwatchb'] = 'Poredi registar B';
$string['checkwatchmemory'] = 'Poredi ove memorijske adrese';
$string['checkwatchoutput'] = 'Poredi ono što je ispisano na ekran';
$string['checkwidth'] = 'Širina u bitovima';
$string['checkxmp'] = 'Memorija ima XMP profil';
$string['correctansweris'] = 'Tačan odgovor je: {$a}';
$string['error_asks'] = 'Pitaj bar za jednu stvar.';
$string['error_bios_unsolvable'] = 'Podešavanja ne mogu da ispune zahteve na ovom računaru.';
$string['error_budget'] = 'Upišite iznos, na primer 900 ili 900,50.';
$string['error_eventcount'] = 'Najviše {$a} događaja.';
$string['error_eventline'] = 'Red {$a} nije događaj.';
$string['error_from'] = 'Ova osnova ovde ne može da se koristi.';
$string['error_maxbytes'] = 'Ceo broj od 1 do 256, ili ništa.';
$string['error_maxsteps'] = 'Upišite ceo broj od 1 do 80 ili ostavite prazno.';
$string['error_nohalt'] = 'Uzorno rešenje se ne zaustavlja na svakom testu u zadatoj granici.';
$string['error_nointerrupt'] = 'Program ne prima nijedan prekid: postavi vektor, dozvoli prekide i zadaj tajmer ili događaj.';
$string['error_nothing'] = 'Zahtevajte bar jednu stvar.';
$string['error_solution'] = 'Uzorno rešenje ne može da se asemblira. Javi nastavniku.';
$string['error_start'] = 'Početna podešavanja nisu ispravna.';
$string['error_stockcount'] = 'Zadajte od 1 do {$a} delova.';
$string['error_stockline'] = 'Nema takvog dela: {$a}';
$string['error_testcount'] = 'Najviše {$a} testova.';
$string['error_testline'] = 'Red {$a} nije test.';
$string['error_timer'] = 'Ceo broj od 0 do 255.';
$string['error_to'] = 'Ova osnova ovde ne može da se koristi.';
$string['error_unsolvable'] = 'Od ovih delova ne može da se sklopi ispravan računar za ove zahteve.';
$string['error_value'] = 'Ovo nije broj u izabranoj osnovi koji staje.';
$string['error_value2'] = 'Ovo nije broj u izabranoj osnovi koji staje.';
$string['error_watch'] = 'Izaberi šta se poredi.';
$string['error_watchmemory'] = 'Adrese od 0 do 255, razdvojene zarezima.';
$string['error_width'] = 'Širina mora biti ceo broj od 2 do 32.';
$string['errorline'] = 'Red {$a->line}: {$a->message}';
$string['eventbutton'] = 'Dugme se pritiska posle {$a} instrukcija.';
$string['eventkey'] = 'Taster {$a->key} se pritiska posle {$a->at} instrukcija.';
$string['fault_battery_dead'] = 'Prazna CMOS baterija';
$string['fault_cooler_fan'] = 'Zaustavljen ventilator hladnjaka';
$string['fault_disk_cable'] = 'Neispravan kabl diska';
$string['fault_disk_failing'] = 'Disk koji otkazuje';
$string['fault_gpu_dead'] = 'Mrtva grafička karta';
$string['fault_psu_dead'] = 'Mrtvo napajanje';
$string['fault_psu_weak'] = 'Slabo napajanje (nizak napon 12 V)';
$string['fault_ram_bad'] = 'Neispravna memorija';
$string['maxbytes'] = 'Program sme da zauzme najviše {$a} bajtova.';
$string['mode_add'] = 'A + B u zadatoj širini';
$string['mode_base'] = 'Pretvaranje u drugu osnovu';
$string['mode_signed'] = 'Bitovi u dekadni broj sa znakom';
$string['mode_sub'] = 'A − B u zadatoj širini';
$string['mode_twos'] = 'Broj sa znakom u komplement dvojke';
$string['overflow'] = 'Fleg prekoračenja';
$string['pleaseenteranswer'] = 'Odgovorite na sve delove.';
$string['pluginname'] = 'ArchLab';
$string['pluginname_help'] = 'Pitanja o računarskim sistemima koja se proveravaju na serveru: pretvaranje brojeva i aritmetika, programi za procesor ARC-8 i mehanizam prekida.';
$string['pluginnameadding'] = 'Dodavanje ArchLab pitanja';
$string['pluginnameediting'] = 'Uređivanje ArchLab pitanja';
$string['pluginnamesummary'] = 'Pitanja o računarskim sistemima, proveravaju se na serveru.';
$string['privacy:metadata'] = 'ArchLab tip pitanja ne čuva lične podatke.';
$string['programtoolong'] = 'Program je duži nego što je dozvoljeno.';
$string['testspassed'] = 'Prošli testovi: {$a->right} od {$a->total}.';
$string['timerevery'] = 'Tajmer prekida na svakih {$a} instrukcija.';
$string['type_bios_state'] = 'BIOS podešavanja';
$string['type_build'] = 'Sklapanje računara';
$string['type_convert'] = 'Pretvaranje brojeva i aritmetika';
$string['type_cpu_run'] = 'Napiši ARC-8 program';
$string['type_fault_id'] = 'Pronalaženje kvara';
$string['type_irq_trace'] = 'Mehanizam prekida';
