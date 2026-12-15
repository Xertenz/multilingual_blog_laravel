<?php
// lang/fr/pages/admin/locations.php

return [
    'page_title' => 'Gestion des Lieux d\'Articles et d\'Affaires',
    'page_heading' => 'Gestion des Lieux d\'Articles et d\'Affaires',
    'page_subtitle' => 'Sélectionnez un article, cliquez sur la carte pour capturer automatiquement les coordonnées et ajoutez des traductions pour chaque langue.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'Sélectionnez un Article pour Assigner un Lieu',
    'location_count_one' => ':count lieu',
    'location_count_other' => ':count lieux',
    'category_label' => 'Catégorie : :category',
    'uncategorized' => 'Sans Catégorie',

    // Right Column: Selected Article & Map
    'selected_article_heading' => 'Article Sélectionné :',
    'click_map_hint' => 'Cliquez n\'importe où sur la carte ci-dessous pour capturer les coordonnées directement.',
    'interactive_map_label' => 'Carte Interactive (Cliquez pour épingler un lieu)',
    'currently_recorded_locations' => 'Lieux Actuellement Enregistrés pour Cet Article :',
    'untitled_location' => '📍 (Lieu Sans Titre)',
    'coordinates_display' => 'Lat : :lat, Lng : :lng',
    'edit_or_locales' => 'Modifier / Langues',
    'confirm_delete_location' => 'Êtes-vous sûr de vouloir supprimer ce lieu ?',

    // Edit Location Modal
    'edit_location_modal_title' => 'Modifier les Détails du Lieu (ID : :id)',
    'latitude' => 'Latitude',
    'longitude' => 'Longitude',
    'add_or_edit_translations' => 'Ajouter / Modifier les Traductions :',
    'location_title_placeholder' => 'Titre du lieu dans cette langue...',
    'location_description_placeholder' => 'Description du lieu dans cette langue...',
    'cancel' => 'Annuler',
    'save_changes' => 'Enregistrer les Modifications',

    // Add New Location Form
    'add_new_location_heading' => 'Ajouter un Nouveau Lieu et ses Traductions',
    'coord_input_hint' => '(Cliquez sur la carte ou saisissez manuellement)',
    'lat_placeholder' => '33.3152...',
    'lng_placeholder' => '44.3661...',
    'title_and_desc_per_language' => 'Titre et Description par Langue :',
    'fallback_arabic' => 'العربية',
    'fallback_english' => 'English',
    'optional_badge' => 'Optionnel',
    'location_title_label' => 'Titre du Lieu',
    'location_title_example' => 'ex., Scène de Crime Principale',
    'location_desc_label' => 'Description du Lieu (Optionnel)',
    'location_desc_example' => 'Détails supplémentaires sur ce lieu...',
    'save_location_and_translations' => 'Enregistrer le Lieu et les Traductions',

    // Empty State
    'no_article_selected_message' => 'Veuillez sélectionner un article dans la barre latérale pour assigner son emplacement géographique et ses traductions.',

    // Map & Toast
    'map_default_location_title' => 'Lieu',
    'map_selected_point_popup' => 'Point actuellement sélectionné',
    'toast_success' => 'Succès',
    'toast_error' => 'Erreur',
    'toast_validation_error' => 'Erreur de Validation',
];