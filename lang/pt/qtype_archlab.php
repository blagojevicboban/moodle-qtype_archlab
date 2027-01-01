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
 * Strings for component 'qtype_archlab', language 'pt'.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Dicas do Lab Tutor';
$string['aihints_desc'] = 'Permitir que os estudantes peçam dicas progressivas ao Lab Tutor nesta questão';
$string['aihints_help'] = 'Quando ativado e o plugin opcional Lab Tutor (local_labtutor) estiver ativo no site, os estudantes podem pedir dicas progressivas sem ver a solução.';
$string['answer_access'] = 'Permitido?';
$string['answer_assembly'] = 'Montado: {$a}';
$string['answer_base'] = 'Resposta na base {$a}';
$string['answer_decimal'] = 'Resposta (decimal)';
$string['answer_diagnosis'] = 'O componente defeituoso: {$a}';
$string['answer_faults'] = 'Número de faltas de página';
$string['answer_flags'] = 'Flags salvas na pilha';
$string['answer_frames'] = 'Páginas nos quadros ao final (quadro 1 primeiro, - para vazio)';
$string['answer_hits'] = 'Número de acertos de cache';
$string['answer_mode'] = 'Modo do arquivo depois (três dígitos octais)';
$string['answer_order'] = 'Ordem em que os processos executam (nomes separados por vírgulas)';
$string['answer_pc'] = 'Contador de programa salvo na pilha';
$string['answer_physical'] = 'Endereço físico (decimal, 0x hexadecimal ou a palavra fault)';
$string['answer_program'] = 'Seu programa ARC-8';
$string['answer_report'] = 'Explicação: {$a}';
$string['answer_settings'] = 'Configurações: {$a}';
$string['answer_sp'] = 'SP quando o manipulador inicia';
$string['answer_step'] = 'Passo {$a}';
$string['answer_turn'] = 'Tempo total de retorno';
$string['answer_wait'] = 'Tempo total de espera';
$string['carry'] = 'Flag de vai-um (carry/borrow)';
$string['checkaskflags'] = 'Perguntar as flags salvas';
$string['checkaskorder'] = 'Perguntar a ordem dos passos';
$string['checkaskpc'] = 'Perguntar o contador de programa salvo';
$string['checkasksp'] = 'Perguntar o ponteiro de pilha';
$string['checkassembly'] = 'Montagem';
$string['checkassembly_free'] = 'Livre';
$string['checkassembly_guided'] = 'Guiada';
$string['checkbootable'] = 'Pode inicializar de';
$string['checkbootfirst'] = 'Primeiro a inicializar de';
$string['checkbootsfrom'] = 'O computador inicializa de';
$string['checkbudget'] = 'Orçamento';
$string['checkcase'] = 'Gabinete';
$string['checkevents'] = 'Eventos dos dispositivos';
$string['checkevents_note'] = 'Um evento por linha: número de instruções concluídas, depois "button", "key A" ou "key #32" (código do caractere).';
$string['checkfault'] = 'O defeito';
$string['checkflags'] = 'Perguntar também as flags carry e overflow';
$string['checkfrom'] = 'Base do(s) número(s) dado(s)';
$string['checkheader'] = 'ArchLab: verificação';
$string['checkmaxbytes'] = 'Programa mais longo em bytes (vazio: sem limite)';
$string['checkmaxsteps'] = 'Máximo de passos para a segunda nota (vazio: nenhum)';
$string['checkmode'] = 'O que é verificado';
$string['checkmusthave'] = 'Deve ter';
$string['checkoverclock'] = 'O processador suporta overclock';
$string['checkports'] = 'Portas que devem funcionar';
$string['checkprogram'] = 'Programa com manipulador de interrupção';
$string['checkpurpose'] = 'Finalidade';
$string['checkpurpose_none'] = 'Não informada';
$string['checkreport'] = 'Pedir uma explicação (lida pelo professor; não avaliada automaticamente)';
$string['checkrequire'] = 'O que o estudante deve configurar';
$string['checkrequire_any'] = 'Tanto faz';
$string['checksetup'] = 'Peças já instaladas';
$string['checksetup_note'] = 'Uma por linha como peça@local, para tarefa de encontrar defeito; deixe vazio para começar sem nada.';
$string['checksolution'] = 'Solução modelo';
$string['checkstable'] = 'O computador deve funcionar de forma estável';
$string['checkstart'] = 'Configurações iniciais (JSON, opcional)';
$string['checkstart_note'] = 'Por exemplo {"secureBoot": true, "boot": ["disk", "usb", "optical", "network"]}. O que for omitido mantém o valor padrão.';
$string['checksteporder'] = 'A ordem dos passos é avaliada';
$string['checkstock'] = 'Peças que o estudante recebe';
$string['checkstock_note'] = 'Um id de peça por linha, tantas linhas quantas peças houver. IDs conhecidos: {$a}';
$string['checktests'] = 'Testes';
$string['checktests_note'] = 'Um teste por linha, por exemplo "200=2 201=3 keys=ok": bytes de memória definidos antes do início, depois os caracteres aguardando no teclado. "-" é um teste que nada define; sem linhas executa-se um teste assim.';
$string['checktimer'] = 'Interrupção de temporizador a cada N instruções (0: desligado)';
$string['checkto'] = 'Base da resposta';
$string['checktype'] = 'Tipo de verificação';
$string['checkunsigned'] = 'O sistema não é assinado';
$string['checkvalue'] = 'Número dado (A)';
$string['checkvalue2'] = 'Segundo número (B)';
$string['checkvirt'] = 'O processador suporta virtualização';
$string['checkwatcha'] = 'Comparar registrador A';
$string['checkwatchb'] = 'Comparar registrador B';
$string['checkwatchmemory'] = 'Comparar estes endereços de memória';
$string['checkwatchoutput'] = 'Comparar o que é escrito na tela';
$string['checkwidth'] = 'Largura em bits';
$string['checkxmp'] = 'A memória possui perfil XMP';
$string['computer_laptop'] = 'Notebook na bateria (4 GB, UEFI, disco de 256 GB)';
$string['computer_netbook'] = 'Netbook (1 GB, 32 bits, disco de 32 GB)';
$string['computer_new'] = 'Computador novo (8 GB, UEFI, TPM, disco vazio de 500 GB)';
$string['computer_office'] = 'Computador de escritório com OS-W 10 e dados, e um segundo disco vazio';
$string['computer_old'] = 'Computador antigo (4 GB, legacy, sem TPM, disco MBR de 160 GB)';
$string['correctansweris'] = 'A resposta correta é: {$a}';
$string['error_alreadymet'] = 'Todas as asserções já são verdadeiras antes de o estudante fazer qualquer coisa.';
$string['error_asks'] = 'Pergunte pelo menos uma coisa.';
$string['error_assertion'] = 'A linha {$a} não é uma asserção conhecida.';
$string['error_bios_unsolvable'] = 'Estas configurações não conseguem atender aos requisitos neste computador.';
$string['error_budget'] = 'Escreva um valor, por exemplo 900 ou 900.50.';
$string['error_checkcount'] = 'Informe de 1 a {$a} asserções.';
$string['error_command'] = 'Linha {$a->line} recusada: {$a->reason}';
$string['error_commandcount'] = 'Informe de 1 a {$a} comandos.';
$string['error_eventcount'] = 'No máximo {$a} eventos.';
$string['error_eventline'] = 'A linha {$a} não é um evento.';
$string['error_from'] = 'Esta base não pode ser usada aqui.';
$string['error_fspath'] = 'O arquivo perguntado não está na lista.';
$string['error_fsuser'] = 'O usuário não está na lista de usuários.';
$string['error_maxbytes'] = 'Um número inteiro de 1 a 256, ou vazio.';
$string['error_maxsteps'] = 'Escreva um número inteiro de 1 a 80, ou deixe vazio.';
$string['error_nohalt'] = 'A solução modelo não termina dentro do limite em todos os testes.';
$string['error_nointerrupt'] = 'O programa não recebe nenhuma interrupção: defina o vetor, habilite interrupções e informe um temporizador ou evento.';
$string['error_nothing'] = 'Exija pelo menos uma condição.';
$string['error_scene_fs'] = 'Os arquivos não estão certos: verifique caminhos, nomes, modos e comandos.';
$string['error_scene_memory'] = 'Estes valores não são aceitáveis: verifique intervalos, potências de dois e listas.';
$string['error_scene_sched'] = 'Os processos não estão certos: 1 a 8 linhas, nomes distintos, chegada 0 a 100, duração 1 a 30, prioridade 0 a 9, quantum 1 a 10.';
$string['error_setup'] = 'Algumas destas peças não cabem ou duas linhas indicam o mesmo local.';
$string['error_setupright'] = 'Com estas peças o computador já está correto.';
$string['error_solution'] = 'A solução modelo não pôde ser montada. Avise seu professor.';
$string['error_start'] = 'As configurações iniciais não estão corretas.';
$string['error_stockcount'] = 'Informe de 1 a {$a} peças.';
$string['error_stockline'] = 'Não existe essa peça: {$a}';
$string['error_testcount'] = 'No máximo {$a} testes.';
$string['error_testline'] = 'A linha {$a} não é um teste.';
$string['error_timer'] = 'Um número inteiro de 0 a 255.';
$string['error_to'] = 'Esta base não pode ser usada aqui.';
$string['error_toomanylines'] = 'No máximo {$a} linhas.';
$string['error_unmet'] = 'A solução não atende à asserção na linha {$a}.';
$string['error_unsolvable'] = 'Nenhum computador válido pode ser montado com estas peças para estes requisitos.';
$string['error_value'] = 'Este não é um número válido na base escolhida.';
$string['error_value2'] = 'Este não é um número válido na base escolhida.';
$string['error_watch'] = 'Escolha algo para comparar.';
$string['error_watchmemory'] = 'Endereços de 0 a 255, separados por vírgulas.';
$string['error_width'] = 'A largura deve ser um número inteiro de 2 a 32.';
$string['errorline'] = 'Linha {$a->line}: {$a->message}';
$string['eventbutton'] = 'O botão é pressionado após {$a} instruções.';
$string['eventkey'] = 'A tecla {$a->key} é pressionada após {$a->at} instruções.';
$string['fault_battery_dead'] = 'Bateria CMOS descarregada';
$string['fault_cooler_fan'] = 'Ventoinha parada';
$string['fault_disk_cable'] = 'Cabo de disco defeituoso';
$string['fault_disk_failing'] = 'Disco falhando';
$string['fault_gpu_dead'] = 'Placa de vídeo queimada';
$string['fault_psu_dead'] = 'Fonte de alimentação queimada';
$string['fault_psu_weak'] = 'Fonte de alimentação fraca (12 V baixo)';
$string['fault_ram_bad'] = 'Memória defeituosa';
$string['fsaccess'] = 'Acesso';
$string['fsaskaccess'] = 'Perguntar se um usuário pode fazer algo';
$string['fsaskmode'] = 'Perguntar o modo depois';
$string['fsnodes'] = 'Arquivos';
$string['fsnodes_note'] = 'Um por linha: caminho, f ou d, proprietário, grupo, modo (três dígitos octais). Por exemplo /srv/a.txt f ana staff 640.';
$string['fsops'] = 'Comandos';
$string['fsops_note'] = 'chmod caminho modo (octal ou como u+x,g-w) ou chown caminho proprietário grupo, com hífen para o que permanece.';
$string['fspath'] = 'Arquivo perguntado';
$string['fsuser'] = 'Usuário';
$string['fsusers'] = 'Usuários';
$string['fsusers_note'] = 'Um por linha: nome, dois-pontos e os grupos. Por exemplo marko: dev staff. root pode ser omitido.';
$string['loadpreset'] = 'Carregar modelo';
$string['machinechecks'] = 'O que deve ser verdadeiro ao final';
$string['machinechecks_note'] = 'Uma asserção por linha; cada uma vale parte igual da nota. Por exemplo: installed osw_11, table d1 gpt, user osw_11 ana, minlength osw_11 8, kept data.';
$string['machinecomputer'] = 'Computador';
$string['machinesetup'] = 'Comandos executados antes de o estudante começar';
$string['machinesetup_note'] = 'Opcional, um por linha, por exemplo para começar de um sistema instalado. Os comandos estão na documentação do filter_archlab (docs/SEMANTICS.md).';
$string['machineshow'] = 'Mostrar as asserções ao estudante';
$string['machinesolution'] = 'Uma solução correta';
$string['machinesolution_note'] = 'Um comando por linha, por exemplo fw bootfirst usb, boot usb osw_11, table d1 gpt. Deve atender a todas as asserções; o estudante nunca a recebe.';
$string['maxbytes'] = 'O programa pode ocupar no máximo {$a} bytes.';
$string['mode_add'] = 'A + B em uma largura dada';
$string['mode_base'] = 'Conversão para outra base';
$string['mode_signed'] = 'Bits para número decimal com sinal';
$string['mode_sub'] = 'A − B em uma largura dada';
$string['mode_twos'] = 'Número com sinal para complemento de dois';
$string['overflow'] = 'Flag de estouro (overflow)';
$string['pageaddress'] = 'Endereço lógico';
$string['pagealgo'] = 'Regra de substituição';
$string['pageblock'] = 'Tamanho do bloco em endereços (potência de dois)';
$string['pageframes'] = 'Número de quadros (1 a 8)';
$string['pagelines'] = 'Linhas de cache (potência de dois)';
$string['pagelist'] = 'Páginas usadas ou endereços lidos, separados por espaços';
$string['pagesize'] = 'Tamanho da página em bytes (potência de dois, 16 a 4096)';
$string['pagetable'] = 'Quadro de cada página, hífen se não estiver na memória';
$string['pagetool'] = 'O que é perguntado';
$string['pageways'] = 'Linhas por conjunto (1 é mapeamento direto)';
$string['pleaseenteranswer'] = 'Por favor, responda a todas as partes.';
$string['pluginname'] = 'ArchLab';
$string['pluginname_help'] = 'Questões sobre sistemas computacionais verificadas no servidor: conversões numéricas e aritmética, programas para o processador ARC-8, interrupções, montagem de computador, BIOS, diagnóstico de falhas, escalonamento de processos, substituição de páginas, caches e permissões de arquivos.';
$string['pluginnameadding'] = 'Adicionando uma questão ArchLab';
$string['pluginnameediting'] = 'Editando uma questão ArchLab';
$string['pluginnamesummary'] = 'Questões sobre sistemas computacionais, verificadas no servidor.';
$string['presettools'] = 'Começar de um modelo';
$string['privacy:metadata'] = 'O tipo de questão ArchLab não armazena nenhum dado pessoal.';
$string['programtoolong'] = 'O programa excede o tamanho permitido.';
$string['report'] = 'Explique o que você fez e por quê';
$string['report_model'] = '(sua explicação, lida pelo professor)';
$string['sched_note'] = 'O tempo é contado em unidades inteiras. Tempo de espera é término menos chegada menos rajada; tempo de retorno é término menos chegada. Em empate, vence o processo que aparece primeiro na lista. Quando o processador está ocioso, deixe-o fora da ordem.';
$string['sched_quantum'] = 'O quantum de tempo é {$a}.';
$string['sched_statement'] = 'Os processos são escalonados por esta regra: {$a->algo}. {$a->quantum}';
$string['schedalgo'] = 'Regra';
$string['schedaskorder'] = 'Perguntar a ordem de execução';
$string['schedaskturn'] = 'Perguntar o tempo total de retorno';
$string['schedaskwait'] = 'Perguntar o tempo total de espera';
$string['schedprocs'] = 'Processos';
$string['schedprocs_note'] = 'Um processo por linha: nome, chegada, rajada e prioridade. A prioridade é opcional, número menor executa primeiro. No máximo 8 processos; nomes com letras minúsculas, dígitos e sublinhados.';
$string['schedquantum'] = 'Quantum de tempo (round robin)';
$string['stmt_access'] = 'Pode {$a->user} usar o acesso {$a->access} em {$a->path}?';
$string['stmt_cache'] = 'Uma cache de {$a->lines} linhas em conjuntos de {$a->ways}, blocos de {$a->block} endereços, regra {$a->algo}. Começa vazia. Endereços lidos: {$a->list}.';
$string['stmt_commands'] = 'Estes comandos são executados em ordem:';
$string['stmt_mode'] = 'Qual é o modo de {$a} depois?';
$string['stmt_paging'] = 'Regra: {$a->algo}. {$a->frames} quadros, vazios no início. As páginas são usadas nesta ordem: {$a->refs}.';
$string['stmt_translate'] = 'O tamanho da página é {$a->size} bytes. O quadro de cada página, página 0 primeiro, hífen se não estiver na memória: {$a->table}. Endereço lógico: {$a->address}.';
$string['testspassed'] = 'Testes aprovados: {$a->right} de {$a->total}.';
$string['timerevery'] = 'O temporizador interrompe a cada {$a} instruções.';
$string['tryscenario'] = 'Testar cenário';
$string['type_bios_state'] = 'Configuração do BIOS';
$string['type_build'] = 'Montagem de computador';
$string['type_convert'] = 'Conversão numérica e aritmética';
$string['type_cpu_run'] = 'Escrever um programa ARC-8';
$string['type_fault_id'] = 'Encontrar um defeito';
$string['type_fs_perm'] = 'Permissões de arquivos';
$string['type_irq_trace'] = 'Mecanismo de uma interrupção';
$string['type_machine_state'] = 'Instalação e configuração de sistema operacional';
$string['type_paging'] = 'Memória: páginas e cache';
$string['type_schedule'] = 'Escalonamento de processos';
