<?php
// lang/pt/pages/admin/locations.php

return [
    'page_title' => 'Gerenciamento de Locais de Artigos e Casos',
    'page_heading' => 'Gerenciamento de Locais de Artigos e Casos',
    'page_subtitle' => 'Selecione um artigo, clique no mapa para capturar as coordenadas e adicione traduções para cada idioma.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'Selecione um Artigo para Atribuir um Local',
    'location_count_one' => ':count local',
    'location_count_other' => ':count locais',
    'category_label' => 'Categoria: :category',
    'uncategorized' => 'Sem Categoria',

    // Right Column: Selected Article & Map
    'selected_article_heading' => 'Artigo Selecionado:',
    'click_map_hint' => 'Clique em qualquer lugar do mapa abaixo para capturar as coordenadas.',
    'interactive_map_label' => 'Mapa Interativo (Clique para fixar um local)',
    'currently_recorded_locations' => 'Locais Atualmente Registrados para Este Artigo:',
    'untitled_location' => '📍 (Local Sem Título)',
    'coordinates_display' => 'Lat: :lat, Lng: :lng',
    'edit_or_locales' => 'Editar / Idiomas',
    'confirm_delete_location' => 'Tem certeza de que deseja excluir este local?',

    // Edit Location Modal
    'edit_location_modal_title' => 'Editar Detalhes do Local (ID: :id)',
    'latitude' => 'Latitude',
    'longitude' => 'Longitude',
    'add_or_edit_translations' => 'Adicionar / Editar Traduções:',
    'location_title_placeholder' => 'Título do local neste idioma...',
    'location_description_placeholder' => 'Descrição do local neste idioma...',
    'cancel' => 'Cancelar',
    'save_changes' => 'Salvar Alterações',

    // Add New Location Form
    'add_new_location_heading' => 'Adicionar Novo Local e Traduções',
    'coord_input_hint' => '(Clique no mapa ou digite manualmente)',
    'lat_placeholder' => '33.3152...',
    'lng_placeholder' => '44.3661...',
    'title_and_desc_per_language' => 'Título e Descrição por Idioma:',
    'fallback_arabic' => 'العربية',
    'fallback_english' => 'English',
    'optional_badge' => 'Opcional',
    'location_title_label' => 'Título do Local',
    'location_title_example' => 'ex. Cena Principal do Crime',
    'location_desc_label' => 'Descrição do Local (Opcional)',
    'location_desc_example' => 'Detalhes adicionais sobre este local...',
    'save_location_and_translations' => 'Salvar Local e Traduções',

    // Empty State
    'no_article_selected_message' => 'Selecione um artigo na barra lateral para atribuir sua localização geográfica e traduções.',

    // Map & Toast
    'map_default_location_title' => 'Local',
    'map_selected_point_popup' => 'Ponto atualmente selecionado',
    'toast_success' => 'Sucesso',
    'toast_error' => 'Erro',
    'toast_validation_error' => 'Erro de Validação',
];