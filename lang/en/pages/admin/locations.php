<?php

return [
    'page_title' => 'Article & Case Locations Management',
    'page_heading' => 'Article & Case Locations Management',
    'page_subtitle' => 'Select an article, click on the map to automatically capture coordinates, and add translations for each language.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'Select an Article to Assign Location',
    'location_count_one' => ':count location',
    'location_count_other' => ':count locations',
    'category_label' => 'Category: :category',
    'uncategorized' => 'Uncategorized',

    // Right Column: Selected Article & Map
    'selected_article_heading' => 'Selected Article:',
    'click_map_hint' => 'Click anywhere on the map below to capture coordinates directly.',
    'interactive_map_label' => 'Interactive Map (Click to pin a location)',
    'currently_recorded_locations' => 'Currently Recorded Locations for This Article:',
    'untitled_location' => '📍 (Untitled Location)',
    'coordinates_display' => 'Lat: :lat, Lng: :lng',
    'edit_or_locales' => 'Edit / Locales',
    'confirm_delete_location' => 'Are you sure you want to delete this location?',

    // Edit Location Modal
    'edit_location_modal_title' => 'Edit Location Details (ID: :id)',
    'latitude' => 'Latitude',
    'longitude' => 'Longitude',
    'add_or_edit_translations' => 'Add / Edit Translations:',
    'location_title_placeholder' => 'Location title in this language...',
    'location_description_placeholder' => 'Location description in this language...',
    'cancel' => 'Cancel',
    'save_changes' => 'Save Changes',

    // Add New Location Form
    'add_new_location_heading' => 'Add New Location & Translations',
    'coord_input_hint' => '(Click map or type manually)',
    'lat_placeholder' => '33.3152...',
    'lng_placeholder' => '44.3661...',
    'title_and_desc_per_language' => 'Title & Description per Language:',
    'fallback_arabic' => 'العربية',
    'fallback_english' => 'English',
    'optional_badge' => 'Optional',
    'location_title_label' => 'Location Title',
    'location_title_example' => 'e.g., Primary Crime Scene',
    'location_desc_label' => 'Location Description (Optional)',
    'location_desc_example' => 'Additional details about this location...',
    'save_location_and_translations' => 'Save Location & Translations',

    // Empty State
    'no_article_selected_message' => 'Please select an article from the sidebar to assign its geographic location and translations.',

    // Map & Toast
    'map_default_location_title' => 'Location',
    'map_selected_point_popup' => 'Currently selected point',
    'toast_success' => 'Success',
    'toast_error' => 'Error',
    'toast_validation_error' => 'Validation Error',
];
