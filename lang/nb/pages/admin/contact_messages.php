<?php
// lang/nb/pages/admin/contact_messages.php

return [
    'title' => 'Kontaktmeldinger',
    'heading' => 'Kontaktmeldinger',
    'subtitle' => 'Vurder og administrer henvendelser sendt inn via Kontakt Oss-siden',

    // Filters
    'filter_all' => 'Alle',
    'filter_unread' => 'Uleste',
    'filter_read' => 'Leste',
    'filter_replied' => 'Besvarte',

    // Table Headers
    'col_id' => 'ID',
    'col_sender' => 'Avsender',
    'col_subject' => 'Emne',
    'col_message' => 'Melding Forhåndsvisning',
    'col_status' => 'Status',
    'col_date' => 'Mottatt',
    'col_actions' => 'Handlinger',

    // Statuses
    'status_unread' => 'Ulest',
    'status_read' => 'Lest',
    'status_replied' => 'Besvart',

    // Subjects
    'subjects' => [
        'general' => 'Generell Forespørsel',
        'correction' => 'Korreksjon eller Ødelagt Lenke',
        'suggestion' => 'Emne- eller Innholdsforslag',
        'collaboration' => 'Redaksjonelt eller Mediesamarbeid',
        'other' => 'Annet',
    ],

    // Sender Badges
    'registered_user' => 'Registrert Bruker',
    'guest_or_anonymous' => 'Gjest / Ikke Tilknyttet',

    // Actions & Show Page
    'view_btn' => 'Vis',
    'delete_btn' => 'Slett',
    'back_btn' => 'Tilbake til Meldinger',
    'message_details' => 'Meldingsdetaljer',
    'sender_info' => 'Avsenderinformasjon',
    'sender_name' => 'Navn',
    'sender_email' => 'E-postadresse',
    'linked_account' => 'Tilknyttet Konto',
    'no_linked_account' => 'Ingen tilknyttet konto',
    'ip_address' => 'IP-adresse',
    'sent_at' => 'Sendt',
    'full_message' => 'Fullstendig Melding',
    'reply_via_email' => 'Svar via E-post',
    'change_status' => 'Endre Status',
    'update_status_btn' => 'Oppdater',

    // Empty & Confirmations
    'empty_title' => 'Ingen kontaktmeldinger funnet.',
    'confirm_delete_title' => 'Slette denne meldingen?',
    'confirm_delete_text' => 'Denne meldingen vil bli permanent slettet og kan ikke gjenopprettes.',
    'confirm_delete_btn' => 'Ja, slett',
    'cancel_btn' => 'Avbryt',

    // Flash Messages
    'status_updated' => 'Meldingsstatus oppdatert.',
    'deleted_success' => 'Melding slettet.',
];