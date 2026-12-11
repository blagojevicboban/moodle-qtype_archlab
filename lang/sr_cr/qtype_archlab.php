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

$string['answer_assembly'] = 'Склопљено: {$a}';
$string['answer_base'] = 'Одговор у основи {$a}';
$string['answer_decimal'] = 'Одговор (декадно)';
$string['answer_diagnosis'] = 'Неисправан део: {$a}';
$string['answer_flags'] = 'Флегови сачувани на стеку';
$string['answer_pc'] = 'Програмски бројач сачуван на стеку';
$string['answer_program'] = 'Твој ARC-8 програм';
$string['answer_settings'] = 'Подешавања: {$a}';
$string['answer_sp'] = 'SP када рутина крене';
$string['answer_step'] = 'Корак {$a}';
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
$string['checkrequire'] = 'Шта ученик мора да подеси';
$string['checkrequire_any'] = 'Није битно';
$string['checksolution'] = 'Узорно решење';
$string['checkstable'] = 'Рачунар мора да ради стабилно';
$string['checkstart'] = 'Почетна подешавања (ЈСОН, није обавезно)';
$string['checkstart_note'] = 'На пример {"сецуреБоот": труе, "боот": ["диск", "усб", "оптицал", "нетwорк"]}. Оно што изоставите има подразумевану вредност.';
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
$string['correctansweris'] = 'Тачан одговор је: {$a}';
$string['error_asks'] = 'Питај бар за једну ствар.';
$string['error_bios_unsolvable'] = 'Подешавања не могу да испуне захтеве на овом рачунару.';
$string['error_budget'] = 'Упишите износ, на пример 900 или 900,50.';
$string['error_eventcount'] = 'Највише {$a} догађаја.';
$string['error_eventline'] = 'Ред {$a} није догађај.';
$string['error_from'] = 'Ова основа овде не може да се користи.';
$string['error_maxbytes'] = 'Цео број од 1 до 256, или ништа.';
$string['error_maxsteps'] = 'Упишите цео број од 1 до 80 или оставите празно.';
$string['error_nohalt'] = 'Узорно решење се не зауставља на сваком тесту у задатој граници.';
$string['error_nointerrupt'] = 'Програм не прима ниједан прекид: постави вектор, дозволи прекиде и задај тајмер или догађај.';
$string['error_nothing'] = 'Захтевајте бар једну ствар.';
$string['error_solution'] = 'Узорно решење не може да се асемблира. Јави наставнику.';
$string['error_start'] = 'Почетна подешавања нису исправна.';
$string['error_stockcount'] = 'Задајте од 1 до {$a} делова.';
$string['error_stockline'] = 'Нема таквог дела: {$a}';
$string['error_testcount'] = 'Највише {$a} тестова.';
$string['error_testline'] = 'Ред {$a} није тест.';
$string['error_timer'] = 'Цео број од 0 до 255.';
$string['error_to'] = 'Ова основа овде не може да се користи.';
$string['error_unsolvable'] = 'Од ових делова не може да се склопи исправан рачунар за ове захтеве.';
$string['error_value'] = 'Ово није број у изабраној основи који стаје.';
$string['error_value2'] = 'Ово није број у изабраној основи који стаје.';
$string['error_watch'] = 'Изабери шта се пореди.';
$string['error_watchmemory'] = 'Адресе од 0 до 255, раздвојене зарезима.';
$string['error_width'] = 'Ширина мора бити цео број од 2 до 32.';
$string['errorline'] = 'Ред {$а->лине}: {$а->мессаге}';
$string['eventbutton'] = 'Дугме се притиска после {$a} инструкција.';
$string['eventkey'] = 'Тастер {$а->кеy} се притиска после {$а->ат} инструкција.';
$string['fault_battery_dead'] = 'Празна CMOS батерија';
$string['fault_cooler_fan'] = 'Заустављен вентилатор хладњака';
$string['fault_disk_cable'] = 'Неисправан кабл диска';
$string['fault_disk_failing'] = 'Диск који отказује';
$string['fault_gpu_dead'] = 'Мртва графичка карта';
$string['fault_psu_dead'] = 'Мртво напајање';
$string['fault_psu_weak'] = 'Слабо напајање (низак напон 12 В)';
$string['fault_ram_bad'] = 'Неисправна меморија';
$string['maxbytes'] = 'Програм сме да заузме највише {$a} бајтова.';
$string['mode_add'] = 'A + B у задатој ширини';
$string['mode_base'] = 'Претварање у другу основу';
$string['mode_signed'] = 'Битови у декадни број са знаком';
$string['mode_sub'] = 'A − B у задатој ширини';
$string['mode_twos'] = 'Број са знаком у комплемент двојке';
$string['overflow'] = 'Флег прекорачења';
$string['pleaseenteranswer'] = 'Одговорите на све делове.';
$string['pluginname'] = 'ArchLab';
$string['pluginname_help'] = 'Питања о рачунарским системима која се проверавају на серверу: претварање бројева и аритметика, програми за процесор ARC-8 и механизам прекида.';
$string['pluginnameadding'] = 'Додавање ArchLab питања';
$string['pluginnameediting'] = 'Уређивање ArchLab питања';
$string['pluginnamesummary'] = 'Питања о рачунарским системима, проверавају се на серверу.';
$string['privacy:metadata'] = 'ArchLab тип питања не чува личне податке.';
$string['programtoolong'] = 'Програм је дужи него што је дозвољено.';
$string['testspassed'] = 'Прошли тестови: {$а->ригхт} од {$а->тотал}.';
$string['timerevery'] = 'Тајмер прекида на сваких {$a} инструкција.';
$string['type_bios_state'] = 'BIOS подешавања';
$string['type_build'] = 'Склапање рачунара';
$string['type_convert'] = 'Претварање бројева и аритметика';
$string['type_cpu_run'] = 'Напиши ARC-8 програм';
$string['type_fault_id'] = 'Проналажење квара';
$string['type_irq_trace'] = 'Механизам прекида';
