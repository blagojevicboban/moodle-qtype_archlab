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
 * Strings for component 'qtype_archlab', language 'it'.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Suggerimenti Lab Tutor';
$string['aihints_desc'] = 'Consenti agli studenti di chiedere suggerimenti progressivi a Lab Tutor per questa domanda';
$string['aihints_help'] = 'Quando è attivo e il plugin facoltativo Lab Tutor (local_labtutor) è abilitato sul sito, gli studenti possono chiedere suggerimenti progressivi senza vedere la soluzione.';
$string['answer_access'] = 'Consentito?';
$string['answer_assembly'] = 'Assemblato: {$a}';
$string['answer_base'] = 'Risposta in base {$a}';
$string['answer_decimal'] = 'Risposta (decimale)';
$string['answer_diagnosis'] = 'Il componente guasto: {$a}';
$string['answer_faults'] = 'Numero di page fault';
$string['answer_flags'] = 'Flag salvati sullo stack';
$string['answer_frames'] = 'Pagine nei frame alla fine (frame 1 per primo, - per vuoto)';
$string['answer_hits'] = 'Numero di cache hit';
$string['answer_mode'] = 'Permessi del file dopo (tre cifre ottali)';
$string['answer_order'] = 'Ordine di esecuzione dei processi (nomi separati da virgole)';
$string['answer_pc'] = 'Program counter salvato sullo stack';
$string['answer_physical'] = 'Indirizzo fisico (decimale, 0x esadecimale o la parola fault)';
$string['answer_program'] = 'Il tuo programma ARC-8';
$string['answer_report'] = 'Spiegazione: {$a}';
$string['answer_settings'] = 'Impostazioni: {$a}';
$string['answer_sp'] = 'SP all\'avvio del gestore';
$string['answer_step'] = 'Passo {$a}';
$string['answer_turn'] = 'Tempo di completamento totale';
$string['answer_wait'] = 'Tempo di attesa totale';
$string['carry'] = 'Flag di riporto (carry/borrow)';
$string['checkaskflags'] = 'Chiedi i flag salvati';
$string['checkaskorder'] = 'Chiedi l\'ordine dei passi';
$string['checkaskpc'] = 'Chiedi il program counter salvato';
$string['checkasksp'] = 'Chiedi lo stack pointer';
$string['checkassembly'] = 'Assemblaggio';
$string['checkassembly_free'] = 'Libero';
$string['checkassembly_guided'] = 'Guidato';
$string['checkbootable'] = 'Può avviarsi da';
$string['checkbootfirst'] = 'Primo dispositivo di avvio';
$string['checkbootsfrom'] = 'Il computer si avvia da';
$string['checkbudget'] = 'Budget';
$string['checkcase'] = 'Case';
$string['checkevents'] = 'Eventi dei dispositivi';
$string['checkevents_note'] = 'Un evento per riga: numero di istruzioni eseguite, poi "button", "key A" o "key #32" (codice del carattere).';
$string['checkfault'] = 'Il guasto';
$string['checkflags'] = 'Chiedi anche i flag carry e overflow';
$string['checkfrom'] = 'Base dei numeri dati';
$string['checkheader'] = 'ArchLab: controllo';
$string['checkmaxbytes'] = 'Lunghezza massima del programma in byte (vuoto: nessun limite)';
$string['checkmaxsteps'] = 'Massimo di passi per il secondo punteggio (vuoto: nessuno)';
$string['checkmode'] = 'Cosa viene controllato';
$string['checkmusthave'] = 'Deve avere';
$string['checkoverclock'] = 'Il processore può essere overcloccato';
$string['checkports'] = 'Porte che devono funzionare';
$string['checkprogram'] = 'Programma con gestore di interrupt';
$string['checkpurpose'] = 'Scopo';
$string['checkpurpose_none'] = 'Non indicato';
$string['checkreport'] = 'Chiedi una spiegazione (letta dal docente; non valutata automaticamente)';
$string['checkrequire'] = 'Cosa deve impostare lo studente';
$string['checkrequire_any'] = 'Non importa';
$string['checksetup'] = 'Componenti già inseriti';
$string['checksetup_note'] = 'Uno per riga come parte@posto, per un esercizio di diagnosi; lascia vuoto per iniziare senza nulla.';
$string['checksolution'] = 'Soluzione modello';
$string['checkstable'] = 'Il computer deve funzionare in modo stabile';
$string['checkstart'] = 'Impostazioni iniziali (JSON, facoltativo)';
$string['checkstart_note'] = 'Ad esempio {"secureBoot": true, "boot": ["disk", "usb", "optical", "network"]}. Ciò che si omette mantiene il valore predefinito.';
$string['checksteporder'] = 'Viene valutato l\'ordine dei passi';
$string['checkstock'] = 'Componenti forniti allo studente';
$string['checkstock_note'] = 'Un id componente per riga, tante righe quanti sono i pezzi. ID noti: {$a}';
$string['checktests'] = 'Test';
$string['checktests_note'] = 'Un test per riga, ad es. "200=2 201=3 keys=ok": byte di memoria impostati prima dell\'avvio, poi i caratteri in attesa sulla tastiera. "-" è un test che non imposta nulla; nessuna riga equivale a un test di questo tipo.';
$string['checktimer'] = 'Interrupt timer ogni N istruzioni (0: disattivato)';
$string['checkto'] = 'Base della risposta';
$string['checktype'] = 'Tipo di controllo';
$string['checkunsigned'] = 'Il sistema non è firmato';
$string['checkvalue'] = 'Numero dato (A)';
$string['checkvalue2'] = 'Secondo numero (B)';
$string['checkvirt'] = 'Il processore supporta la virtualizzazione';
$string['checkwatcha'] = 'Confronta registro A';
$string['checkwatchb'] = 'Confronta registro B';
$string['checkwatchmemory'] = 'Confronta questi indirizzi di memoria';
$string['checkwatchoutput'] = 'Confronta ciò che viene scritto sullo schermo';
$string['checkwidth'] = 'Larghezza in bit';
$string['checkxmp'] = 'La memoria ha un profilo XMP';
$string['computer_laptop'] = 'Portatile a batteria (4 GB, UEFI, disco da 256 GB)';
$string['computer_netbook'] = 'Netbook (1 GB, 32 bit, disco da 32 GB)';
$string['computer_new'] = 'Computer nuovo (8 GB, UEFI, TPM, disco vuoto da 500 GB)';
$string['computer_office'] = 'Computer da ufficio con OS-W 10 e dati, più un secondo disco vuoto';
$string['computer_old'] = 'Computer vecchio (4 GB, legacy, senza TPM, disco MBR da 160 GB)';
$string['correctansweris'] = 'La risposta corretta è: {$a}';
$string['error_alreadymet'] = 'Ogni asserzione è già vera prima che lo studente faccia qualsiasi cosa.';
$string['error_asks'] = 'Chiedi almeno una cosa.';
$string['error_assertion'] = 'La riga {$a} non è un\'asserzione nota.';
$string['error_bios_unsolvable'] = 'Queste impostazioni non possono soddisfare i requisiti su questo computer.';
$string['error_budget'] = 'Scrivi un importo, ad esempio 900 o 900.50.';
$string['error_checkcount'] = 'Indica da 1 a {$a} asserzioni.';
$string['error_command'] = 'Riga {$a->line} rifiutata: {$a->reason}';
$string['error_commandcount'] = 'Indica da 1 a {$a} comandi.';
$string['error_eventcount'] = 'Al massimo {$a} eventi.';
$string['error_eventline'] = 'La riga {$a} non è un evento.';
$string['error_from'] = 'Questa base non può essere usata qui.';
$string['error_fspath'] = 'Il file richiesto non è nell\'elenco.';
$string['error_fsuser'] = 'L\'utente non è nell\'elenco degli utenti.';
$string['error_maxbytes'] = 'Un numero intero da 1 a 256, oppure vuoto.';
$string['error_maxsteps'] = 'Scrivi un numero intero da 1 a 80, oppure lascia vuoto.';
$string['error_nohalt'] = 'La soluzione modello non si ferma entro il limite in tutti i test.';
$string['error_nointerrupt'] = 'Il programma non riceve alcun interrupt: imposta il vettore, abilita gli interrupt e indica un timer o un evento.';
$string['error_nothing'] = 'Richiedi almeno una condizione.';
$string['error_scene_fs'] = 'I file non sono corretti: controlla percorsi, nomi, permessi e comandi.';
$string['error_scene_memory'] = 'Questi valori non sono accettabili: controlla intervalli, potenze di due ed elenchi.';
$string['error_scene_sched'] = 'I processi non sono corretti: da 1 a 8 righe, nomi distinti, arrivo 0–100, durata 1–30, priorità 0–9, quanto 1–10.';
$string['error_setup'] = 'Alcuni di questi componenti non possono essere inseriti oppure due righe indicano lo stesso posto.';
$string['error_setupright'] = 'Con questi componenti il computer è già funzionante.';
$string['error_solution'] = 'Impossibile assemblare la soluzione modello. Avvisa il docente.';
$string['error_start'] = 'Le impostazioni iniziali non sono corrette.';
$string['error_stockcount'] = 'Indica da 1 a {$a} componenti.';
$string['error_stockline'] = 'Nessun componente con questo nome: {$a}';
$string['error_testcount'] = 'Al massimo {$a} test.';
$string['error_testline'] = 'La riga {$a} non è un test.';
$string['error_timer'] = 'Un numero intero da 0 a 255.';
$string['error_to'] = 'Questa base non può essere usata qui.';
$string['error_toomanylines'] = 'Al massimo {$a} righe.';
$string['error_unmet'] = 'La soluzione non soddisfa l\'asserzione alla riga {$a}.';
$string['error_unsolvable'] = 'Non è possibile assemblare alcun computer valido con questi componenti per questi requisiti.';
$string['error_value'] = 'Questo non è un numero valido nella base scelta.';
$string['error_value2'] = 'Questo non è un numero valido nella base scelta.';
$string['error_watch'] = 'Scegli qualcosa da confrontare.';
$string['error_watchmemory'] = 'Indirizzi da 0 a 255, separati da virgole.';
$string['error_width'] = 'La larghezza deve essere un numero intero da 2 a 32.';
$string['errorline'] = 'Riga {$a->line}: {$a->message}';
$string['eventbutton'] = 'Il pulsante viene premuto dopo {$a} istruzioni.';
$string['eventkey'] = 'Il tasto {$a->key} viene premuto dopo {$a->at} istruzioni.';
$string['fault_battery_dead'] = 'Batteria CMOS scarica';
$string['fault_cooler_fan'] = 'Ventola di raffreddamento ferma';
$string['fault_disk_cable'] = 'Cavo del disco difettoso';
$string['fault_disk_failing'] = 'Disco in avaria';
$string['fault_gpu_dead'] = 'Scheda grafica guasta';
$string['fault_psu_dead'] = 'Alimentatore guasto';
$string['fault_psu_weak'] = 'Alimentatore debole (12 V bassi)';
$string['fault_ram_bad'] = 'Memoria difettosa';
$string['fsaccess'] = 'Accesso';
$string['fsaskaccess'] = 'Chiedi se un utente può eseguire un\'azione';
$string['fsaskmode'] = 'Chiedi i permessi dopo';
$string['fsnodes'] = 'File';
$string['fsnodes_note'] = 'Uno per riga: percorso, f o d, proprietario, gruppo, permessi (tre cifre ottali). Ad es. /srv/a.txt f ana staff 640.';
$string['fsops'] = 'Comandi';
$string['fsops_note'] = 'chmod percorso modo (ottale o come u+x,g-w) oppure chown percorso proprietario gruppo, con un trattino per ciò che resta invariato.';
$string['fspath'] = 'File richiesto';
$string['fsuser'] = 'Utente';
$string['fsusers'] = 'Utenti';
$string['fsusers_note'] = 'Uno per riga: nome, due punti e gruppi. Ad es. marko: dev staff. root può essere omesso.';
$string['loadpreset'] = 'Carica predefinito';
$string['machinechecks'] = 'Cosa deve essere vero alla fine';
$string['machinechecks_note'] = 'Un\'asserzione per riga; ciascuna pesa allo stesso modo. Ad es.: installed osw_11, table d1 gpt, user osw_11 ana, minlength osw_11 8, kept data.';
$string['machinecomputer'] = 'Computer';
$string['machinesetup'] = 'Comandi eseguiti prima che inizi lo studente';
$string['machinesetup_note'] = 'Facoltativo, uno per riga, ad es. per partire da un sistema installato. I comandi sono elencati nella documentazione di filter_archlab (docs/SEMANTICS.md).';
$string['machineshow'] = 'Mostra le asserzioni allo studente';
$string['machinesolution'] = 'Una soluzione corretta';
$string['machinesolution_note'] = 'Un comando per riga, ad es. fw bootfirst usb, boot usb osw_11, table d1 gpt. Deve soddisfare ogni asserzione; lo studente non la riceve mai.';
$string['maxbytes'] = 'Il programma può occupare al massimo {$a} byte.';
$string['mode_add'] = 'A + B su una larghezza data';
$string['mode_base'] = 'Conversione in un\'altra base';
$string['mode_signed'] = 'Bit in numero decimale con segno';
$string['mode_sub'] = 'A − B su una larghezza data';
$string['mode_twos'] = 'Numero con segno in complemento a due';
$string['overflow'] = 'Flag di overflow';
$string['pageaddress'] = 'Indirizzo logico';
$string['pagealgo'] = 'Politica di sostituzione';
$string['pageblock'] = 'Dimensione del blocco in indirizzi (potenza di due)';
$string['pageframes'] = 'Numero di frame (da 1 a 8)';
$string['pagelines'] = 'Linee di cache (potenza di due)';
$string['pagelist'] = 'Pagine usate o indirizzi letti, separati da spazi';
$string['pagesize'] = 'Dimensione della pagina in byte (potenza di due, da 16 a 4096)';
$string['pagetable'] = 'Frame di ciascuna pagina, trattino se non in memoria';
$string['pagetool'] = 'Cosa viene chiesto';
$string['pageways'] = 'Linee per set (1 è a mappatura diretta)';
$string['pleaseenteranswer'] = 'Rispondi a ogni parte.';
$string['pluginname'] = 'ArchLab';
$string['pluginname_help'] = 'Domande sui sistemi informatici verificate sul server: conversioni numeriche e aritmetica, programmi per il processore ARC-8, interrupt, assemblaggio di un computer, BIOS, diagnosi dei guasti, scheduling dei processi, sostituzione di pagine, cache e permessi sui file.';
$string['pluginnameadding'] = 'Aggiunta di una domanda ArchLab';
$string['pluginnameediting'] = 'Modifica di una domanda ArchLab';
$string['pluginnamesummary'] = 'Domande sui sistemi informatici, verificate sul server.';
$string['presettools'] = 'Parti da predefinito';
$string['privacy:metadata'] = 'Il tipo di domanda ArchLab non memorizza alcun dato personale.';
$string['programtoolong'] = 'Il programma è più lungo del consentito.';
$string['report'] = 'Spiega cosa hai fatto e perché';
$string['report_model'] = '(la tua spiegazione, letta dal docente)';
$string['sched_note'] = 'Il tempo si conta in unità intere. Il tempo di attesa è fine meno arrivo meno durata, il tempo di completamento è fine meno arrivo. In caso di parità prevale il processo che compare prima nell\'elenco. Quando il processore è inattivo, escludilo dall\'ordine.';
$string['sched_quantum'] = 'Il quanto di tempo è {$a}.';
$string['sched_statement'] = 'I processi sono pianificati secondo questa regola: {$a->algo}. {$a->quantum}';
$string['schedalgo'] = 'Regola';
$string['schedaskorder'] = 'Chiedi l\'ordine di esecuzione';
$string['schedaskturn'] = 'Chiedi il tempo di completamento totale';
$string['schedaskwait'] = 'Chiedi il tempo di attesa totale';
$string['schedprocs'] = 'Processi';
$string['schedprocs_note'] = 'Un processo per riga: nome, arrivo, durata e priorità. La priorità è facoltativa, un numero più basso viene eseguito prima. Al massimo 8 processi; nomi in minuscolo, cifre e trattini bassi.';
$string['schedquantum'] = 'Quanto di tempo (round robin)';
$string['stmt_access'] = 'Può {$a->user} usare l\'accesso {$a->access} su {$a->path}?';
$string['stmt_cache'] = 'Una cache di {$a->lines} linee in set da {$a->ways}, blocchi di {$a->block} indirizzi, regola {$a->algo}. All\'inizio è vuota. Indirizzi letti: {$a->list}.';
$string['stmt_commands'] = 'Questi comandi vengono eseguiti in ordine:';
$string['stmt_mode'] = 'Quali sono i permessi di {$a} dopo?';
$string['stmt_paging'] = 'Regola: {$a->algo}. {$a->frames} frame, vuoti all\'inizio. Le pagine vengono usate in questo ordine: {$a->refs}.';
$string['stmt_translate'] = 'La dimensione della pagina è {$a->size} byte. Il frame di ogni pagina, pagina 0 per prima, trattino se non in memoria: {$a->table}. Indirizzo logico: {$a->address}.';
$string['testspassed'] = 'Test superati: {$a->right} su {$a->total}.';
$string['timerevery'] = 'Il timer interrompe ogni {$a} istruzioni.';
$string['tryscenario'] = 'Prova scenario';
$string['type_bios_state'] = 'Configurazione BIOS';
$string['type_build'] = 'Assemblaggio computer';
$string['type_convert'] = 'Conversione numerica e aritmetica';
$string['type_cpu_run'] = 'Scrivi un programma ARC-8';
$string['type_fault_id'] = 'Ricerca di un guasto';
$string['type_fs_perm'] = 'Permessi sui file';
$string['type_irq_trace'] = 'Meccanismo di un interrupt';
$string['type_machine_state'] = 'Installazione e configurazione di un sistema operativo';
$string['type_paging'] = 'Memoria: pagine e cache';
$string['type_schedule'] = 'Scheduling dei processi';
