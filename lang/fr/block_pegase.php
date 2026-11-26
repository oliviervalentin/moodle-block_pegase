<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Block PEGASE french translation file.
 *
 * @package     block_pegase
 * @copyright   2026 Olivier VALENTIN
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();

$string['pluginname']           = 'Inscriptions PEGASE';
$string['pegase:addinstance']   = 'Ajouter le bloc PEGASE';
$string['pegase:myaddinstance'] = 'Ajouter le bloc PEGASE à mon tableau de bord';
$string['pegase:manage']        = 'Gérer les inscriptions PEGASE';

// Settings
$string['authurl']              = 'URL d\'authentification CAS';
$string['authurl_desc']         = 'Endpoint CAS de PEGASE pour obtenir un token.';
$string['apiurl']               = 'URL de base de l\'API CHC';
$string['apiurl_desc']          = 'URL de base de l\'API externe PEGASE CHC.';
$string['odfurl']               = 'URL de base de l\'API ODF';
$string['odfurl_desc']          = 'URL de base de l\'API PEGASE pour la navigation dans les maquettes.';
$string['codestructure']        = 'Code établissement';
$string['codestructure_desc']   = 'Code établissement utilisé dans les appels API (ex: ETAB00).';
$string['username']             = 'Identifiant API';
$string['password']             = 'Mot de passe API';
$string['wsscol_scolarapp_id']      = 'ID de la scolarapp PEGASE';
$string['wsscol_scolarapp_id_desc'] = 'ID de la scolarapp PEGASE dans enrol_wsscol.';
$string['selectabletypes'] = 'Types de noeuds sélectionnables';
$string['selectabletypes_desc'] = 'Liste, séparée par des virgules, des types de nœuds de l\'arbre (tels qu\'affichés dans les badges, ex. UE, EC, BLOC) pouvant porter des inscrits. Les autres noeuds restent visibles pour la navigation mais ne sont pas sélectionnables. Laisser vide pour tout autoriser.';
$string['defaultmode'] = 'Mode d\'inscription par défaut';
$string['defaultmode_desc'] = 'Mode utilisé quand un enseignant crée une méthode d\'inscription depuis PEGASE.';
$string['mode_direct'] = 'Inscription directe';
$string['mode_cohort'] = 'Synchronisation de cohorte';
$string['allowmodechoice'] = 'Laisser l\'enseignant choisir le mode';
$string['allowmodechoice_desc'] = 'Si désactivé, le mode par défaut est toujours utilisé.';
$string['modelabel'] = 'Mode d\'inscription';
$string['nostudentstoenrol'] = 'Aucun des étudiants trouvés n\'a encore de compte Moodle : aucune méthode d\'inscription n\'a été créée. Réessayez plus tard.';
$string['cohortdisabled'] = 'La synchronisation de cohorte nécessite que le plugin d\'inscription « Synchronisation des cohortes » soit activé. Contactez votre administrateur.';

// Block content
$string['activemethods']        = 'Matières inscrites dans ce cours';
$string['nomethods']            = 'Aucune matière PEGASE inscrite dans ce cours.';
$string['addmethod']            = 'Ajouter une matière PEGASE';
$string['deletemethod']         = 'Supprimer cette méthode';
$string['deleteconfirm']        = 'Êtes-vous sûr de vouloir supprimer cette méthode d\'inscription ?';
$string['students']             = 'étudiant(s)';

// Search
$string['searchbycode']         = 'Rechercher par code matière';
$string['browsetree']           = 'Parcourir l\'arborescence';
$string['selectperiod']         = 'Année universitaire';
$string['codeec']               = 'Code matière (EC)';
$string['codeec_help']          = 'Exemples de code : Y4SDU513 - Y4SDP7UL - Y4ELE333 - Y4SAA8U3 - Y4SDR2U2).';
$string['searchstudents']       = 'Rechercher';
$string['studentsfound']        = 'Étudiants trouvés';
$string['nostudentsfound']      = 'Aucun étudiant trouvé pour ce cours et cette période.';
$string['notanec']              = 'Ce code ne correspond pas à un EC : {$a}. Veuillez saisir un code de matière.';
$string['confirmenrol']         = 'Confirmer et inscrire les étudiants';
$string['instancecreated']      = 'Méthode d\'inscription PEGASE créée avec succès.';
$string['cancel']               = 'Annuler';
$string['studentcode']          = 'Code étudiant';
$string['lastname']             = 'Nom';
$string['firstname']            = 'Prénom';
$string['moodleaccount']        = 'Compte Moodle';
$string['noaccount']            = 'Aucun compte trouvé';
$string['cohortidnumber']       = 'Identifiant de la méthode qui sera créée';
$string['browsetitle']          = 'Rechercher une formation PEGASE';
$string['step1search']          = 'Étape 1 — Rechercher une formation';
$string['step2tree']            = 'Étape 2 — Parcourir la maquette';
$string['step3students']        = 'Étape 3 — Étudiants inscrits';
$string['searchplaceholder']    = 'Ex: Droit pénal, Informatique...';
$string['addcohort']            = 'Ajouter une matière PEGASE';
$string['backtocourse']         = 'Retour au cours';
$string['alreadyenrolled']      = 'Cette matière est déjà inscrite dans ce cours.';
$string['formationsfound']      = 'formation(s) trouvée(s)';
$string['totalformations']      = 'sur un total de';
$string['refinesearch']         = 'Affinez votre recherche pour plus de résultats.';

$string['instancedeleted']      = 'Méthode d\'inscription PEGASE supprimée avec succès.';