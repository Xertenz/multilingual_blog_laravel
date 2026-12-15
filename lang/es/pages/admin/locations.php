<?php
// lang/es/pages/admin/locations.php

return [
    'page_title' => 'Gestión de Ubicaciones de Artículos y Casos',
    'page_heading' => 'Gestión de Ubicaciones de Artículos y Casos',
    'page_subtitle' => 'Selecciona un artículo, haz clic en el mapa para capturar coordenadas automáticamente y agrega traducciones para cada idioma.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'Selecciona un Artículo para Asignar Ubicación',
    'location_count_one' => ':count ubicación',
    'location_count_other' => ':count ubicaciones',
    'category_label' => 'Categoría: :category',
    'uncategorized' => 'Sin Categoría',

    // Right Column: Selected Article & Map
    'selected_article_heading' => 'Artículo Seleccionado:',
    'click_map_hint' => 'Haz clic en cualquier lugar del mapa de abajo para capturar coordenadas directamente.',
    'interactive_map_label' => 'Mapa Interactivo (Haz clic para fijar una ubicación)',
    'currently_recorded_locations' => 'Ubicaciones Registradas Actualmente para Este Artículo:',
    'untitled_location' => '📍 (Ubicación Sin Título)',
    'coordinates_display' => 'Lat: :lat, Lng: :lng',
    'edit_or_locales' => 'Editar / Idiomas',
    'confirm_delete_location' => '¿Estás seguro de que quieres eliminar esta ubicación?',

    // Edit Location Modal
    'edit_location_modal_title' => 'Editar Detalles de Ubicación (ID: :id)',
    'latitude' => 'Latitud',
    'longitude' => 'Longitud',
    'add_or_edit_translations' => 'Agregar / Editar Traducciones:',
    'location_title_placeholder' => 'Título de la ubicación en este idioma...',
    'location_description_placeholder' => 'Descripción de la ubicación en este idioma...',
    'cancel' => 'Cancelar',
    'save_changes' => 'Guardar Cambios',

    // Add New Location Form
    'add_new_location_heading' => 'Agregar Nueva Ubicación y Traducciones',
    'coord_input_hint' => '(Haz clic en el mapa o escribe manualmente)',
    'lat_placeholder' => '33.3152...',
    'lng_placeholder' => '44.3661...',
    'title_and_desc_per_language' => 'Título y Descripción por Idioma:',
    'fallback_arabic' => 'العربية',
    'fallback_english' => 'English',
    'optional_badge' => 'Opcional',
    'location_title_label' => 'Título de la Ubicación',
    'location_title_example' => 'ej., Escena Principal del Crimen',
    'location_desc_label' => 'Descripción de la Ubicación (Opcional)',
    'location_desc_example' => 'Detalles adicionales sobre esta ubicación...',
    'save_location_and_translations' => 'Guardar Ubicación y Traducciones',

    // Empty State
    'no_article_selected_message' => 'Por favor, selecciona un artículo de la barra lateral para asignar su ubicación geográfica y traducciones.',

    // Map & Toast
    'map_default_location_title' => 'Ubicación',
    'map_selected_point_popup' => 'Punto seleccionado actualmente',
    'toast_success' => 'Éxito',
    'toast_error' => 'Error',
    'toast_validation_error' => 'Error de Validación',
];