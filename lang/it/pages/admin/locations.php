<?php
// lang/it/pages/admin/locations.php

return [
    'page_title' => 'Gestione Luoghi di Articoli e Casi',
    'page_heading' => 'Gestione Luoghi di Articoli e Casi',
    'page_subtitle' => 'Seleziona un articolo, clicca sulla mappa per acquisire le coordinate e aggiungi traduzioni per ogni lingua.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'Seleziona un Articolo per Assegnare un Luogo',
    'location_count_one' => ':count luogo',
    'location_count_other' => ':count luoghi',
    'category_label' => 'Categoria: :category',
    'uncategorized' => 'Senza Categoria',

    // Right Column: Selected Article & Map
    'selected_article_heading' => 'Articolo Selezionato:',
    'click_map_hint' => 'Clicca in qualsiasi punto della mappa qui sotto per acquisire le coordinate.',
    'interactive_map_label' => 'Mappa Interattiva (Clicca per fissare un luogo)',
    'currently_recorded_locations' => 'Luoghi Attualmente Registrati per Questo Articolo:',
    'untitled_location' => '📍 (Luogo Senza Titolo)',
    'coordinates_display' => 'Lat: :lat, Lng: :lng',
    'edit_or_locales' => 'Modifica / Lingue',
    'confirm_delete_location' => 'Vuoi davvero eliminare questo luogo?',

    // Edit Location Modal
    'edit_location_modal_title' => 'Modifica Dettagli Luogo (ID: :id)',
    'latitude' => 'Latitudine',
    'longitude' => 'Longitudine',
    'add_or_edit_translations' => 'Aggiungi / Modifica Traduzioni:',
    'location_title_placeholder' => 'Titolo del luogo in questa lingua...',
    'location_description_placeholder' => 'Descrizione del luogo in questa lingua...',
    'cancel' => 'Annulla',
    'save_changes' => 'Salva Modifiche',

    // Add New Location Form
    'add_new_location_heading' => 'Aggiungi Nuovo Luogo e Traduzioni',
    'coord_input_hint' => '(Clicca sulla mappa o digita manualmente)',
    'lat_placeholder' => '33.3152...',
    'lng_placeholder' => '44.3661...',
    'title_and_desc_per_language' => 'Titolo e Descrizione per Lingua:',
    'fallback_arabic' => 'العربية',
    'fallback_english' => 'English',
    'optional_badge' => 'Facoltativo',
    'location_title_label' => 'Titolo del Luogo',
    'location_title_example' => 'es. Scena del Crimine Principale',
    'location_desc_label' => 'Descrizione del Luogo (Facoltativo)',
    'location_desc_example' => 'Dettagli aggiuntivi su questo luogo...',
    'save_location_and_translations' => 'Salva Luogo e Traduzioni',

    // Empty State
    'no_article_selected_message' => 'Seleziona un articolo dalla barra laterale per assegnargli una posizione geografica e le traduzioni.',

    // Map & Toast
    'map_default_location_title' => 'Luogo',
    'map_selected_point_popup' => 'Punto attualmente selezionato',
    'toast_success' => 'Fatto',
    'toast_error' => 'Errore',
    'toast_validation_error' => 'Errore di Validazione',
];