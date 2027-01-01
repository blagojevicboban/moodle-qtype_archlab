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

$string['aihints'] = 'Lab Tutor nagoveštaji';
$string['aihints_desc'] = 'Dozvoli učenicima da traže postepene nagoveštaje od Lab Tutora na ovom pitanju';
$string['aihints_help'] = 'Kada je uključeno i opcioni plugin Lab Tutor (local_labtutor) je aktivan na sajtu, učenici mogu tražiti postepene nagoveštaje bez gotovog rešenja.';
$string['answer_access'] = 'Dozvoljeno?';
$string['answer_assembly'] = 'Sklopljeno: {$a}';
$string['answer_base'] = 'Odgovor u osnovi {$a}';
$string['answer_decimal'] = 'Odgovor (dekadno)';
$string['answer_diagnosis'] = 'Neispravan deo: {$a}';
$string['answer_faults'] = 'Broj promašaja stranica';
$string['answer_flags'] = 'Flegovi sačuvani na steku';
$string['answer_frames'] = 'Stranice u okvirima na kraju (prvo okvir 1, - za prazan)';
$string['answer_hits'] = 'Broj pogodaka keša';
$string['answer_mode'] = 'Mod datoteke posle naredbi (tri oktalne cifre)';
$string['answer_order'] = 'Redosled izvršavanja procesa (imena odvojena zarezima)';
$string['answer_pc'] = 'Programski brojač sačuvan na steku';
$string['answer_physical'] = 'Fizička adresa (decimalno, 0x heksadecimalno ili reč fault)';
$string['answer_program'] = 'Tvoj ARC-8 program';
$string['answer_report'] = 'Obrazloženje: {$a}';
$string['answer_settings'] = 'Podešavanja: {$a}';
$string['answer_sp'] = 'SP kada rutina krene';
$string['answer_step'] = 'Korak {$a}';
$string['answer_turn'] = 'Ukupno vreme obrta';
$string['answer_wait'] = 'Ukupno vreme čekanja';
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
$string['checkreport'] = 'Traži obrazloženje (čita ga nastavnik; ne ocenjuje se automatski)';
$string['checkrequire'] = 'Šta učenik mora da podesi';
$string['checkrequire_any'] = 'Nije bitno';
$string['checksetup'] = 'Delovi koji su već ugrađeni';
$string['checksetup_note'] = 'Po jedan u redu kao deo@mesto, za zadatak „nađi grešku“; prazno ako se kreće od nule.';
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
$string['computer_laptop'] = 'Laptop na bateriji (4 GB, UEFI, disk 256 GB)';
$string['computer_netbook'] = 'Netbook (1 GB, 32-bitni, disk 32 GB)';
$string['computer_new'] = 'Nov računar (8 GB, UEFI, TPM, prazan disk 500 GB)';
$string['computer_office'] = 'Kancelarijski računar sa OS-W 10 i podacima, i prazan drugi disk';
$string['computer_old'] = 'Stari računar (4 GB, legacy, bez TPM, disk 160 GB MBR)';
$string['correctansweris'] = 'Tačan odgovor je: {$a}';
$string['error_alreadymet'] = 'Sve tvrdnje važe i pre nego što učenik bilo šta uradi.';
$string['error_asks'] = 'Pitaj bar za jednu stvar.';
$string['error_assertion'] = 'Red {$a} nije poznata tvrdnja.';
$string['error_bios_unsolvable'] = 'Podešavanja ne mogu da ispune zahteve na ovom računaru.';
$string['error_budget'] = 'Upišite iznos, na primer 900 ili 900,50.';
$string['error_checkcount'] = 'Zadaj od 1 do {$a} tvrdnji.';
$string['error_command'] = 'Red {$a->line} je odbijen: {$a->reason}';
$string['error_commandcount'] = 'Zadaj od 1 do {$a} komandi.';
$string['error_eventcount'] = 'Najviše {$a} događaja.';
$string['error_eventline'] = 'Red {$a} nije događaj.';
$string['error_from'] = 'Ova osnova ovde ne može da se koristi.';
$string['error_fspath'] = 'Datoteke o kojoj se pita nema na spisku.';
$string['error_fsuser'] = 'Korisnika nema na spisku korisnika.';
$string['error_maxbytes'] = 'Ceo broj od 1 do 256, ili ništa.';
$string['error_maxsteps'] = 'Upišite ceo broj od 1 do 80 ili ostavite prazno.';
$string['error_nohalt'] = 'Uzorno rešenje se ne zaustavlja na svakom testu u zadatoj granici.';
$string['error_nointerrupt'] = 'Program ne prima nijedan prekid: postavi vektor, dozvoli prekide i zadaj tajmer ili događaj.';
$string['error_nothing'] = 'Zahtevajte bar jednu stvar.';
$string['error_scene_fs'] = 'Datoteke nisu ispravne: proverite putanje, imena, modove i naredbe.';
$string['error_scene_memory'] = 'Ove vrednosti nisu prihvatljive: proverite opsege, stepene dvojke i spiskove.';
$string['error_scene_sched'] = 'Procesi nisu ispravni: od 1 do 8 redova, sva imena različita, dolazak od 0 do 100, trajanje od 1 do 30, prioritet od 0 do 9, kvantum od 1 do 10.';
$string['error_setup'] = 'Neki od ovih delova ne mogu da se ugrade, ili dva reda navode isto mesto.';
$string['error_setupright'] = 'Sa ovim delovima računar je već ispravan.';
$string['error_solution'] = 'Uzorno rešenje ne može da se asemblira. Javi nastavniku.';
$string['error_start'] = 'Početna podešavanja nisu ispravna.';
$string['error_stockcount'] = 'Zadajte od 1 do {$a} delova.';
$string['error_stockline'] = 'Nema takvog dela: {$a}';
$string['error_testcount'] = 'Najviše {$a} testova.';
$string['error_testline'] = 'Red {$a} nije test.';
$string['error_timer'] = 'Ceo broj od 0 do 255.';
$string['error_to'] = 'Ova osnova ovde ne može da se koristi.';
$string['error_toomanylines'] = 'Najviše {$a} redova.';
$string['error_unmet'] = 'Rešenje ne ispunjava tvrdnju iz reda {$a}.';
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
$string['fsaccess'] = 'Pristup';
$string['fsaskaccess'] = 'Pitaj sme li korisnik nešto da uradi';
$string['fsaskmode'] = 'Pitaj mod posle naredbi';
$string['fsnodes'] = 'Datoteke';
$string['fsnodes_note'] = 'Jedna u redu: putanja, f ili d, vlasnik, grupa, mod (tri oktalne cifre). Na primer /srv/a.txt f ana staff 640.';
$string['fsops'] = 'Naredbe';
$string['fsops_note'] = 'chmod putanja mod (oktalno ili oblik kao u+x,g-w) ili chown putanja vlasnik grupa, sa crticom za ono što ostaje.';
$string['fspath'] = 'Datoteka o kojoj se pita';
$string['fsuser'] = 'Korisnik';
$string['fsusers'] = 'Korisnici';
$string['fsusers_note'] = 'Jedan u redu: ime, dvotačka i grupe. Na primer marko: dev staff. Korisnik root može da se izostavi.';
$string['loadpreset'] = 'Učitaj gotovu vežbu';
$string['machinechecks'] = 'Šta na kraju mora da važi';
$string['machinechecks_note'] = 'Jedna tvrdnja u redu; svaka nosi jednak deo ocene. Na primer: installed osw_11, table d1 gpt, user osw_11 ana, minlength osw_11 8, kept data.';
$string['machinecomputer'] = 'Računar';
$string['machinesetup'] = 'Komande izvršene pre nego što učenik počne';
$string['machinesetup_note'] = 'Neobavezno, jedna u redu, na primer da se krene od instaliranog sistema. Komande su opisane u dokumentaciji dodatka filter_archlab (docs/SEMANTICS.md).';
$string['machineshow'] = 'Prikaži tvrdnje učeniku';
$string['machinesolution'] = 'Jedno tačno rešenje';
$string['machinesolution_note'] = 'Jedna komanda u redu, na primer fw bootfirst usb, boot usb osw_11, table d1 gpt. Mora da ispuni sve tvrdnje; učenik ga ne dobija.';
$string['maxbytes'] = 'Program sme da zauzme najviše {$a} bajtova.';
$string['mode_add'] = 'A + B u zadatoj širini';
$string['mode_base'] = 'Pretvaranje u drugu osnovu';
$string['mode_signed'] = 'Bitovi u dekadni broj sa znakom';
$string['mode_sub'] = 'A − B u zadatoj širini';
$string['mode_twos'] = 'Broj sa znakom u komplement dvojke';
$string['overflow'] = 'Fleg prekoračenja';
$string['pageaddress'] = 'Logička adresa';
$string['pagealgo'] = 'Pravilo zamene';
$string['pageblock'] = 'Veličina bloka u adresama (stepen dvojke)';
$string['pageframes'] = 'Broj okvira (od 1 do 8)';
$string['pagelines'] = 'Linije keša (stepen dvojke)';
$string['pagelist'] = 'Korišćene stranice ili pročitane adrese, odvojene razmakom';
$string['pagesize'] = 'Veličina stranice u bajtovima (stepen dvojke, od 16 do 4096)';
$string['pagetable'] = 'Okvir svake stranice, crtica ako nije u memoriji';
$string['pagetool'] = 'Šta se pita';
$string['pageways'] = 'Linija u skupu (1 je direktno preslikavanje)';
$string['pleaseenteranswer'] = 'Odgovorite na sve delove.';
$string['pluginname'] = 'ArchLab';
$string['pluginname_help'] = 'Pitanja o računarskim sistemima koja se proveravaju na serveru: pretvaranje brojeva i aritmetika, programi za procesor ARC-8, prekidi, sklapanje računara, BIOS, traženje kvara, raspoređivanje procesa, zamena stranica, keš i dozvole nad datotekama.';
$string['pluginnameadding'] = 'Dodavanje ArchLab pitanja';
$string['pluginnameediting'] = 'Uređivanje ArchLab pitanja';
$string['pluginnamesummary'] = 'Pitanja o računarskim sistemima, proveravaju se na serveru.';
$string['presettools'] = 'Kreni od gotove vežbe';
$string['privacy:metadata'] = 'ArchLab tip pitanja ne čuva lične podatke.';
$string['programtoolong'] = 'Program je duži nego što je dozvoljeno.';
$string['report'] = 'Obrazložite šta ste uradili i zašto';
$string['report_model'] = '(vaše obrazloženje, čita ga nastavnik)';
$string['sched_note'] = 'Vreme se računa u celim jedinicama. Vreme čekanja je završetak minus dolazak minus trajanje, a vreme obrta je završetak minus dolazak. Kod izjednačenja prednost ima proces koji je ranije na spisku. Kada procesor miruje, ne upisujte ga u redosled.';
$string['sched_quantum'] = 'Kvantum vremena je {$a}.';
$string['sched_statement'] = 'Procesi se raspoređuju po pravilu: {$a->algo}. {$a->quantum}';
$string['schedalgo'] = 'Pravilo';
$string['schedaskorder'] = 'Pitaj redosled izvršavanja';
$string['schedaskturn'] = 'Pitaj ukupno vreme obrta';
$string['schedaskwait'] = 'Pitaj ukupno vreme čekanja';
$string['schedprocs'] = 'Procesi';
$string['schedprocs_note'] = 'Jedan proces u redu: ime, dolazak, trajanje i prioritet. Prioritet nije obavezan, manji broj ide prvi. Najviše 8 procesa; imena su mala slova, cifre i donja crta.';
$string['schedquantum'] = 'Kvantum vremena (kružno raspoređivanje)';
$string['stmt_access'] = 'Može li {$a->user} da koristi pristup {$a->access} nad {$a->path}?';
$string['stmt_cache'] = 'Keš ima {$a->lines} linija u skupovima od {$a->ways}, blokovi su od {$a->block} adresa, pravilo {$a->algo}. Na početku je prazan. Pročitane adrese: {$a->list}.';
$string['stmt_commands'] = 'Ove naredbe se izvršavaju redom:';
$string['stmt_mode'] = 'Koji je mod datoteke {$a} posle naredbi?';
$string['stmt_paging'] = 'Pravilo: {$a->algo}. Okvira: {$a->frames}, na početku su prazni. Stranice se koriste ovim redom: {$a->refs}.';
$string['stmt_translate'] = 'Veličina stranice je {$a->size} bajtova. Okvir svake stranice, prvo stranica 0, crtica ako stranica nije u memoriji: {$a->table}. Logička adresa: {$a->address}.';
$string['testspassed'] = 'Prošli testovi: {$a->right} od {$a->total}.';
$string['timerevery'] = 'Tajmer prekida na svakih {$a} instrukcija.';
$string['tryscenario'] = 'Isprobaj scenario';
$string['type_bios_state'] = 'BIOS podešavanja';
$string['type_build'] = 'Sklapanje računara';
$string['type_convert'] = 'Pretvaranje brojeva i aritmetika';
$string['type_cpu_run'] = 'Napiši ARC-8 program';
$string['type_fault_id'] = 'Pronalaženje kvara';
$string['type_fs_perm'] = 'Dozvole nad datotekama';
$string['type_irq_trace'] = 'Mehanizam prekida';
$string['type_machine_state'] = 'Instalacija i konfiguracija operativnog sistema';
$string['type_paging'] = 'Memorija: stranice i keš';
$string['type_schedule'] = 'Raspoređivanje procesa';
