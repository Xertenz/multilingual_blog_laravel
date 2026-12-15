<?php
// lang/de/pages/admin/contact_messages.php

return [
    'title' => 'Kontaktnachrichten',
    'heading' => 'Kontaktnachrichten',
    'subtitle' => 'Überprüfen und verwalten Sie Anfragen, die über die Seite "Kontaktieren Sie Uns" eingereicht wurden',

    // Filters
    'filter_all' => 'Alle',
    'filter_unread' => 'Ungelesen',
    'filter_read' => 'Gelesen',
    'filter_replied' => 'Beantwortet',

    // Table Headers
    'col_id' => 'ID',
    'col_sender' => 'Absender',
    'col_subject' => 'Betreff',
    'col_message' => 'Nachrichtenvorschau',
    'col_status' => 'Status',
    'col_date' => 'Empfangen am',
    'col_actions' => 'Aktionen',

    // Statuses
    'status_unread' => 'Ungelesen',
    'status_read' => 'Gelesen',
    'status_replied' => 'Beantwortet',

    // Subjects
    'subjects' => [
        'general' => 'Allgemeine Anfrage',
        'correction' => 'Korrektur oder Defekter Link',
        'suggestion' => 'Themen- oder Inhaltsvorschlag',
        'collaboration' => 'Redaktionelle oder Medienzusammenarbeit',
        'other' => 'Sonstiges',
    ],

    // Sender Badges
    'registered_user' => 'Registrierter Benutzer',
    'guest_or_anonymous' => 'Gast / Nicht Verknüpft',

    // Actions & Show Page
    'view_btn' => 'Anzeigen',
    'delete_btn' => 'Löschen',
    'back_btn' => 'Zurück zu den Nachrichten',
    'message_details' => 'Nachrichtendetails',
    'sender_info' => 'Absenderinformationen',
    'sender_name' => 'Name',
    'sender_email' => 'E-Mail-Adresse',
    'linked_account' => 'Verknüpftes Konto',
    'no_linked_account' => 'Kein verknüpftes Konto',
    'ip_address' => 'IP-Adresse',
    'sent_at' => 'Gesendet am',
    'full_message' => 'Vollständige Nachricht',
    'reply_via_email' => 'Per E-Mail Antworten',
    'change_status' => 'Status Ändern',
    'update_status_btn' => 'Aktualisieren',

    // Empty & Confirmations
    'empty_title' => 'Keine Kontaktnachrichten gefunden.',
    'confirm_delete_title' => 'Diese Nachricht löschen?',
    'confirm_delete_text' => 'Diese Nachricht wird dauerhaft gelöscht und kann nicht wiederhergestellt werden.',
    'confirm_delete_btn' => 'Ja, löschen',
    'cancel_btn' => 'Abbrechen',

    // Flash Messages
    'status_updated' => 'Nachrichtenstatus erfolgreich aktualisiert.',
    'deleted_success' => 'Nachricht erfolgreich gelöscht.',
];