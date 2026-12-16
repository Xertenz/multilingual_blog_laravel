<?php
// lang/nb/pages/admin/locations.php

return [
    'page_title' => 'Administrasjon av Artikkel- og Sakslokasjoner',
    'page_heading' => 'Administrasjon av Artikkel- og Sakslokasjoner',
    'page_subtitle' => 'Velg en artikkel, klikk på kartet for å registrere koordinater automatisk, og legg til oversettelser for hvert språk.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'Velg en Artikkel for å Tilordne Lokasjon',
    'location_count_one' => ':count lokasjon',
    'location_count_other' => ':count lokasjoner',
    'category_label' => 'Kategori: :category',
    'uncategorized' => 'Ingen Kategori',

    // Right Column: Selected Article & Map
    'selected_article_heading' => 'Valgt Artikkel:',
    'click_map_hint' => 'Klikk hvor som helst på kartet nedenfor for å registrere koordinater direkte.',
    'interactive_map_label' => 'Interaktivt Kart (Klikk for å feste en lokasjon)',
    'currently_recorded_locations' => 'Nåværende Registrerte Lokasjoner for Denne Artikkelen:',
    'untitled_location' => '📍 (Lokasjon Uten Tittel)',
    'coordinates_display' => 'Lat: :lat, Lng: :lng',
    'edit_or_locales' => 'Rediger / Språk',
    'confirm_delete_location' => 'Er du sikker på at du vil slette denne lokasjonen?',

    // Edit Location Modal
    'edit_location_modal_title' => 'Rediger Lokasjonsdetaljer (ID: :id)',
    'latitude' => 'Breddegrad',
    'longitude' => 'Lengdegrad',
    'add_or_edit_translations' => 'Legg til / Rediger Oversettelser:',
    'location_title_placeholder' => 'Lokasjonstittel på dette språket...',
    'location_description_placeholder' => 'Lokasjonsbeskrivelse på dette språket...',
    'cancel' => 'Avbryt',
    'save_changes' => 'Lagre Endringer',

    // Add New Location Form
    'add_new_location_heading' => 'Legg til Ny Lokasjon og Oversettelser',
    'coord_input_hint' => '(Klikk på kartet eller skriv inn manuelt)',
    'lat_placeholder' => '33.3152...',
    'lng_placeholder' => '44.3661...',
    'title_and_desc_per_language' => 'Tittel og Beskrivelse per Språk:',
    'fallback_arabic' => 'العربية',
    'fallback_english' => 'English',
    'optional_badge' => 'Valgfritt',
    'location_title_label' => 'Lokasjonstittel',
    'location_title_example' => 'f.eks., Hovedåsted',
    'location_desc_label' => 'Lokasjonsbeskrivelse (Valgfritt)',
    'location_desc_example' => 'Ytterligere detaljer om denne lokasjonen...',
    'save_location_and_translations' => 'Lagre Lokasjon og Oversettelser',

    // Empty State
    'no_article_selected_message' => 'Vennligst velg en artikkel fra sidepanelet for å tilordne geografisk plassering og oversettelser.',

    // Map & Toast
    'map_default_location_title' => 'Lokasjon',
    'map_selected_point_popup' => 'Nåværende valgt punkt',
    'toast_success' => 'Suksess',
    'toast_error' => 'Feil',
    'toast_validation_error' => 'Valideringsfeil',
];