<?php
// lang/de/pages/admin/locations.php

return [
    'page_title' => 'Verwaltung von Artikel- und Fallorten',
    'page_heading' => 'Verwaltung von Artikel- und Fallorten',
    'page_subtitle' => 'Wählen Sie einen Artikel aus, klicken Sie auf die Karte, um Koordinaten automatisch zu erfassen, und fügen Sie Übersetzungen für jede Sprache hinzu.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'Wählen Sie einen Artikel aus, um einen Ort zuzuweisen',
    'location_count_one' => ':count Ort',
    'location_count_other' => ':count Orte',
    'category_label' => 'Kategorie: :category',
    'uncategorized' => 'Nicht Kategorisiert',

    // Right Column: Selected Article & Map
    'selected_article_heading' => 'Ausgewählter Artikel:',
    'click_map_hint' => 'Klicken Sie auf eine beliebige Stelle auf der Karte unten, um Koordinaten direkt zu erfassen.',
    'interactive_map_label' => 'Interaktive Karte (Klicken Sie, um einen Ort zu markieren)',
    'currently_recorded_locations' => 'Derzeit erfasste Orte für diesen Artikel:',
    'untitled_location' => '📍 (Ort ohne Titel)',
    'coordinates_display' => 'Lat: :lat, Lng: :lng',
    'edit_or_locales' => 'Bearbeiten / Sprachen',
    'confirm_delete_location' => 'Sind Sie sicher, dass Sie diesen Ort löschen möchten?',

    // Edit Location Modal
    'edit_location_modal_title' => 'Ortsdetails Bearbeiten (ID: :id)',
    'latitude' => 'Breitengrad',
    'longitude' => 'Längengrad',
    'add_or_edit_translations' => 'Übersetzungen Hinzufügen / Bearbeiten:',
    'location_title_placeholder' => 'Ortsname in dieser Sprache...',
    'location_description_placeholder' => 'Ortsbeschreibung in dieser Sprache...',
    'cancel' => 'Abbrechen',
    'save_changes' => 'Änderungen Speichern',

    // Add New Location Form
    'add_new_location_heading' => 'Neuen Ort und Übersetzungen Hinzufügen',
    'coord_input_hint' => '(Klicken Sie auf die Karte oder geben Sie manuell ein)',
    'lat_placeholder' => '33.3152...',
    'lng_placeholder' => '44.3661...',
    'title_and_desc_per_language' => 'Titel und Beschreibung pro Sprache:',
    'fallback_arabic' => 'العربية',
    'fallback_english' => 'English',
    'optional_badge' => 'Optional',
    'location_title_label' => 'Ortstitel',
    'location_title_example' => 'z.B., Haupttatort',
    'location_desc_label' => 'Ortsbeschreibung (Optional)',
    'location_desc_example' => 'Zusätzliche Details zu diesem Ort...',
    'save_location_and_translations' => 'Ort und Übersetzungen Speichern',

    // Empty State
    'no_article_selected_message' => 'Bitte wählen Sie einen Artikel aus der Seitenleiste aus, um seinen geografischen Standort und seine Übersetzungen zuzuweisen.',

    // Map & Toast
    'map_default_location_title' => 'Ort',
    'map_selected_point_popup' => 'Derzeit ausgewählter Punkt',
    'toast_success' => 'Erfolg',
    'toast_error' => 'Fehler',
    'toast_validation_error' => 'Validierungsfehler',
];