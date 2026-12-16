<?php
// lang/nl/pages/admin/locations.php

return [
    'page_title' => 'Beheer van Artikel- en Zaaklocaties',
    'page_heading' => 'Beheer van Artikel- en Zaaklocaties',
    'page_subtitle' => 'Selecteer een artikel, klik op de kaart om coördinaten vast te leggen en voeg vertalingen toe voor elke taal.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'Selecteer een Artikel om een Locatie toe te wijzen',
    'location_count_one' => ':count locatie',
    'location_count_other' => ':count locaties',
    'category_label' => 'Categorie: :category',
    'uncategorized' => 'Geen Categorie',

    // Right Column: Selected Article & Map
    'selected_article_heading' => 'Geselecteerd Artikel:',
    'click_map_hint' => 'Klik ergens op de kaart hieronder om coördinaten vast te leggen.',
    'interactive_map_label' => 'Interactieve Kaart (Klik om een locatie vast te zetten)',
    'currently_recorded_locations' => 'Momenteel Vastgelegde Locaties voor Dit Artikel:',
    'untitled_location' => '📍 (Locatie zonder Titel)',
    'coordinates_display' => 'Lat: :lat, Lng: :lng',
    'edit_or_locales' => 'Bewerken / Talen',
    'confirm_delete_location' => 'Weet je zeker dat je deze locatie wilt verwijderen?',

    // Edit Location Modal
    'edit_location_modal_title' => 'Locatiedetails Bewerken (ID: :id)',
    'latitude' => 'Breedtegraad',
    'longitude' => 'Lengtegraad',
    'add_or_edit_translations' => 'Vertalingen Toevoegen / Bewerken:',
    'location_title_placeholder' => 'Locatietitel in deze taal...',
    'location_description_placeholder' => 'Locatiebeschrijving in deze taal...',
    'cancel' => 'Annuleren',
    'save_changes' => 'Wijzigingen Opslaan',

    // Add New Location Form
    'add_new_location_heading' => 'Nieuwe Locatie en Vertalingen Toevoegen',
    'coord_input_hint' => '(Klik op de kaart of voer handmatig in)',
    'lat_placeholder' => '33.3152...',
    'lng_placeholder' => '44.3661...',
    'title_and_desc_per_language' => 'Titel en Beschrijving per Taal:',
    'fallback_arabic' => 'العربية',
    'fallback_english' => 'English',
    'optional_badge' => 'Optioneel',
    'location_title_label' => 'Locatietitel',
    'location_title_example' => 'bijv., Primaire Plaats delict',
    'location_desc_label' => 'Locatiebeschrijving (Optioneel)',
    'location_desc_example' => 'Aanvullende details over deze locatie...',
    'save_location_and_translations' => 'Locatie en Vertalingen Opslaan',

    // Empty State
    'no_article_selected_message' => 'Selecteer een artikel uit de zijbalk om de geografische locatie en vertalingen toe te wijzen.',

    // Map & Toast
    'map_default_location_title' => 'Locatie',
    'map_selected_point_popup' => 'Momenteel geselecteerd punt',
    'toast_success' => 'Gelukt',
    'toast_error' => 'Fout',
    'toast_validation_error' => 'Validatiefout',
];