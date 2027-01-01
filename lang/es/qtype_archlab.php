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
 * Strings for component 'qtype_archlab', language 'es'.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Pistas de Lab Tutor';
$string['aihints_desc'] = 'Permitir que los estudiantes pidan pistas progresivas a Lab Tutor en esta pregunta';
$string['aihints_help'] = 'Cuando está activado y la extensión opcional Lab Tutor (local_labtutor) está activa en el sitio, los estudiantes pueden pedir pistas progresivas sin ver la solución.';
$string['answer_access'] = '¿Permitido?';
$string['answer_assembly'] = 'Ensamblado: {$a}';
$string['answer_base'] = 'Respuesta en base {$a}';
$string['answer_decimal'] = 'Respuesta (decimal)';
$string['answer_diagnosis'] = 'El componente defectuoso: {$a}';
$string['answer_faults'] = 'Número de fallos de página';
$string['answer_flags'] = 'Banderas guardadas en la pila';
$string['answer_frames'] = 'Páginas en los marcos al final (marco 1 primero, - si está vacío)';
$string['answer_hits'] = 'Número de aciertos de caché';
$string['answer_mode'] = 'Modo del archivo después (tres dígitos octales)';
$string['answer_order'] = 'Orden en que se ejecutan los procesos (nombres separados por comas)';
$string['answer_pc'] = 'Contador de programa guardado en la pila';
$string['answer_physical'] = 'Dirección física (decimal, 0x hexadecimal o la palabra fault)';
$string['answer_program'] = 'Su programa ARC-8';
$string['answer_report'] = 'Explicación: {$a}';
$string['answer_settings'] = 'Ajustes: {$a}';
$string['answer_sp'] = 'SP cuando comienza el manejador';
$string['answer_step'] = 'Paso {$a}';
$string['answer_turn'] = 'Tiempo total de retorno';
$string['answer_wait'] = 'Tiempo total de espera';
$string['carry'] = 'Bandera de acarreo (carry/borrow)';
$string['checkaskflags'] = 'Preguntar las banderas guardadas';
$string['checkaskorder'] = 'Preguntar el orden de los pasos';
$string['checkaskpc'] = 'Preguntar el contador de programa guardado';
$string['checkasksp'] = 'Preguntar el puntero de pila';
$string['checkassembly'] = 'Ensamblaje';
$string['checkassembly_free'] = 'Libre';
$string['checkassembly_guided'] = 'Guiado';
$string['checkbootable'] = 'Puede arrancar desde';
$string['checkbootfirst'] = 'Primero en arrancar desde';
$string['checkbootsfrom'] = 'El ordenador arranca desde';
$string['checkbudget'] = 'Presupuesto';
$string['checkcase'] = 'Caja';
$string['checkevents'] = 'Eventos de los dispositivos';
$string['checkevents_note'] = 'Un evento por línea: número de instrucciones ejecutadas, luego "button", "key A" o "key #32" (código del carácter).';
$string['checkfault'] = 'El fallo';
$string['checkflags'] = 'Preguntar también las banderas de acarreo y desbordamiento';
$string['checkfrom'] = 'Base de los números dados';
$string['checkheader'] = 'ArchLab: comprobación';
$string['checkmaxbytes'] = 'Programa más largo en bytes (vacío: sin límite)';
$string['checkmaxsteps'] = 'Máximo de pasos para la segunda nota (vacío: ninguno)';
$string['checkmode'] = 'Qué se comprueba';
$string['checkmusthave'] = 'Debe tener';
$string['checkoverclock'] = 'El procesador admite overclocking';
$string['checkports'] = 'Puertos que deben funcionar';
$string['checkprogram'] = 'Programa con manejador de interrupción';
$string['checkpurpose'] = 'Propósito';
$string['checkpurpose_none'] = 'No indicado';
$string['checkreport'] = 'Pedir una explicación (la lee el profesor; no se califica automáticamente)';
$string['checkrequire'] = 'Qué debe configurar el estudiante';
$string['checkrequire_any'] = 'No importa';
$string['checksetup'] = 'Componentes ya instalados';
$string['checksetup_note'] = 'Uno por línea como componente@lugar, para una tarea de diagnóstico; déjelo vacío para empezar sin nada.';
$string['checksolution'] = 'Solución modelo';
$string['checkstable'] = 'El ordenador debe funcionar de forma estable';
$string['checkstart'] = 'Ajustes iniciales (JSON, opcional)';
$string['checkstart_note'] = 'Por ejemplo {"secureBoot": true, "boot": ["disk", "usb", "optical", "network"]}. Lo que se omita conserva su valor por defecto.';
$string['checksteporder'] = 'Se evalúa el orden de los pasos';
$string['checkstock'] = 'Componentes que recibe el estudiante';
$string['checkstock_note'] = 'Un id de componente por línea, tantas líneas como piezas. IDs conocidos: {$a}';
$string['checktests'] = 'Pruebas';
$string['checktests_note'] = 'Una prueba por línea, por ejemplo "200=2 201=3 keys=ok": bytes de memoria fijados antes de empezar, luego los caracteres en el teclado. "-" es una prueba que no fija nada; sin líneas se ejecuta una prueba así.';
$string['checktimer'] = 'Interrupción de temporizador cada N instrucciones (0: desactivado)';
$string['checkto'] = 'Base de la respuesta';
$string['checktype'] = 'Tipo de comprobación';
$string['checkunsigned'] = 'El sistema no está firmado';
$string['checkvalue'] = 'Número dado (A)';
$string['checkvalue2'] = 'Segundo número (B)';
$string['checkvirt'] = 'El procesador soporta virtualización';
$string['checkwatcha'] = 'Comparar registro A';
$string['checkwatchb'] = 'Comparar registro B';
$string['checkwatchmemory'] = 'Comparar estas direcciones de memoria';
$string['checkwatchoutput'] = 'Comparar lo escrito en pantalla';
$string['checkwidth'] = 'Ancho en bits';
$string['checkxmp'] = 'La memoria tiene un perfil XMP';
$string['computer_laptop'] = 'Portátil con batería (4 GB, UEFI, disco de 256 GB)';
$string['computer_netbook'] = 'Netbook (1 GB, 32 bits, disco de 32 GB)';
$string['computer_new'] = 'Ordenador nuevo (8 GB, UEFI, TPM, disco vacío de 500 GB)';
$string['computer_office'] = 'Ordenador de oficina con OS-W 10 y datos, y un segundo disco vacío';
$string['computer_old'] = 'Ordenador antiguo (4 GB, legacy, sin TPM, disco MBR de 160 GB)';
$string['correctansweris'] = 'La respuesta correcta es: {$a}';
$string['error_alreadymet'] = 'Todas las aserciones ya se cumplen antes de que el estudiante haga nada.';
$string['error_asks'] = 'Pregunte al menos una cosa.';
$string['error_assertion'] = 'La línea {$a} no es una aserción conocida.';
$string['error_bios_unsolvable'] = 'Estos ajustes no pueden cumplir los requisitos en este ordenador.';
$string['error_budget'] = 'Escriba una cantidad, por ejemplo 900 o 900.50.';
$string['error_checkcount'] = 'Indique de 1 a {$a} aserciones.';
$string['error_command'] = 'Línea {$a->line} rechazada: {$a->reason}';
$string['error_commandcount'] = 'Indique de 1 a {$a} comandos.';
$string['error_eventcount'] = 'Como máximo {$a} eventos.';
$string['error_eventline'] = 'La línea {$a} no es un evento.';
$string['error_from'] = 'Esta base no se puede usar aquí.';
$string['error_fspath'] = 'El archivo preguntado no está en la lista.';
$string['error_fsuser'] = 'El usuario no está en la lista de usuarios.';
$string['error_maxbytes'] = 'Un número entero de 1 a 256, o vacío.';
$string['error_maxsteps'] = 'Escriba un número entero de 1 a 80, o déjelo vacío.';
$string['error_nohalt'] = 'La solución modelo no se detiene en todas las pruebas dentro del límite.';
$string['error_nointerrupt'] = 'El programa no recibe ninguna interrupción: fije el vector, habilite las interrupciones e indique un temporizador o un evento.';
$string['error_nothing'] = 'Exija al menos una condición.';
$string['error_scene_fs'] = 'Los archivos no son correctos: revise rutas, nombres, modos y comandos.';
$string['error_scene_memory'] = 'Estos valores no son aceptables: revise rangos, potencias de dos y listas.';
$string['error_scene_sched'] = 'Los procesos no son correctos: de 1 a 8 líneas, nombres distintos, llegada 0 a 100, ráfaga 1 a 30, prioridad 0 a 9, quantum 1 a 10.';
$string['error_setup'] = 'Algunos de estos componentes no encajan o dos líneas nombran el mismo lugar.';
$string['error_setupright'] = 'Con estos componentes el ordenador ya funciona correctamente.';
$string['error_solution'] = 'No se puede ensamblar la solución modelo. Avise a su profesor.';
$string['error_start'] = 'Los ajustes iniciales no son correctos.';
$string['error_stockcount'] = 'Indique de 1 a {$a} componentes.';
$string['error_stockline'] = 'No existe ese componente: {$a}';
$string['error_testcount'] = 'Como máximo {$a} pruebas.';
$string['error_testline'] = 'La línea {$a} no es una prueba.';
$string['error_timer'] = 'Un número entero de 0 a 255.';
$string['error_to'] = 'Esta base no se puede usar aquí.';
$string['error_toomanylines'] = 'Como máximo {$a} líneas.';
$string['error_unmet'] = 'La solución no cumple la aserción de la línea {$a}.';
$string['error_unsolvable'] = 'No se puede montar ningún ordenador válido con estos componentes para estos requisitos.';
$string['error_value'] = 'Este no es un número válido en la base elegida.';
$string['error_value2'] = 'Este no es un número válido en la base elegida.';
$string['error_watch'] = 'Elija algo para comparar.';
$string['error_watchmemory'] = 'Direcciones de 0 a 255, separadas por comas.';
$string['error_width'] = 'El ancho debe ser un número entero de 2 a 32.';
$string['errorline'] = 'Línea {$a->line}: {$a->message}';
$string['eventbutton'] = 'El botón se pulsa tras {$a} instrucciones.';
$string['eventkey'] = 'La tecla {$a->key} se pulsa tras {$a->at} instrucciones.';
$string['fault_battery_dead'] = 'Pila CMOS agotada';
$string['fault_cooler_fan'] = 'Ventilador detenido';
$string['fault_disk_cable'] = 'Cable de disco defectuoso';
$string['fault_disk_failing'] = 'Disco fallando';
$string['fault_gpu_dead'] = 'Tarjeta gráfica averiada';
$string['fault_psu_dead'] = 'Fuente de alimentación averiada';
$string['fault_psu_weak'] = 'Fuente de alimentación débil (12 V bajos)';
$string['fault_ram_bad'] = 'Memoria defectuosa';
$string['fsaccess'] = 'Acceso';
$string['fsaskaccess'] = 'Preguntar si un usuario puede realizar una acción';
$string['fsaskmode'] = 'Preguntar el modo después';
$string['fsnodes'] = 'Archivos';
$string['fsnodes_note'] = 'Uno por línea: ruta, f o d, propietario, grupo, modo (tres dígitos octales). Por ejemplo /srv/a.txt f ana staff 640.';
$string['fsops'] = 'Comandos';
$string['fsops_note'] = 'chmod ruta modo (octal o como u+x,g-w) o chown ruta propietario grupo, con guion para lo que no cambia.';
$string['fspath'] = 'Archivo preguntado';
$string['fsuser'] = 'Usuario';
$string['fsusers'] = 'Usuarios';
$string['fsusers_note'] = 'Uno por línea: nombre, dos puntos y los grupos. Por ejemplo marko: dev staff. root puede omitirse.';
$string['loadpreset'] = 'Cargar plantilla';
$string['machinechecks'] = 'Qué debe cumplirse al final';
$string['machinechecks_note'] = 'Una aserción por línea; cada una vale igual. Por ejemplo: installed osw_11, table d1 gpt, user osw_11 ana, minlength osw_11 8, kept data.';
$string['machinecomputer'] = 'Ordenador';
$string['machinesetup'] = 'Comandos ejecutados antes de que empiece el estudiante';
$string['machinesetup_note'] = 'Opcional, uno por línea, por ejemplo para partir de un sistema instalado. Los comandos figuran en la documentación de filter_archlab (docs/SEMANTICS.md).';
$string['machineshow'] = 'Mostrar las aserciones al estudiante';
$string['machinesolution'] = 'Una solución correcta';
$string['machinesolution_note'] = 'Un comando por línea, por ejemplo fw bootfirst usb, boot usb osw_11, table d1 gpt. Debe cumplir todas las aserciones; el estudiante nunca la recibe.';
$string['maxbytes'] = 'El programa puede ocupar como máximo {$a} bytes.';
$string['mode_add'] = 'A + B en un ancho dado';
$string['mode_base'] = 'Conversión a otra base';
$string['mode_signed'] = 'Bits a número decimal con signo';
$string['mode_sub'] = 'A − B en un ancho dado';
$string['mode_twos'] = 'Número con signo a complemento a dos';
$string['overflow'] = 'Bandera de desbordamiento (overflow)';
$string['pageaddress'] = 'Dirección lógica';
$string['pagealgo'] = 'Regla de reemplazo';
$string['pageblock'] = 'Tamaño de bloque en direcciones (potencia de dos)';
$string['pageframes'] = 'Número de marcos (1 a 8)';
$string['pagelines'] = 'Líneas de caché (potencia de dos)';
$string['pagelist'] = 'Páginas usadas o direcciones leídas, separadas por espacios';
$string['pagesize'] = 'Tamaño de página en bytes (potencia de dos, 16 a 4096)';
$string['pagetable'] = 'Marco de cada página, guion si no está en memoria';
$string['pagetool'] = 'Qué se pregunta';
$string['pageways'] = 'Líneas por conjunto (1 es correspondencia directa)';
$string['pleaseenteranswer'] = 'Por favor, responda a cada parte.';
$string['pluginname'] = 'ArchLab';
$string['pluginname_help'] = 'Preguntas sobre sistemas informáticos comprobadas en el servidor: conversiones numéricas y aritmética, programas para el procesador ARC-8, interrupciones, montaje de ordenadores, BIOS, diagnóstico de fallos, planificación de procesos, reemplazo de páginas, cachés y permisos de archivos.';
$string['pluginnameadding'] = 'Añadir una pregunta ArchLab';
$string['pluginnameediting'] = 'Editar una pregunta ArchLab';
$string['pluginnamesummary'] = 'Preguntas sobre sistemas informáticos, comprobadas en el servidor.';
$string['presettools'] = 'Empezar desde plantilla';
$string['privacy:metadata'] = 'El tipo de pregunta ArchLab no almacena ningún dato personal.';
$string['programtoolong'] = 'El programa supera la longitud permitida.';
$string['report'] = 'Explique qué hizo y por qué';
$string['report_model'] = '(su explicación, leída por el profesor)';
$string['sched_note'] = 'El tiempo se cuenta en unidades enteras. El tiempo de espera es fin menos llegada menos ráfaga, el tiempo de retorno es fin menos llegada. En caso de empate gana el proceso que aparece primero en la lista. Cuando el procesador está inactivo, no se incluye en el orden.';
$string['sched_quantum'] = 'El quantum de tiempo es {$a}.';
$string['sched_statement'] = 'Los procesos se planifican según esta regla: {$a->algo}. {$a->quantum}';
$string['schedalgo'] = 'Regla';
$string['schedaskorder'] = 'Preguntar el orden de ejecución';
$string['schedaskturn'] = 'Preguntar el tiempo total de retorno';
$string['schedaskwait'] = 'Preguntar el tiempo total de espera';
$string['schedprocs'] = 'Procesos';
$string['schedprocs_note'] = 'Un proceso por línea: nombre, llegada, ráfaga y prioridad. La prioridad es opcional, un número menor se ejecuta antes. Como máximo 8 procesos; nombres con minúsculas, dígitos y guiones bajos.';
$string['schedquantum'] = 'Quantum de tiempo (round robin)';
$string['stmt_access'] = '¿Puede {$a->user} usar el acceso {$a->access} en {$a->path}?';
$string['stmt_cache'] = 'Una caché de {$a->lines} líneas en conjuntos de {$a->ways}, bloques de {$a->block} direcciones, regla {$a->algo}. Comienza vacía. Direcciones leídas: {$a->list}.';
$string['stmt_commands'] = 'Estos comandos se ejecutan en orden:';
$string['stmt_mode'] = '¿Cuál es el modo de {$a} después?';
$string['stmt_paging'] = 'Regla: {$a->algo}. {$a->frames} marcos, vacíos al principio. Las páginas se usan en este orden: {$a->refs}.';
$string['stmt_translate'] = 'El tamaño de página es {$a->size} bytes. El marco de cada página, empezando por la página 0, guion si no está en memoria: {$a->table}. Dirección lógica: {$a->address}.';
$string['testspassed'] = 'Pruebas superadas: {$a->right} de {$a->total}.';
$string['timerevery'] = 'El temporizador interrumpe cada {$a} instrucciones.';
$string['tryscenario'] = 'Probar escenario';
$string['type_bios_state'] = 'Configuración de BIOS';
$string['type_build'] = 'Montaje de ordenador';
$string['type_convert'] = 'Conversión numérica y aritmética';
$string['type_cpu_run'] = 'Escribir un programa ARC-8';
$string['type_fault_id'] = 'Encontrar un fallo';
$string['type_fs_perm'] = 'Permisos de archivos';
$string['type_irq_trace'] = 'Mecanismo de una interrupción';
$string['type_machine_state'] = 'Instalación y configuración de un sistema operativo';
$string['type_paging'] = 'Memoria: páginas y caché';
$string['type_schedule'] = 'Planificación de procesos';
