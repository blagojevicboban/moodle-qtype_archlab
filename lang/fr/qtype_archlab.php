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
 * Strings for component 'qtype_archlab', language 'fr'.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Indices Lab Tutor';
$string['aihints_desc'] = 'Autoriser les étudiants à demander des indices progressifs à Lab Tutor sur cette question';
$string['aihints_help'] = 'Lorsque cette option est activée et que le plugin facultatif Lab Tutor (local_labtutor) est actif sur le site, les étudiants peuvent demander des indices progressifs sans voir la solution.';
$string['answer_access'] = 'Autorisé ?';
$string['answer_assembly'] = 'Assemblé : {$a}';
$string['answer_base'] = 'Réponse en base {$a}';
$string['answer_decimal'] = 'Réponse (décimale)';
$string['answer_diagnosis'] = 'Le composant défectueux : {$a}';
$string['answer_faults'] = 'Nombre de défauts de page';
$string['answer_flags'] = 'Drapeaux sauvegardés sur la pile';
$string['answer_frames'] = 'Pages dans les cadres à la fin (cadre 1 en premier, - si vide)';
$string['answer_hits'] = 'Nombre de succès cache';
$string['answer_mode'] = 'Mode du fichier ensuite (trois chiffres octaux)';
$string['answer_order'] = 'Ordre d\'exécution des processus (noms séparés par des virgules)';
$string['answer_pc'] = 'Compteur de programme sauvegardé sur la pile';
$string['answer_physical'] = 'Adresse physique (décimal, 0x hexadécimal ou le mot fault)';
$string['answer_program'] = 'Votre programme ARC-8';
$string['answer_report'] = 'Explication : {$a}';
$string['answer_settings'] = 'Paramètres : {$a}';
$string['answer_sp'] = 'SP au démarrage du gestionnaire';
$string['answer_step'] = 'Étape {$a}';
$string['answer_turn'] = 'Temps de séjour total';
$string['answer_wait'] = 'Temps d\'attente total';
$string['carry'] = 'Indicateur de retenue (carry/borrow)';
$string['checkaskflags'] = 'Demander les drapeaux sauvegardés';
$string['checkaskorder'] = 'Demander l\'ordre des étapes';
$string['checkaskpc'] = 'Demander le compteur de programme sauvegardé';
$string['checkasksp'] = 'Demander le pointeur de pile';
$string['checkassembly'] = 'Assemblage';
$string['checkassembly_free'] = 'Libre';
$string['checkassembly_guided'] = 'Guidé';
$string['checkbootable'] = 'Peut démarrer depuis';
$string['checkbootfirst'] = 'Premier périphérique de démarrage';
$string['checkbootsfrom'] = 'L\'ordinateur démarre depuis';
$string['checkbudget'] = 'Budget';
$string['checkcase'] = 'Boîtier';
$string['checkevents'] = 'Événements des périphériques';
$string['checkevents_note'] = 'Un événement par ligne : nombre d\'instructions exécutées, puis "button", "key A" ou "key #32" (code du caractère).';
$string['checkfault'] = 'La panne';
$string['checkflags'] = 'Demander aussi les drapeaux retenue et débordement';
$string['checkfrom'] = 'Base du ou des nombres donnés';
$string['checkheader'] = 'ArchLab : vérification';
$string['checkmaxbytes'] = 'Programme le plus long en octets (vide : aucune limite)';
$string['checkmaxsteps'] = 'Nombre maximal d\'étapes pour la seconde note (vide : aucun)';
$string['checkmode'] = 'Ce qui est vérifié';
$string['checkmusthave'] = 'Doit contenir';
$string['checkoverclock'] = 'Le processeur peut être overclocké';
$string['checkports'] = 'Ports devant fonctionner';
$string['checkprogram'] = 'Programme avec gestionnaire d\'interruption';
$string['checkpurpose'] = 'Usage';
$string['checkpurpose_none'] = 'Non précisé';
$string['checkreport'] = 'Demander une explication (lue par l\'enseignant ; non notée automatiquement)';
$string['checkrequire'] = 'Ce que l\'étudiant doit régler';
$string['checkrequire_any'] = 'Peu importe';
$string['checksetup'] = 'Pièces déjà installées';
$string['checksetup_note'] = 'Une par ligne sous la forme pièce@emplacement, pour une tâche de diagnostic ; laisser vide pour partir de zéro.';
$string['checksolution'] = 'Solution modèle';
$string['checkstable'] = 'L\'ordinateur doit fonctionner de manière stable';
$string['checkstart'] = 'Paramètres initiaux (JSON, facultatif)';
$string['checkstart_note'] = 'Par exemple {"secureBoot": true, "boot": ["disk", "usb", "optical", "network"]}. Ce qui est omis conserve sa valeur par défaut.';
$string['checksteporder'] = 'L\'ordre des étapes est évalué';
$string['checkstock'] = 'Pièces fournies à l\'étudiant';
$string['checkstock_note'] = 'Un identifiant de pièce par ligne, autant de lignes que de pièces. Identifiants connus : {$a}';
$string['checktests'] = 'Tests';
$string['checktests_note'] = 'Un test par ligne, par ex. "200=2 201=3 keys=ok" : octets mémoire initialisés avant le démarrage, puis caractères en attente au clavier. "-" est un test sans initialisation ; sans ligne, un tel test est exécuté.';
$string['checktimer'] = 'Interruption minuterie toutes les N instructions (0 : désactivé)';
$string['checkto'] = 'Base de la réponse';
$string['checktype'] = 'Type de vérification';
$string['checkunsigned'] = 'Le système n\'est pas signé';
$string['checkvalue'] = 'Nombre donné (A)';
$string['checkvalue2'] = 'Second nombre (B)';
$string['checkvirt'] = 'Le processeur prend en charge la virtualisation';
$string['checkwatcha'] = 'Comparer le registre A';
$string['checkwatchb'] = 'Comparer le registre B';
$string['checkwatchmemory'] = 'Comparer ces adresses mémoire';
$string['checkwatchoutput'] = 'Comparer ce qui est écrit à l\'écran';
$string['checkwidth'] = 'Largeur en bits';
$string['checkxmp'] = 'La mémoire possède un profil XMP';
$string['computer_laptop'] = 'Portable sur batterie (4 Go, UEFI, disque 256 Go)';
$string['computer_netbook'] = 'Netbook (1 Go, 32 bits, disque 32 Go)';
$string['computer_new'] = 'Ordinateur neuf (8 Go, UEFI, TPM, disque vide 500 Go)';
$string['computer_office'] = 'Ordinateur de bureau avec OS-W 10 et données, et un second disque vide';
$string['computer_old'] = 'Ancien ordinateur (4 Go, legacy, sans TPM, disque MBR 160 Go)';
$string['correctansweris'] = 'La réponse correcte est : {$a}';
$string['error_alreadymet'] = 'Chaque assertion est déjà vraie avant que l\'étudiant ne fasse quoi que ce soit.';
$string['error_asks'] = 'Demandez au moins un élément.';
$string['error_assertion'] = 'La ligne {$a} n\'est pas une assertion connue.';
$string['error_bios_unsolvable'] = 'Ces paramètres ne peuvent pas satisfaire les exigences sur cet ordinateur.';
$string['error_budget'] = 'Saisissez un montant, par exemple 900 ou 900.50.';
$string['error_checkcount'] = 'Indiquez de 1 à {$a} assertions.';
$string['error_command'] = 'Ligne {$a->line} refusée : {$a->reason}';
$string['error_commandcount'] = 'Indiquez de 1 à {$a} commandes.';
$string['error_eventcount'] = 'Au plus {$a} événements.';
$string['error_eventline'] = 'La ligne {$a} n\'est pas un événement.';
$string['error_from'] = 'Cette base ne peut pas être utilisée ici.';
$string['error_fspath'] = 'Le fichier demandé ne figure pas dans la liste.';
$string['error_fsuser'] = 'L\'utilisateur ne figure pas dans la liste des utilisateurs.';
$string['error_maxbytes'] = 'Un entier de 1 à 256, ou vide.';
$string['error_maxsteps'] = 'Saisissez un entier de 1 à 80, ou laissez vide.';
$string['error_nohalt'] = 'La solution modèle ne s\'arrête pas dans la limite sur chaque test.';
$string['error_nointerrupt'] = 'Le programme ne reçoit aucune interruption : définissez le vecteur, activez les interruptions et fournissez une minuterie ou un événement.';
$string['error_nothing'] = 'Exigez au moins une condition.';
$string['error_scene_fs'] = 'Les fichiers ne sont pas corrects : vérifiez chemins, noms, modes et commandes.';
$string['error_scene_memory'] = 'Ces valeurs ne sont pas acceptables : vérifiez les plages, les puissances de deux et les listes.';
$string['error_scene_sched'] = 'Les processus ne sont pas corrects : 1 à 8 lignes, noms distincts, arrivée 0 à 100, durée 1 à 30, priorité 0 à 9, quantum 1 à 10.';
$string['error_setup'] = 'Certaines de ces pièces ne conviennent pas ou deux lignes désignent le même emplacement.';
$string['error_setupright'] = 'Avec ces pièces, l\'ordinateur fonctionne déjà correctement.';
$string['error_solution'] = 'La solution modèle ne peut pas être assemblée. Prévenez votre enseignant.';
$string['error_start'] = 'Les paramètres de départ ne sont pas corrects.';
$string['error_stockcount'] = 'Indiquez de 1 à {$a} pièces.';
$string['error_stockline'] = 'Aucune pièce de ce nom : {$a}';
$string['error_testcount'] = 'Au plus {$a} tests.';
$string['error_testline'] = 'La ligne {$a} n\'est pas un test.';
$string['error_timer'] = 'Un entier de 0 à 255.';
$string['error_to'] = 'Cette base ne peut pas être utilisée ici.';
$string['error_toomanylines'] = 'Au plus {$a} lignes.';
$string['error_unmet'] = 'La solution ne satisfait pas l\'assertion de la ligne {$a}.';
$string['error_unsolvable'] = 'Aucun ordinateur valide ne peut être assemblé avec ces pièces pour ces exigences.';
$string['error_value'] = 'Ce n\'est pas un nombre valide dans la base choisie.';
$string['error_value2'] = 'Ce n\'est pas un nombre valide dans la base choisie.';
$string['error_watch'] = 'Choisissez quelque chose à comparer.';
$string['error_watchmemory'] = 'Adresses de 0 à 255, séparées par des virgules.';
$string['error_width'] = 'La largeur doit être un entier de 2 à 32.';
$string['errorline'] = 'Ligne {$a->line} : {$a->message}';
$string['eventbutton'] = 'Le bouton est pressé après {$a} instructions.';
$string['eventkey'] = 'La touche {$a->key} est pressée après {$a->at} instructions.';
$string['fault_battery_dead'] = 'Pile CMOS déchargée';
$string['fault_cooler_fan'] = 'Ventilateur arrêté';
$string['fault_disk_cable'] = 'Câble de disque défectueux';
$string['fault_disk_failing'] = 'Disque défaillant';
$string['fault_gpu_dead'] = 'Carte graphique HS';
$string['fault_psu_dead'] = 'Alimentation HS';
$string['fault_psu_weak'] = 'Alimentation faible (12 V insuffisant)';
$string['fault_ram_bad'] = 'Mémoire défectueuse';
$string['fsaccess'] = 'Accès';
$string['fsaskaccess'] = 'Demander si un utilisateur peut effectuer une action';
$string['fsaskmode'] = 'Demander le mode ensuite';
$string['fsnodes'] = 'Fichiers';
$string['fsnodes_note'] = 'Un par ligne : chemin, f ou d, propriétaire, groupe, mode (trois chiffres octaux). Par ex. /srv/a.txt f ana staff 640.';
$string['fsops'] = 'Commandes';
$string['fsops_note'] = 'chmod chemin mode (octal ou ex. u+x,g-w) ou chown chemin propriétaire groupe, avec un tiret pour ce qui reste inchangé.';
$string['fspath'] = 'Fichier demandé';
$string['fsuser'] = 'Utilisateur';
$string['fsusers'] = 'Utilisateurs';
$string['fsusers_note'] = 'Un par ligne : nom, deux-points et groupes. Par ex. marko: dev staff. root peut être omis.';
$string['loadpreset'] = 'Charger le préréglage';
$string['machinechecks'] = 'Ce qui doit être vrai à la fin';
$string['machinechecks_note'] = 'Une assertion par ligne ; chacune vaut une part égale de la note. Par ex. : installed osw_11, table d1 gpt, user osw_11 ana, minlength osw_11 8, kept data.';
$string['machinecomputer'] = 'Ordinateur';
$string['machinesetup'] = 'Commandes exécutées avant le début de l\'étudiant';
$string['machinesetup_note'] = 'Facultatif, une par ligne, par ex. pour partir d\'un système installé. Les commandes sont listées dans la documentation de filter_archlab (docs/SEMANTICS.md).';
$string['machineshow'] = 'Afficher les assertions à l\'étudiant';
$string['machinesolution'] = 'Une solution correcte';
$string['machinesolution_note'] = 'Une commande par ligne, par ex. fw bootfirst usb, boot usb osw_11, table d1 gpt. Elle doit satisfaire toutes les assertions ; l\'étudiant ne la reçoit jamais.';
$string['maxbytes'] = 'Le programme peut occuper au plus {$a} octets.';
$string['mode_add'] = 'A + B sur une largeur donnée';
$string['mode_base'] = 'Conversion vers une autre base';
$string['mode_signed'] = 'Bits vers entier décimal signé';
$string['mode_sub'] = 'A − B sur une largeur donnée';
$string['mode_twos'] = 'Nombre signé vers complément à deux';
$string['overflow'] = 'Indicateur de débordement (overflow)';
$string['pageaddress'] = 'Adresse logique';
$string['pagealgo'] = 'Politique de remplacement';
$string['pageblock'] = 'Taille de bloc en adresses (puissance de deux)';
$string['pageframes'] = 'Nombre de cadres (1 à 8)';
$string['pagelines'] = 'Lignes de cache (puissance de deux)';
$string['pagelist'] = 'Pages utilisées ou adresses lues, séparées par des espaces';
$string['pagesize'] = 'Taille de page en octets (puissance de deux, 16 à 4096)';
$string['pagetable'] = 'Cadre de chaque page, tiret si absente de la mémoire';
$string['pagetool'] = 'Ce qui est demandé';
$string['pageways'] = 'Lignes par ensemble (1 = correspondance directe)';
$string['pleaseenteranswer'] = 'Veuillez répondre à chaque partie.';
$string['pluginname'] = 'ArchLab';
$string['pluginname_help'] = 'Questions sur les systèmes informatiques vérifiées sur le serveur : conversions et arithmétique, programmes pour le processeur ARC-8, interruptions, assemblage d\'ordinateur, BIOS, recherche de pannes, ordonnancement de processus, pagination, caches et droits sur les fichiers.';
$string['pluginnameadding'] = 'Ajout d\'une question ArchLab';
$string['pluginnameediting'] = 'Modification d\'une question ArchLab';
$string['pluginnamesummary'] = 'Questions sur les systèmes informatiques, vérifiées sur le serveur.';
$string['presettools'] = 'Partir d\'un préréglage';
$string['privacy:metadata'] = 'Le type de question ArchLab ne stocke aucune donnée personnelle.';
$string['programtoolong'] = 'Le programme dépasse la longueur autorisée.';
$string['report'] = 'Expliquez ce que vous avez fait et pourquoi';
$string['report_model'] = '(votre explication, lue par l\'enseignant)';
$string['sched_note'] = 'Le temps est compté en unités entières. Le temps d\'attente est fin moins arrivée moins durée, le temps de séjour est fin moins arrivée. En cas d\'égalité, le processus qui apparaît en premier dans la liste passe devant. Lorsque le processeur est inactif, ne l\'incluez pas dans l\'ordre.';
$string['sched_quantum'] = 'Le quantum de temps est {$a}.';
$string['sched_statement'] = 'Les processus sont ordonnancés selon cette règle : {$a->algo}. {$a->quantum}';
$string['schedalgo'] = 'Règle';
$string['schedaskorder'] = 'Demander l\'ordre d\'exécution';
$string['schedaskturn'] = 'Demander le temps de séjour total';
$string['schedaskwait'] = 'Demander le temps d\'attente total';
$string['schedprocs'] = 'Processus';
$string['schedprocs_note'] = 'Un processus par ligne : nom, arrivée, durée et priorité. La priorité est facultative, un plus petit nombre s\'exécute d\'abord. Au plus 8 processus ; noms en minuscules, chiffres et tirets bas.';
$string['schedquantum'] = 'Quantum de temps (tourniquet / round robin)';
$string['stmt_access'] = '{$a->user} peut-il utiliser l\'accès {$a->access} sur {$a->path} ?';
$string['stmt_cache'] = 'Un cache de {$a->lines} lignes en ensembles de {$a->ways}, blocs de {$a->block} adresses, règle {$a->algo}. Il est vide au départ. Adresses lues : {$a->list}.';
$string['stmt_commands'] = 'Ces commandes sont exécutées dans l\'ordre :';
$string['stmt_mode'] = 'Quel est le mode de {$a} ensuite ?';
$string['stmt_paging'] = 'Règle : {$a->algo}. {$a->frames} cadres, vides au départ. Les pages sont utilisées dans cet ordre : {$a->refs}.';
$string['stmt_translate'] = 'La taille de page est {$a->size} octets. Le cadre de chaque page, page 0 en premier, tiret si absente de la mémoire : {$a->table}. Adresse logique : {$a->address}.';
$string['testspassed'] = 'Tests réussis : {$a->right} sur {$a->total}.';
$string['timerevery'] = 'La minuterie interrompt toutes les {$a} instructions.';
$string['tryscenario'] = 'Essayer le scénario';
$string['type_bios_state'] = 'Configuration du BIOS';
$string['type_build'] = 'Assemblage d\'ordinateur';
$string['type_convert'] = 'Conversion numérique et arithmétique';
$string['type_cpu_run'] = 'Écrire un programme ARC-8';
$string['type_fault_id'] = 'Trouver une panne';
$string['type_fs_perm'] = 'Permissions de fichiers';
$string['type_irq_trace'] = 'Mécanisme d\'une interruption';
$string['type_machine_state'] = 'Installation et configuration d\'un système d\'exploitation';
$string['type_paging'] = 'Mémoire : pages et cache';
$string['type_schedule'] = 'Ordonnancement de processus';
