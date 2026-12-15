<?php
// lang/es/pages/admin/series.php

return [
    // Page Titles & Subtitles
    'index_title' => 'Series',
    'index_heading' => 'Gestión de Series',
    'index_subtitle' => 'Administra y organiza tus series de contenido en todas las secciones',
    'create_series_btn' => '+ Crear Serie',

    'create_title' => 'Crear Nueva Serie',
    'create_heading' => 'Crear Nueva Serie',
    'create_subtitle' => 'Organiza artículos, casos comunitarios, libros, juegos y resúmenes de medios en una lista de reproducción multilingüe.',

    'edit_title' => 'Editar Serie',
    'edit_heading_prefix' => 'Editar Serie:',
    'edit_subtitle' => 'Actualizar traducciones de la serie, estado y elementos conectados.',
    'back_to_series' => 'Volver a Series',

    // General Information
    'general_info_heading' => 'Información General',
    'label_field' => 'Etiqueta (Identificador Único)',
    'label_placeholder' => 'ej., serie-misterios-sin-resolver',
    'label_help' => 'Se usa programáticamente para identificar la serie en las plantillas.',
    'status_field' => 'Estado',

    // Translations Section
    'translations_heading' => 'Traducciones',
    'create_translations_hint' => 'Completa los idiomas que quieres soportar para esta serie.',
    'edit_translations_hint' => 'Deja el título de un idioma en blanco para eliminar esa traducción.',
    'series_title_label' => 'Título de la Serie (:locale)',
    'series_title_placeholder' => 'Ingresa el título de la serie',
    'slug_label' => 'Slug (:locale)',
    'slug_placeholder' => 'Déjalo en blanco para generarlo automáticamente desde el título',
    'translation_status_label' => 'Estado de Traducción (:locale)',
    'description_label' => 'Descripción (:locale)',
    'description_placeholder' => 'Descripción opcional...',

    // Connected Content Items (All 5 Morph Sections)
    'connected_articles_heading' => 'Artículos Conectados',
    'connected_articles_create_hint' => 'Selecciona artículos para incluir en esta serie.',
    'connected_articles_edit_hint' => 'Selecciona o actualiza artículos en esta serie.',
    'untitled_article' => 'Artículo Sin Título #:id',
    'no_articles_available' => 'No hay artículos disponibles.',

    'connected_cases_heading' => 'Casos Comunitarios Conectados',
    'connected_cases_create_hint' => 'Selecciona casos comunitarios para incluir en esta serie.',
    'connected_cases_edit_hint' => 'Selecciona o actualiza casos comunitarios en esta serie.',
    'case_fallback_title' => 'Caso #:id',
    'no_cases_available' => 'No hay casos comunitarios disponibles.',

    'connected_books_heading' => 'Libros Conectados',
    'connected_books_create_hint' => 'Selecciona libros para incluir en esta serie.',
    'connected_books_edit_hint' => 'Selecciona o actualiza libros en esta serie.',
    'book_fallback_title' => 'Libro #:id',
    'no_books_available' => 'No hay libros disponibles.',

    'connected_games_heading' => 'Juegos Conectados',
    'connected_games_create_hint' => 'Selecciona juegos para incluir en esta serie.',
    'connected_games_edit_hint' => 'Selecciona o actualiza juegos en esta serie.',
    'game_fallback_title' => 'Juego #:id',
    'no_games_available' => 'No hay juegos disponibles.',

    'connected_media_heading' => 'Resúmenes de Medios Conectados',
    'connected_media_create_hint' => 'Selecciona resúmenes de medios para incluir en esta serie.',
    'connected_media_edit_hint' => 'Selecciona o actualiza resúmenes de medios en esta serie.',
    'media_fallback_title' => 'Medio #:id',
    'no_media_available' => 'No hay resúmenes de medios disponibles.',

    // Form Buttons
    'cancel_btn' => 'Cancelar',
    'save_create_btn' => 'Guardar y Crear Serie',
    'update_series_btn' => 'Actualizar Serie',

    // Index Table & Actions
    'col_id' => 'ID',
    'col_internal_title' => 'Título Interno',
    'col_title' => 'Título',
    'col_items_count' => 'Cantidad de Elementos',
    'col_status_languages' => 'Estado e Idiomas',
    'col_actions' => 'Acciones',
    'untitled_series' => 'Sin Título',
    'items_count_badge' => ':count Elementos',
    'locale_added_title' => ':locale: Agregado',
    'locale_not_added_title' => ':locale: No agregado',
    'edit_btn' => 'Editar',
    'delete_btn' => 'Eliminar',
    'confirm_delete_series' => '¿Estás seguro de que quieres eliminar esta serie?',
    'empty_series_title' => 'No se encontraron series.',
    'create_first_series' => 'Crea tu primera serie',

    'statuses' => [
        'draft' => 'Borrador',
        'pending' => 'Pendiente de Revisión',
        'published' => 'Publicado',
        'archived' => 'Archivado',
    ],
];