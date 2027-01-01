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
 * Strings for component 'qtype_archlab', language 'pl'.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Wskazówki Lab Tutor';
$string['aihints_desc'] = 'Pozwól studentom prosić Lab Tutor o stopniowe wskazówki w tym pytaniu';
$string['aihints_help'] = 'Po włączeniu i gdy opcjonalna wtyczka Lab Tutor (local_labtutor) jest aktywna w witrynie, studenci mogą prosić o stopniowe wskazówki bez oglądania rozwiązania.';
$string['answer_access'] = 'Dozwolone?';
$string['answer_assembly'] = 'Zmontowano: {$a}';
$string['answer_base'] = 'Odpowiedź w systemie o podstawie {$a}';
$string['answer_decimal'] = 'Odpowiedź (dziesiętnie)';
$string['answer_diagnosis'] = 'Uszkodzony element: {$a}';
$string['answer_faults'] = 'Liczba błędów strony (page faults)';
$string['answer_flags'] = 'Flagi zapisane na stosie';
$string['answer_frames'] = 'Strony w ramkach na końcu (ramka 1 jako pierwsza, - dla pustej)';
$string['answer_hits'] = 'Liczba trafień w pamięci podręcznej (cache hits)';
$string['answer_mode'] = 'Uprawnienia pliku po wykonaniu (trzy cyfry ósemkowe)';
$string['answer_order'] = 'Kolejność wykonywania procesów (nazwy rozdzielone przecinkami)';
$string['answer_pc'] = 'Licznik rozkazów zapisany na stosie';
$string['answer_physical'] = 'Adres fizyczny (dziesiętny, 0x szesnastkowy lub słowo fault)';
$string['answer_program'] = 'Twój program ARC-8';
$string['answer_report'] = 'Wyjaśnienie: {$a}';
$string['answer_settings'] = 'Ustawienia: {$a}';
$string['answer_sp'] = 'SP w chwili uruchomienia procedury obsługi';
$string['answer_step'] = 'Krok {$a}';
$string['answer_turn'] = 'Łączny czas realizacji (turnaround)';
$string['answer_wait'] = 'Łączny czas oczekiwania';
$string['carry'] = 'Flaga przeniesienia (carry/borrow)';
$string['checkaskflags'] = 'Pytaj o zapisane flagi';
$string['checkaskorder'] = 'Pytaj o kolejność kroków';
$string['checkaskpc'] = 'Pytaj o zapisany licznik rozkazów';
$string['checkasksp'] = 'Pytaj o wskaźnik stosu';
$string['checkassembly'] = 'Montaż';
$string['checkassembly_free'] = 'Swobodny';
$string['checkassembly_guided'] = 'Prowadzony';
$string['checkbootable'] = 'Może uruchamiać się z';
$string['checkbootfirst'] = 'Pierwszy nośnik rozruchowy';
$string['checkbootsfrom'] = 'Komputer uruchamia się z';
$string['checkbudget'] = 'Budżet';
$string['checkcase'] = 'Obudowa';
$string['checkevents'] = 'Zdarzenia urządzeń';
$string['checkevents_note'] = 'Jedno zdarzenie w wierszu: liczba wykonanych instrukcji, następnie "button", "key A" lub "key #32" (kod znaku).';
$string['checkfault'] = 'Usterka';
$string['checkflags'] = 'Pytaj również o flagi carry i overflow';
$string['checkfrom'] = 'Podstawa podanej liczby (liczb)';
$string['checkheader'] = 'ArchLab: sprawdzenie';
$string['checkmaxbytes'] = 'Maksymalna długość programu w bajtach (puste: bez limitu)';
$string['checkmaxsteps'] = 'Maksymalna liczba kroków dla drugiej oceny (puste: brak)';
$string['checkmode'] = 'Co jest sprawdzane';
$string['checkmusthave'] = 'Musi zawierać';
$string['checkoverclock'] = 'Procesor można podkręcać';
$string['checkports'] = 'Porty, które muszą działać';
$string['checkprogram'] = 'Program z obsługą przerwań';
$string['checkpurpose'] = 'Przeznaczenie';
$string['checkpurpose_none'] = 'Nie podano';
$string['checkreport'] = 'Poproś o wyjaśnienie (czyta nauczyciel; nie jest oceniane automatycznie)';
$string['checkrequire'] = 'Co student musi ustawić';
$string['checkrequire_any'] = 'Bez znaczenia';
$string['checksetup'] = 'Elementy już zamontowane';
$string['checksetup_note'] = 'Jeden w wierszu jako element@miejsce, dla zadania wyszukiwania usterki; pozostaw puste, aby zacząć od zera.';
$string['checksolution'] = 'Rozwiązanie wzorcowe';
$string['checkstable'] = 'Komputer musi działać stabilnie';
$string['checkstart'] = 'Ustawienia początkowe (JSON, opcjonalnie)';
$string['checkstart_note'] = 'Na przykład {"secureBoot": true, "boot": ["disk", "usb", "optical", "network"]}. Pominięte pola zachowują wartość domyślną.';
$string['checksteporder'] = 'Kolejność kroków podlega ocenie';
$string['checkstock'] = 'Elementy otrzymywane przez studenta';
$string['checkstock_note'] = 'Jeden identyfikator elementu w wierszu, tyle wierszy ile sztuk. Znane identyfikatory: {$a}';
$string['checktests'] = 'Testy';
$string['checktests_note'] = 'Jeden test w wierszu, np. "200=2 201=3 keys=ok": bajty pamięci ustawione przed startem, następnie znaki oczekujące w buforze klawiatury. "-" to test bez ustawień; brak wierszy oznacza jeden taki test.';
$string['checktimer'] = 'Przerwanie zegarowe co N instrukcji (0: wyłączone)';
$string['checkto'] = 'Podstawa odpowiedzi';
$string['checktype'] = 'Rodzaj sprawdzenia';
$string['checkunsigned'] = 'System nie jest podpisany';
$string['checkvalue'] = 'Podana liczba (A)';
$string['checkvalue2'] = 'Druga liczba (B)';
$string['checkvirt'] = 'Procesor obsługuje wirtualizację';
$string['checkwatcha'] = 'Porównaj rejestr A';
$string['checkwatchb'] = 'Porównaj rejestr B';
$string['checkwatchmemory'] = 'Porównaj te adresy pamięci';
$string['checkwatchoutput'] = 'Porównaj tekst wypisany na ekranie';
$string['checkwidth'] = 'Szerokość w bitach';
$string['checkxmp'] = 'Pamięć ma profil XMP';
$string['computer_laptop'] = 'Laptop na baterii (4 GB, UEFI, dysk 256 GB)';
$string['computer_netbook'] = 'Netbook (1 GB, 32-bit, dysk 32 GB)';
$string['computer_new'] = 'Nowy komputer (8 GB, UEFI, TPM, pusty dysk 500 GB)';
$string['computer_office'] = 'Komputer biurowy z OS-W 10 i danymi oraz pustym drugim dyskiem';
$string['computer_old'] = 'Stary komputer (4 GB, legacy, bez TPM, dysk MBR 160 GB)';
$string['correctansweris'] = 'Poprawna odpowiedź to: {$a}';
$string['error_alreadymet'] = 'Wszystkie warunki są już spełnione, zanim student cokolwiek zrobi.';
$string['error_asks'] = 'Zapytaj o co najmniej jedną rzecz.';
$string['error_assertion'] = 'Wiersz {$a} nie jest znanym warunkiem.';
$string['error_bios_unsolvable'] = 'Te ustawienia nie mogą spełnić wymagań na tym komputerze.';
$string['error_budget'] = 'Wpisz kwotę, np. 900 lub 900.50.';
$string['error_checkcount'] = 'Podaj od 1 do {$a} warunków.';
$string['error_command'] = 'Wiersz {$a->line} odrzucony: {$a->reason}';
$string['error_commandcount'] = 'Podaj od 1 do {$a} poleceń.';
$string['error_eventcount'] = 'Co najwyżej {$a} zdarzeń.';
$string['error_eventline'] = 'Wiersz {$a} nie jest zdarzeniem.';
$string['error_from'] = 'Tej podstawy nie można tu użyć.';
$string['error_fspath'] = 'Wskazany plik nie znajduje się na liście.';
$string['error_fsuser'] = 'Użytkownik nie znajduje się na liście użytkowników.';
$string['error_maxbytes'] = 'Liczba całkowita od 1 do 256 albo puste.';
$string['error_maxsteps'] = 'Wpisz liczbę całkowitą od 1 do 80 albo pozostaw puste.';
$string['error_nohalt'] = 'Rozwiązanie wzorcowe nie zatrzymuje się w limicie na każdym teście.';
$string['error_nointerrupt'] = 'Program nie obsługuje żadnego przerwania: ustaw wektor, włącz przerwania i podaj zegar lub zdarzenie.';
$string['error_nothing'] = 'Wymagaj co najmniej jednego warunku.';
$string['error_scene_fs'] = 'Pliki są nieprawidłowe: sprawdź ścieżki, nazwy, uprawnienia i polecenia.';
$string['error_scene_memory'] = 'Te wartości są niedopuszczalne: sprawdź zakresy, potęgi dwójki i listy.';
$string['error_scene_sched'] = 'Procesy są nieprawidłowe: od 1 do 8 wierszy, unikalne nazwy, przybycie 0–100, czas 1–30, priorytet 0–9, kwant 1–10.';
$string['error_setup'] = 'Część tych elementów nie pasuje albo dwa wiersze wskazują to samo miejsce.';
$string['error_setupright'] = 'Z tymi elementami komputer działa już poprawnie.';
$string['error_solution'] = 'Nie udało się zasemblować rozwiązania wzorcowego. Powiadom nauczyciela.';
$string['error_start'] = 'Ustawienia początkowe są nieprawidłowe.';
$string['error_stockcount'] = 'Podaj od 1 do {$a} elementów.';
$string['error_stockline'] = 'Nie ma takiego elementu: {$a}';
$string['error_testcount'] = 'Co najwyżej {$a} testów.';
$string['error_testline'] = 'Wiersz {$a} nie jest testem.';
$string['error_timer'] = 'Liczba całkowita od 0 do 255.';
$string['error_to'] = 'Tej podstawy nie można tu użyć.';
$string['error_toomanylines'] = 'Co najwyżej {$a} wierszy.';
$string['error_unmet'] = 'Rozwiązanie nie spełnia warunku w wierszu {$a}.';
$string['error_unsolvable'] = 'Z tych elementów nie da się złożyć komputera spełniającego te wymagania.';
$string['error_value'] = 'To nie jest poprawna liczba w wybranym systemie.';
$string['error_value2'] = 'To nie jest poprawna liczba w wybranym systemie.';
$string['error_watch'] = 'Wybierz, co ma być porównywane.';
$string['error_watchmemory'] = 'Adresy od 0 do 255, rozdzielone przecinkami.';
$string['error_width'] = 'Szerokość musi być liczbą całkowitą od 2 do 32.';
$string['errorline'] = 'Wiersz {$a->line}: {$a->message}';
$string['eventbutton'] = 'Przycisk zostaje wciśnięty po {$a} instrukcjach.';
$string['eventkey'] = 'Klawisz {$a->key} zostaje wciśnięty po {$a->at} instrukcjach.';
$string['fault_battery_dead'] = 'Rozładowana bateria CMOS';
$string['fault_cooler_fan'] = 'Zatrzymany wentylator chłodzenia';
$string['fault_disk_cable'] = 'Uszkodzony kabel dysku';
$string['fault_disk_failing'] = 'Uszkodzony dysk';
$string['fault_gpu_dead'] = 'Uszkodzona karta graficzna';
$string['fault_psu_dead'] = 'Uszkodzony zasilacz';
$string['fault_psu_weak'] = 'Słaby zasilacz (niskie 12 V)';
$string['fault_ram_bad'] = 'Uszkodzona pamięć RAM';
$string['fsaccess'] = 'Dostęp';
$string['fsaskaccess'] = 'Pytaj, czy użytkownik może wykonać operację';
$string['fsaskmode'] = 'Pytaj o uprawnienia po wykonaniu';
$string['fsnodes'] = 'Pliki';
$string['fsnodes_note'] = 'Jeden w wierszu: ścieżka, f lub d, właściciel, grupa, uprawnienia (trzy cyfry ósemkowe). Np. /srv/a.txt f ana staff 640.';
$string['fsops'] = 'Polecenia';
$string['fsops_note'] = 'chmod ścieżka tryb (ósemkowo lub np. u+x,g-w) albo chown ścieżka właściciel grupa, z myślnikiem dla niezmienianych pól.';
$string['fspath'] = 'Wskazany plik';
$string['fsuser'] = 'Użytkownik';
$string['fsusers'] = 'Użytkownicy';
$string['fsusers_note'] = 'Jeden w wierszu: nazwa, dwukropek i grupy. Np. marko: dev staff. root można pominąć.';
$string['loadpreset'] = 'Wczytaj szablon';
$string['machinechecks'] = 'Co musi być prawdziwe na końcu';
$string['machinechecks_note'] = 'Jeden warunek w wierszu; każdy daje równą część oceny. Np.: installed osw_11, table d1 gpt, user osw_11 ana, minlength osw_11 8, kept data.';
$string['machinecomputer'] = 'Komputer';
$string['machinesetup'] = 'Polecenia wykonane przed startem studenta';
$string['machinesetup_note'] = 'Opcjonalnie, po jednym w wierszu, np. aby zacząć od zainstalowanego systemu. Polecenia opisano w dokumentacji filter_archlab (docs/SEMANTICS.md).';
$string['machineshow'] = 'Pokaż warunki studentowi';
$string['machinesolution'] = 'Jedno poprawne rozwiązanie';
$string['machinesolution_note'] = 'Jedno polecenie w wierszu, np. fw bootfirst usb, boot usb osw_11, table d1 gpt. Musi spełniać wszystkie warunki; student nigdy go nie otrzymuje.';
$string['maxbytes'] = 'Program może zająć co najwyżej {$a} bajtów.';
$string['mode_add'] = 'A + B w zadanej szerokości';
$string['mode_base'] = 'Konwersja na inny system liczbowy';
$string['mode_signed'] = 'Bity na liczbę dziesiętną ze znakiem';
$string['mode_sub'] = 'A − B w zadanej szerokości';
$string['mode_twos'] = 'Liczba ze znakiem na kod U2';
$string['overflow'] = 'Flaga przepełnienia (overflow)';
$string['pageaddress'] = 'Adres logiczny';
$string['pagealgo'] = 'Algorytm zastępowania';
$string['pageblock'] = 'Rozmiar bloku w adresach (potęga dwójki)';
$string['pageframes'] = 'Liczba ramek (od 1 do 8)';
$string['pagelines'] = 'Linie pamięci podręcznej (potęga dwójki)';
$string['pagelist'] = 'Używane strony lub odczytywane adresy, rozdzielone spacjami';
$string['pagesize'] = 'Rozmiar strony w bajtach (potęga dwójki, od 16 do 4096)';
$string['pagetable'] = 'Ramka każdej strony, myślnik jeśli brak w pamięci';
$string['pagetool'] = 'O co pytamy';
$string['pageways'] = 'Linie w zbiorze (1 = mapowanie bezpośrednie)';
$string['pleaseenteranswer'] = 'Odpowiedz na każdą część.';
$string['pluginname'] = 'ArchLab';
$string['pluginname_help'] = 'Pytania o systemy komputerowe sprawdzane na serwerze: konwersje liczb i arytmetyka, programy dla procesora ARC-8, przerwania, montaż komputera, BIOS, wykrywanie usterek, szeregowanie procesów, zastępowanie stron, pamięć podręczna i uprawnienia plików.';
$string['pluginnameadding'] = 'Dodawanie pytania ArchLab';
$string['pluginnameediting'] = 'Edycja pytania ArchLab';
$string['pluginnamesummary'] = 'Pytania o systemy komputerowe sprawdzane na serwerze.';
$string['presettools'] = 'Zacznij od szablonu';
$string['privacy:metadata'] = 'Typ pytania ArchLab nie przechowuje żadnych danych osobowych.';
$string['programtoolong'] = 'Program jest dłuższy niż dozwolono.';
$string['report'] = 'Wyjaśnij, co zrobiłeś i dlaczego';
$string['report_model'] = '(Twoje wyjaśnienie, czytane przez nauczyciela)';
$string['sched_note'] = 'Czas liczony jest w pełnych jednostkach. Czas oczekiwania to zakończenie minus przybycie minus czas wykonania; czas realizacji to zakończenie minus przybycie. W razie remisu wygrywa proces będący wyżej na liście. Gdy procesor jest bezczynny, pomiń go w kolejności.';
$string['sched_quantum'] = 'Kwant czasu wynosi {$a}.';
$string['sched_statement'] = 'Procesy są szeregowane według reguły: {$a->algo}. {$a->quantum}';
$string['schedalgo'] = 'Reguła';
$string['schedaskorder'] = 'Pytaj o kolejność wykonywania';
$string['schedaskturn'] = 'Pytaj o łączny czas realizacji';
$string['schedaskwait'] = 'Pytaj o łączny czas oczekiwania';
$string['schedprocs'] = 'Procesy';
$string['schedprocs_note'] = 'Jeden proces w wierszu: nazwa, przybycie, czas wykonania i priorytet. Priorytet jest opcjonalny, mniejsza liczba wykonuje się wcześniej. Co najwyżej 8 procesów; nazwy z małych liter, cyfr i podkreśleń.';
$string['schedquantum'] = 'Kwant czasu (round robin)';
$string['stmt_access'] = 'Czy {$a->user} może użyć dostępu {$a->access} do {$a->path}?';
$string['stmt_cache'] = 'Pamięć podręczna o {$a->lines} liniach w zbiorach po {$a->ways}, bloki po {$a->block} adresów, reguła {$a->algo}. Na początku jest pusta. Odczytywane adresy: {$a->list}.';
$string['stmt_commands'] = 'Te polecenia są wykonywane po kolei:';
$string['stmt_mode'] = 'Jakie są uprawnienia {$a} po wykonaniu?';
$string['stmt_paging'] = 'Reguła: {$a->algo}. {$a->frames} ramek, puste na początku. Strony są używane w tej kolejności: {$a->refs}.';
$string['stmt_translate'] = 'Rozmiar strony to {$a->size} bajtów. Ramka każdej strony (strona 0 pierwsza, myślnik jeśli brak w pamięci): {$a->table}. Adres logiczny: {$a->address}.';
$string['testspassed'] = 'Zaliczone testy: {$a->right} z {$a->total}.';
$string['timerevery'] = 'Zegar zgłasza przerwanie co {$a} instrukcji.';
$string['tryscenario'] = 'Wypróbuj scenariusz';
$string['type_bios_state'] = 'Konfiguracja BIOS';
$string['type_build'] = 'Montaż komputera';
$string['type_convert'] = 'Konwersja liczb i arytmetyka';
$string['type_cpu_run'] = 'Napisz program ARC-8';
$string['type_fault_id'] = 'Wykrywanie usterki';
$string['type_fs_perm'] = 'Uprawnienia plików';
$string['type_irq_trace'] = 'Mechanizm przerwania';
$string['type_machine_state'] = 'Instalacja i konfiguracja systemu operacyjnego';
$string['type_paging'] = 'Pamięć: strony i cache';
$string['type_schedule'] = 'Szeregowanie procesów';
