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
 * Language strings for qtype_archlab, language 'sr_cr'.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['aihints'] = 'Lab Tutor наговештаји';
$string['aihints_desc'] = 'Дозволи ученицима да траже постепене наговештаје од Lab Tutor-а на овом питању';
$string['aihints_help'] = 'Када је укључено и опциони додатак Lab Tutor (local_labtutor) је активан на сајту, ученици могу тражити постепене наговештаје без готовог решења.';
$string['answer_access'] = 'Дозвољено?';
$string['answer_assembly'] = 'Склопљено: {$a}';
$string['answer_base'] = 'Одговор у основи {$a}';
$string['answer_decimal'] = 'Одговор (декадно)';
$string['answer_diagnosis'] = 'Неисправан део: {$a}';
$string['answer_faults'] = 'Број промашаја страница';
$string['answer_flags'] = 'Флегови сачувани на стеку';
$string['answer_frames'] = 'Странице у оквирима на крају (прво оквир 1, - за празан)';
$string['answer_hits'] = 'Број погодака кеша';
$string['answer_mode'] = 'Мод датотеке после наредби (три окталне цифре)';
$string['answer_order'] = 'Редослед извршавања процеса (имена одвојена зарезима)';
$string['answer_pc'] = 'Програмски бројач сачуван на стеку';
$string['answer_physical'] = 'Физичка адреса (децимално, 0x хексадецимално или реч fault)';
$string['answer_program'] = 'Твој ARC-8 програм';
$string['answer_report'] = 'Образложење: {$a}';
$string['answer_settings'] = 'Подешавања: {$a}';
$string['answer_sp'] = 'SP када рутина крене';
$string['answer_step'] = 'Корак {$a}';
$string['answer_turn'] = 'Укупно време обрта';
$string['answer_wait'] = 'Укупно време чекања';
$string['carry'] = 'Флег преноса (позајмице)';
$string['checkaskflags'] = 'Питај за сачуване флегове';
$string['checkaskorder'] = 'Питај за редослед корака';
$string['checkaskpc'] = 'Питај за сачувани програмски бројач';
$string['checkasksp'] = 'Питај за показивач стека';
$string['checkassembly'] = 'Склапање';
$string['checkassembly_free'] = 'Слободно';
$string['checkassembly_guided'] = 'Вођено';
$string['checkbootable'] = 'Може да се покрене са';
$string['checkbootfirst'] = 'Прво се покреће са';
$string['checkbootsfrom'] = 'Рачунар се покреће са';
$string['checkbudget'] = 'Буџет';
$string['checkcase'] = 'Кућиште';
$string['checkevents'] = 'Догађаји уређаја';
$string['checkevents_note'] = 'Један догађај у реду: број извршених инструкција, па „button“, „key A“ или „key #32“ (код знака).';
$string['checkfault'] = 'Квар';
$string['checkflags'] = 'Питај и за флегове преноса и прекорачења';
$string['checkfrom'] = 'Основа задатих бројева';
$string['checkheader'] = 'ArchLab: провера';
$string['checkmaxbytes'] = 'Најдужи програм у бајтовима (празно: без ограничења)';
$string['checkmaxsteps'] = 'Највише корака за други бод (празно: нема)';
$string['checkmode'] = 'Шта се проверава';
$string['checkmusthave'] = 'Обавезно има';
$string['checkoverclock'] = 'Процесор може да се убрзава';
$string['checkports'] = 'Прикључци који морају да раде';
$string['checkprogram'] = 'Програм са прекидном рутином';
$string['checkpurpose'] = 'Намена';
$string['checkpurpose_none'] = 'Није задата';
$string['checkreport'] = 'Тражи образложење (чита га наставник; не оцењује се аутоматски)';
$string['checkrequire'] = 'Шта ученик мора да подеси';
$string['checkrequire_any'] = 'Није битно';
$string['checksetup'] = 'Делови који су већ уграђени';
$string['checksetup_note'] = 'По један у реду као део@место, за задатак „нађи грешку“; празно ако се креће од нуле.';
$string['checksolution'] = 'Узорно решење';
$string['checkstable'] = 'Рачунар мора да ради стабилно';
$string['checkstart'] = 'Почетна подешавања (ЈСОН, није обавезно)';
$string['checkstart_note'] = 'На пример {"secureBoot": true, "boot": ["disk", "usb", "optical", "network"]}. Оно што изоставите има подразумевану вредност.';
$string['checksteporder'] = 'Редослед корака се оцењује';
$string['checkstock'] = 'Делови које ученик добија';
$string['checkstock_note'] = 'По једна ознака дела у реду, онолико редова колико има комада. Познате ознаке: {$a}';
$string['checktests'] = 'Тестови';
$string['checktests_note'] = 'Један тест у реду, на пример „200=2 201=3 keys=ok“: бајтови меморије постављени пре покретања, затим знакови који чекају у тастатури. „-“ је тест који ништа не поставља; без редова постоји један такав тест.';
$string['checktimer'] = 'Прекид тајмера на сваких Н инструкција (0: искључен)';
$string['checkto'] = 'Основа одговора';
$string['checktype'] = 'Врста провере';
$string['checkunsigned'] = 'Систем није потписан на';
$string['checkvalue'] = 'Задати број (A)';
$string['checkvalue2'] = 'Други број (B)';
$string['checkvirt'] = 'Процесор подржава виртуелизацију';
$string['checkwatcha'] = 'Пореди регистар А';
$string['checkwatchb'] = 'Пореди регистар Б';
$string['checkwatchmemory'] = 'Пореди ове меморијске адресе';
$string['checkwatchoutput'] = 'Пореди оно што је исписано на екран';
$string['checkwidth'] = 'Ширина у битовима';
$string['checkxmp'] = 'Меморија има XMP профил';
$string['computer_laptop'] = 'Лаптоп на батерији (4 GB, UEFI, диск 256 GB)';
$string['computer_netbook'] = 'Нетбоок (1 GB, 32-битни, диск 32 GB)';
$string['computer_new'] = 'Нов рачунар (8 GB, UEFI, TPM, празан диск 500 GB)';
$string['computer_office'] = 'Канцеларијски рачунар са OS-W 10 и подацима, и празан други диск';
$string['computer_old'] = 'Стари рачунар (4 GB, legacy, без TPM, диск 160 GB MBR)';
$string['correctansweris'] = 'Тачан одговор је: {$a}';
$string['error_alreadymet'] = 'Све тврдње важе и пре него што ученик било шта уради.';
$string['error_asks'] = 'Питај бар за једну ствар.';
$string['error_assertion'] = 'Ред {$a} није позната тврдња.';
$string['error_bios_unsolvable'] = 'Подешавања не могу да испуне захтеве на овом рачунару.';
$string['error_budget'] = 'Упишите износ, на пример 900 или 900,50.';
$string['error_checkcount'] = 'Задај од 1 до {$a} тврдњи.';
$string['error_command'] = 'Ред {$a->line} је одбијен: {$a->reason}';
$string['error_commandcount'] = 'Задај од 1 до {$a} команди.';
$string['error_eventcount'] = 'Највише {$a} догађаја.';
$string['error_eventline'] = 'Ред {$a} није догађај.';
$string['error_from'] = 'Ова основа овде не може да се користи.';
$string['error_fspath'] = 'Датотеке о којој се пита нема на списку.';
$string['error_fsuser'] = 'Корисника нема на списку корисника.';
$string['error_maxbytes'] = 'Цео број од 1 до 256, или ништа.';
$string['error_maxsteps'] = 'Упишите цео број од 1 до 80 или оставите празно.';
$string['error_nohalt'] = 'Узорно решење се не зауставља на сваком тесту у задатој граници.';
$string['error_nointerrupt'] = 'Програм не прима ниједан прекид: постави вектор, дозволи прекиде и задај тајмер или догађај.';
$string['error_nothing'] = 'Захтевајте бар једну ствар.';
$string['error_scene_fs'] = 'Датотеке нису исправне: проверите путање, имена, модове и наредбе.';
$string['error_scene_memory'] = 'Ове вредности нису прихватљиве: проверите опсеге, степене двојке и спискове.';
$string['error_scene_sched'] = 'Процеси нису исправни: од 1 до 8 редова, сва имена различита, долазак од 0 до 100, трајање од 1 до 30, приоритет од 0 до 9, квантум од 1 до 10.';
$string['error_setup'] = 'Неки од ових делова не могу да се уграде, или два реда наводе исто место.';
$string['error_setupright'] = 'Са овим деловима рачунар је већ исправан.';
$string['error_solution'] = 'Узорно решење не може да се асемблира. Јави наставнику.';
$string['error_start'] = 'Почетна подешавања нису исправна.';
$string['error_stockcount'] = 'Задајте од 1 до {$a} делова.';
$string['error_stockline'] = 'Нема таквог дела: {$a}';
$string['error_testcount'] = 'Највише {$a} тестова.';
$string['error_testline'] = 'Ред {$a} није тест.';
$string['error_timer'] = 'Цео број од 0 до 255.';
$string['error_to'] = 'Ова основа овде не може да се користи.';
$string['error_toomanylines'] = 'Највише {$a} редова.';
$string['error_unmet'] = 'Решење не испуњава тврдњу из реда {$a}.';
$string['error_unsolvable'] = 'Од ових делова не може да се склопи исправан рачунар за ове захтеве.';
$string['error_value'] = 'Ово није број у изабраној основи који стаје.';
$string['error_value2'] = 'Ово није број у изабраној основи који стаје.';
$string['error_watch'] = 'Изабери шта се пореди.';
$string['error_watchmemory'] = 'Адресе од 0 до 255, раздвојене зарезима.';
$string['error_width'] = 'Ширина мора бити цео број од 2 до 32.';
$string['errorline'] = 'Ред {$a->line}: {$a->message}';
$string['eventbutton'] = 'Дугме се притиска после {$a} инструкција.';
$string['eventkey'] = 'Тастер {$a->key} се притиска после {$a->at} инструкција.';
$string['fault_battery_dead'] = 'Празна CMOS батерија';
$string['fault_cooler_fan'] = 'Заустављен вентилатор хладњака';
$string['fault_disk_cable'] = 'Неисправан кабл диска';
$string['fault_disk_failing'] = 'Диск који отказује';
$string['fault_gpu_dead'] = 'Мртва графичка карта';
$string['fault_psu_dead'] = 'Мртво напајање';
$string['fault_psu_weak'] = 'Слабо напајање (низак напон 12 В)';
$string['fault_ram_bad'] = 'Неисправна меморија';
$string['fsaccess'] = 'Приступ';
$string['fsaskaccess'] = 'Питај сме ли корисник нешто да уради';
$string['fsaskmode'] = 'Питај мод после наредби';
$string['fsnodes'] = 'Датотеке';
$string['fsnodes_note'] = 'Једна у реду: путања, ф или д, власник, група, мод (три окталне цифре). На пример /srv/a.txt f ana staff 640.';
$string['fsops'] = 'Наредбе';
$string['fsops_note'] = 'chmod путања мод (октално или облик као u+x,g-w) или chown путања власник група, са цртицом за оно што остаје.';
$string['fspath'] = 'Датотека о којој се пита';
$string['fsuser'] = 'Корисник';
$string['fsusers'] = 'Корисници';
$string['fsusers_note'] = 'Један у реду: име, двотачка и групе. На пример marko: dev staff. Корисник root може да се изостави.';
$string['loadpreset'] = 'Учитај готову вежбу';
$string['machinechecks'] = 'Шта на крају мора да важи';
$string['machinechecks_note'] = 'Једна тврдња у реду; свака носи једнак део оцене. На пример: installed osw_11, table d1 gpt, user osw_11 ana, minlength osw_11 8, kept data.';
$string['machinecomputer'] = 'Рачунар';
$string['machinesetup'] = 'Команде извршене пре него што ученик почне';
$string['machinesetup_note'] = 'Необавезно, једна у реду, на пример да се крене од инсталираног система. Команде су описане у документацији додатка филтер_арцхлаб (доцс/СЕМАНТИЦС.мд).';
$string['machineshow'] = 'Прикажи тврдње ученику';
$string['machinesolution'] = 'Једно тачно решење';
$string['machinesolution_note'] = 'Једна команда у реду, на пример fw bootfirst usb, boot usb osw_11, table d1 gpt. Мора да испуни све тврдње; ученик га не добија.';
$string['maxbytes'] = 'Програм сме да заузме највише {$a} бајтова.';
$string['mode_add'] = 'A + B у задатој ширини';
$string['mode_base'] = 'Претварање у другу основу';
$string['mode_signed'] = 'Битови у декадни број са знаком';
$string['mode_sub'] = 'A − B у задатој ширини';
$string['mode_twos'] = 'Број са знаком у комплемент двојке';
$string['overflow'] = 'Флег прекорачења';
$string['pageaddress'] = 'Логичка адреса';
$string['pagealgo'] = 'Правило замене';
$string['pageblock'] = 'Величина блока у адресама (степен двојке)';
$string['pageframes'] = 'Број оквира (од 1 до 8)';
$string['pagelines'] = 'Линије кеша (степен двојке)';
$string['pagelist'] = 'Коришћене странице или прочитане адресе, одвојене размаком';
$string['pagesize'] = 'Величина странице у бајтовима (степен двојке, од 16 до 4096)';
$string['pagetable'] = 'Оквир сваке странице, цртица ако није у меморији';
$string['pagetool'] = 'Шта се пита';
$string['pageways'] = 'Линија у скупу (1 је директно пресликавање)';
$string['pleaseenteranswer'] = 'Одговорите на све делове.';
$string['pluginname'] = 'ArchLab';
$string['pluginname_help'] = 'Питања о рачунарским системима која се проверавају на серверу: претварање бројева и аритметика, програми за процесор ARC-8, прекиди, склапање рачунара, BIOS, тражење квара, распоређивање процеса, замена страница, кеш и дозволе над датотекама.';
$string['pluginnameadding'] = 'Додавање ArchLab питања';
$string['pluginnameediting'] = 'Уређивање ArchLab питања';
$string['pluginnamesummary'] = 'Питања о рачунарским системима, проверавају се на серверу.';
$string['presettools'] = 'Крени од готове вежбе';
$string['privacy:metadata'] = 'ArchLab тип питања не чува личне податке.';
$string['programtoolong'] = 'Програм је дужи него што је дозвољено.';
$string['report'] = 'Образложите шта сте урадили и зашто';
$string['report_model'] = '(ваше образложење, чита га наставник)';
$string['sched_note'] = 'Време се рачуна у целим јединицама. Време чекања је завршетак минус долазак минус трајање, а време обрта је завршетак минус долазак. Код изједначења предност има процес који је раније на списку. Када процесор мирује, не уписујте га у редослед.';
$string['sched_quantum'] = 'Квантум времена је {$a}.';
$string['sched_statement'] = 'Процеси се распоређују по правилу: {$a->algo}. {$a->quantum}';
$string['schedalgo'] = 'Правило';
$string['schedaskorder'] = 'Питај редослед извршавања';
$string['schedaskturn'] = 'Питај укупно време обрта';
$string['schedaskwait'] = 'Питај укупно време чекања';
$string['schedprocs'] = 'Процеси';
$string['schedprocs_note'] = 'Један процес у реду: име, долазак, трајање и приоритет. Приоритет није обавезан, мањи број иде први. Највише 8 процеса; имена су мала слова, цифре и доња црта.';
$string['schedquantum'] = 'Квантум времена (кружно распоређивање)';
$string['stmt_access'] = 'Може ли {$a->user} да користи приступ {$a->access} над {$a->path}?';
$string['stmt_cache'] = 'Кеш има {$a->lines} линија у скуповима од {$a->ways}, блокови су од {$a->block} адреса, правило {$a->algo}. На почетку је празан. Прочитане адресе: {$a->list}.';
$string['stmt_commands'] = 'Ове наредбе се извршавају редом:';
$string['stmt_mode'] = 'Који је мод датотеке {$a} после наредби?';
$string['stmt_paging'] = 'Правило: {$a->algo}. Оквира: {$a->frames}, на почетку су празни. Странице се користе овим редом: {$a->refs}.';
$string['stmt_translate'] = 'Величина странице је {$a->size} бајтова. Оквир сваке странице, прво страница 0, цртица ако страница није у меморији: {$a->table}. Логичка адреса: {$a->address}.';
$string['testspassed'] = 'Прошли тестови: {$a->right} од {$a->total}.';
$string['timerevery'] = 'Тајмер прекида на сваких {$a} инструкција.';
$string['tryscenario'] = 'Испробај сценарио';
$string['type_bios_state'] = 'BIOS подешавања';
$string['type_build'] = 'Склапање рачунара';
$string['type_convert'] = 'Претварање бројева и аритметика';
$string['type_cpu_run'] = 'Напиши ARC-8 програм';
$string['type_fault_id'] = 'Проналажење квара';
$string['type_fs_perm'] = 'Дозволе над датотекама';
$string['type_irq_trace'] = 'Механизам прекида';
$string['type_machine_state'] = 'Инсталација и конфигурација оперативног система';
$string['type_paging'] = 'Меморија: странице и кеш';
$string['type_schedule'] = 'Распоређивање процеса';
