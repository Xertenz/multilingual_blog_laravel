<?php
// lang/fr/pages/admin/reports.php

return [
    'page_title' => 'Modération des Signalements',
    'page_heading' => 'Modération des Signalements',
    'page_subtitle' => 'Examinez les signalements des utilisateurs, changez le statut, supprimez le contenu en infraction ou appliquez des sanctions',

    // Table Headers
    'col_reporter' => 'Signalant',
    'col_target_type' => 'Type de Cible',
    'col_reason_details' => 'Raison et Détails',
    'col_status' => 'Statut',
    'col_date' => 'Date',
    'col_actions' => 'Actions',
    'col_penalty' => 'Sanction',

    // Table Row Values & Actions
    'deleted_user' => 'Utilisateur Supprimé',
    'no_additional_details' => 'Aucun détail supplémentaire',
    'confirm_delete_content' => 'Êtes-vous sûr de vouloir supprimer ce contenu signalé ?',
    'delete_content_btn' => 'Supprimer le Contenu',
    'issue_penalty_btn' => 'Appliquer une Sanction',
    'not_available' => 'N/D',
    'empty_reports_title' => 'Aucun signalement trouvé.',

    // Penalty Modal
    'penalty_modal_title' => 'Appliquer une Sanction à l\'Utilisateur :',
    'penalty_level_label' => 'Niveau de Sanction',
    'penalty_level_1' => 'Niveau 1 : Avertissement (Pas de bannissement temporaire)',
    'penalty_level_2' => 'Niveau 2 : Bannissement Temporaire (24 heures)',
    'penalty_level_3' => 'Niveau 3 : Bannissement Temporaire (7 jours)',
    'penalty_level_4' => 'Niveau 4 : Bannissement Temporaire (30 jours)',
    'penalty_level_5' => 'Niveau 5 : Bannissement Permanent',
    'penalty_reason_label' => 'Raison / Détails de la Violation',
    'penalty_reason_placeholder' => 'Entrez une raison claire pour cette sanction...',
    'cancel_btn' => 'Annuler',
    'confirm_penalty_btn' => 'Confirmer la Sanction',
];