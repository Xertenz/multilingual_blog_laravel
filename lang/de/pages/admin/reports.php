<?php
// lang/de/pages/admin/reports.php

return [
    'page_title' => 'Meldungsmoderation',
    'page_heading' => 'Meldungsmoderation',
    'page_subtitle' => 'Überprüfen Sie Benutzermeldungen, ändern Sie den Status, entfernen Sie regelwidrige Inhalte oder verhängen Sie Sanktionen',

    // Table Headers
    'col_reporter' => 'Melder',
    'col_target_type' => 'Zieltyp',
    'col_reason_details' => 'Grund & Details',
    'col_status' => 'Status',
    'col_date' => 'Datum',
    'col_actions' => 'Aktionen',
    'col_penalty' => 'Sanktion',

    // Table Row Values & Actions
    'deleted_user' => 'Gelöschter Benutzer',
    'no_additional_details' => 'Keine zusätzlichen Details',
    'confirm_delete_content' => 'Sind Sie sicher, dass Sie diesen gemeldeten Inhalt löschen möchten?',
    'delete_content_btn' => 'Inhalt Löschen',
    'issue_penalty_btn' => 'Sanktion Verhängen',
    'not_available' => 'N/V',
    'empty_reports_title' => 'Keine Meldungen gefunden.',

    // Penalty Modal
    'penalty_modal_title' => 'Sanktion gegen Benutzer verhängen:',
    'penalty_level_label' => 'Sanktionsstufe',
    'penalty_level_1' => 'Stufe 1: Verwarnung (Keine temporäre Sperre)',
    'penalty_level_2' => 'Stufe 2: Temporäre Sperre (24 Stunden)',
    'penalty_level_3' => 'Stufe 3: Temporäre Sperre (7 Tage)',
    'penalty_level_4' => 'Stufe 4: Temporäre Sperre (30 Tage)',
    'penalty_level_5' => 'Stufe 5: Permanente Sperre',
    'penalty_reason_label' => 'Grund / Verstoßdetails',
    'penalty_reason_placeholder' => 'Geben Sie einen klaren Grund für diese Sanktion ein...',
    'cancel_btn' => 'Abbrechen',
    'confirm_penalty_btn' => 'Sanktion Bestätigen',
];