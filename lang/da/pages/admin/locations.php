<?php
// lang/da/pages/admin/locations.php

return [
    'page_title' => 'Administration af Artikel- og Sagslokationer',
    'page_heading' => 'Administration af Artikel- og Sagslokationer',
    'page_subtitle' => 'Vælg en artikel, klik på kortet for automatisk at registrere koordinater, og tilføj oversættelser for hvert sprog.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'Vælg en Artikel for at Tildele Lokation',
    'location_count_one' => ':count lokation',
    'location_count_other' => ':count lokationer',
    'category_label' => 'Kategori: :category',
    'uncategorized' => 'Ingen Kategori',

    // Right Column: Selected Article & Map
    'selected_article_heading' => 'Valgt Artikel:',
    'click_map_hint' => 'Klik hvor som helst på kortet nedenfor for at registrere koordinater direkte.',
    'interactive_map_label' => 'Interaktivt Kort (Klik for at fastgøre en lokation)',
    'currently_recorded_locations' => 'Nuværende Registrerede Lokationer for Denne Artikel:',
    'untitled_location' => '📍 (Lokation Uden Titel)',
    'coordinates_display' => 'Lat: :lat, Lng: :lng',
    'edit_or_locales' => 'Rediger / Sprog',
    'confirm_delete_location' => 'Er du sikker på, at du vil slette denne lokation?',

    // Edit Location Modal
    'edit_location_modal_title' => 'Rediger Lokationsdetaljer (ID: :id)',
    'latitude' => 'Breddegrad',
    'longitude' => 'Længdegrad',
    'add_or_edit_translations' => 'Tilføj / Rediger Oversættelser:',
    'location_title_placeholder' => 'Lokationstitel på dette sprog...',
    'location_description_placeholder' => 'Lokationsbeskrivelse på dette sprog...',
    'cancel' => 'Annuller',
    'save_changes' => 'Gem Ændringer',

    // Add New Location Form
    'add_new_location_heading' => 'Tilføj Ny Lokation og Oversættelser',
    'coord_input_hint' => '(Klik på kortet eller skriv manuelt)',
    'lat_placeholder' => '33.3152...',
    'lng_placeholder' => '44.3661...',
    'title_and_desc_per_language' => 'Titel og Beskrivelse per Sprog:',
    'fallback_arabic' => 'العربية',
    'fallback_english' => 'English',
    'optional_badge' => 'Valgfrit',
    'location_title_label' => 'Lokationstitel',
    'location_title_example' => 'f.eks., Primært Gerningssted',
    'location_desc_label' => 'Lokationsbeskrivelse (Valgfrit)',
    'location_desc_example' => 'Yderligere detaljer om denne lokation...',
    'save_location_and_translations' => 'Gem Lokation og Oversættelser',

    // Empty State
    'no_article_selected_message' => 'Vælg venligst en artikel fra sidepanelet for at tildele geografisk placering og oversættelser.',

    // Map & Toast
    'map_default_location_title' => 'Lokation',
    'map_selected_point_popup' => 'Nuværende valgt punkt',
    'toast_success' => 'Succes',
    'toast_error' => 'Fejl',
    'toast_validation_error' => 'Valideringsfejl',
];