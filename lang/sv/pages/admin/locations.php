<?php
// lang/sv/pages/admin/locations.php

return [
    'page_title' => 'Hantering av Artikel- och Ärendelokationer',
    'page_heading' => 'Hantering av Artikel- och Ärendelokationer',
    'page_subtitle' => 'Välj en artikel, klicka på kartan för att automatiskt registrera koordinater och lägg till översättningar för varje språk.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'Välj en Artikel för att Tilldela Lokation',
    'location_count_one' => ':count lokation',
    'location_count_other' => ':count lokationer',
    'category_label' => 'Kategori: :category',
    'uncategorized' => 'Ingen Kategori',

    // Right Column: Selected Article & Map
    'selected_article_heading' => 'Vald Artikel:',
    'click_map_hint' => 'Klicka var som helst på kartan nedan för att registrera koordinater direkt.',
    'interactive_map_label' => 'Interaktiv Karta (Klicka för att fästa en lokation)',
    'currently_recorded_locations' => 'Nuvarande Registrerade Lokationer för Denna Artikel:',
    'untitled_location' => '📍 (Lokation Utan Titel)',
    'coordinates_display' => 'Lat: :lat, Lng: :lng',
    'edit_or_locales' => 'Redigera / Språk',
    'confirm_delete_location' => 'Är du säker på att du vill radera denna lokation?',

    // Edit Location Modal
    'edit_location_modal_title' => 'Redigera Lokationsdetaljer (ID: :id)',
    'latitude' => 'Latitud',
    'longitude' => 'Longitud',
    'add_or_edit_translations' => 'Lägg till / Redigera Översättningar:',
    'location_title_placeholder' => 'Lokationstitel på detta språk...',
    'location_description_placeholder' => 'Lokationsbeskrivning på detta språk...',
    'cancel' => 'Avbryt',
    'save_changes' => 'Spara Ändringar',

    // Add New Location Form
    'add_new_location_heading' => 'Lägg till Ny Lokation och Översättningar',
    'coord_input_hint' => '(Klicka på kartan eller skriv manuellt)',
    'lat_placeholder' => '33.3152...',
    'lng_placeholder' => '44.3661...',
    'title_and_desc_per_language' => 'Titel och Beskrivning per Språk:',
    'fallback_arabic' => 'العربية',
    'fallback_english' => 'English',
    'optional_badge' => 'Valfritt',
    'location_title_label' => 'Lokationstitel',
    'location_title_example' => 't.ex., Primär Brottsplats',
    'location_desc_label' => 'Lokationsbeskrivning (Valfritt)',
    'location_desc_example' => 'Ytterligare detaljer om denna lokation...',
    'save_location_and_translations' => 'Spara Lokation och Översättningar',

    // Empty State
    'no_article_selected_message' => 'Välj en artikel från sidopanelen för att tilldela geografisk plats och översättningar.',

    // Map & Toast
    'map_default_location_title' => 'Lokation',
    'map_selected_point_popup' => 'Nuvarande vald punkt',
    'toast_success' => 'Lyckades',
    'toast_error' => 'Fel',
    'toast_validation_error' => 'Valideringsfel',
];