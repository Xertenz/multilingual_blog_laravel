<?php
// lang/sv/pages/admin/contact_messages.php

return [
    'title' => 'Kontaktmeddelanden',
    'heading' => 'Kontaktmeddelanden',
    'subtitle' => 'Granska och hantera förfrågningar som skickats via Kontakta Oss-sidan',

    // Filters
    'filter_all' => 'Alla',
    'filter_unread' => 'Olästa',
    'filter_read' => 'Lästa',
    'filter_replied' => 'Besvarade',

    // Table Headers
    'col_id' => 'ID',
    'col_sender' => 'Avsändare',
    'col_subject' => 'Ämne',
    'col_message' => 'Meddelandeförhandsvisning',
    'col_status' => 'Status',
    'col_date' => 'Mottaget',
    'col_actions' => 'Åtgärder',

    // Statuses
    'status_unread' => 'Oläst',
    'status_read' => 'Läst',
    'status_replied' => 'Besvarat',

    // Subjects
    'subjects' => [
        'general' => 'Allmän Förfrågan',
        'correction' => 'Korrigering eller Död Länk',
        'suggestion' => 'Ämne- eller Innehållsförslag',
        'collaboration' => 'Redaktionellt eller Mediesamarbete',
        'other' => 'Annat',
    ],

    // Sender Badges
    'registered_user' => 'Registrerad Användare',
    'guest_or_anonymous' => 'Gäst / Icke Länkad',

    // Actions & Show Page
    'view_btn' => 'Visa',
    'delete_btn' => 'Radera',
    'back_btn' => 'Tillbaka till Meddelanden',
    'message_details' => 'Meddelandedetaljer',
    'sender_info' => 'Avsändarinformation',
    'sender_name' => 'Namn',
    'sender_email' => 'E-postadress',
    'linked_account' => 'Länkat Konto',
    'no_linked_account' => 'Inget länkat konto',
    'ip_address' => 'IP-adress',
    'sent_at' => 'Skickat',
    'full_message' => 'Fullständigt Meddelande',
    'reply_via_email' => 'Svara via E-post',
    'change_status' => 'Ändra Status',
    'update_status_btn' => 'Uppdatera',

    // Empty & Confirmations
    'empty_title' => 'Inga kontaktmeddelanden hittades.',
    'confirm_delete_title' => 'Radera detta meddelande?',
    'confirm_delete_text' => 'Detta meddelande kommer att raderas permanent och kan inte återställas.',
    'confirm_delete_btn' => 'Ja, radera',
    'cancel_btn' => 'Avbryt',

    // Flash Messages
    'status_updated' => 'Meddelandestatus uppdaterad.',
    'deleted_success' => 'Meddelande raderat.',
];