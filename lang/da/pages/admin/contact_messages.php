<?php
// lang/da/pages/admin/contact_messages.php

return [
    'title' => 'Kontaktbeskeder',
    'heading' => 'Kontaktbeskeder',
    'subtitle' => 'Gennemgå og administrer henvendelser indsendt via Kontakt Os-siden',

    // Filters
    'filter_all' => 'Alle',
    'filter_unread' => 'Ulæste',
    'filter_read' => 'Læste',
    'filter_replied' => 'Besvarede',

    // Table Headers
    'col_id' => 'ID',
    'col_sender' => 'Afsender',
    'col_subject' => 'Emne',
    'col_message' => 'Besked Forhåndsvisning',
    'col_status' => 'Status',
    'col_date' => 'Modtaget',
    'col_actions' => 'Handlinger',

    // Statuses
    'status_unread' => 'Ulæst',
    'status_read' => 'Læst',
    'status_replied' => 'Besvaret',

    // Subjects
    'subjects' => [
        'general' => 'Generel Forespørgsel',
        'correction' => 'Korrektion eller Dødt Link',
        'suggestion' => 'Emne- eller Indholdsforslag',
        'collaboration' => 'Redaktionelt eller Mediesamarbejde',
        'other' => 'Andet',
    ],

    // Sender Badges
    'registered_user' => 'Registreret Bruger',
    'guest_or_anonymous' => 'Gæst / Ikke Tilknyttet',

    // Actions & Show Page
    'view_btn' => 'Vis',
    'delete_btn' => 'Slet',
    'back_btn' => 'Tilbage til Beskeder',
    'message_details' => 'Beskeddetaljer',
    'sender_info' => 'Afsenderinformation',
    'sender_name' => 'Navn',
    'sender_email' => 'E-mailadresse',
    'linked_account' => 'Tilknyttet Konto',
    'no_linked_account' => 'Ingen tilknyttet konto',
    'ip_address' => 'IP-adresse',
    'sent_at' => 'Sendt',
    'full_message' => 'Fuldstændig Besked',
    'reply_via_email' => 'Svar via E-mail',
    'change_status' => 'Skift Status',
    'update_status_btn' => 'Opdater',

    // Empty & Confirmations
    'empty_title' => 'Ingen kontaktbeskeder fundet.',
    'confirm_delete_title' => 'Slette denne besked?',
    'confirm_delete_text' => 'Denne besked vil blive permanent slettet og kan ikke gendannes.',
    'confirm_delete_btn' => 'Ja, slet',
    'cancel_btn' => 'Annuller',

    // Flash Messages
    'status_updated' => 'Beskedstatus opdateret.',
    'deleted_success' => 'Besked slettet.',
];