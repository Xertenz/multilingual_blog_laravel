<?php
// lang/es/pages/admin/books.php

return [
    'page_title_index' => 'Administrar Libros y Resúmenes',
    'page_subtitle_index' => 'Explora, agrega y administra resúmenes de libros, traducciones y enlaces de afiliados.',
    'add_new_book_short' => '+ Agregar Nuevo Libro',

    'page_title_create' => 'Agregar Nuevo Resumen de Libro',
    'page_subtitle_create' => 'Crea un resumen de libro multilingüe con soporte de afiliados y portadas específicas por idioma.',
    'save_book' => 'Guardar Libro',

    'page_title_edit' => 'Editar Resumen de Libro',
    'page_subtitle_edit' => 'Actualiza traducciones del libro, precios, enlaces de afiliados y portadas específicas por idioma.',
    'update_book' => 'Actualizar Libro',

    'back_to_books' => 'Volver a Libros',
    'cancel' => 'Cancelar',

    // Table Columns
    'cover' => 'Portada',
    'category_and_tags' => 'Categoría y Etiquetas',
    'internal_title' => 'Título Interno',
    'author' => 'Autor',
    'status' => 'Estado',
    'pages' => 'Páginas',
    'year' => 'Año',
    'actions' => 'Acciones',

    // Table Values & States
    'no_image' => 'Sin Imagen',
    'no_category' => '[Nulo]',
    'not_available' => 'N/D',
    'translation_status_tooltip' => ':lang: :status',
    'translation_not_added_tooltip' => ':lang: Aún no agregado',
    'edit' => 'Editar',
    'delete' => 'Eliminar',
    'confirm_delete_book' => '¿Estás seguro de que quieres eliminar este libro?',
    'no_books_found' => 'Aún no se encontraron libros. Haz clic en "+ Agregar Nuevo Libro" para comenzar.',

    // Global Form Fields
    'book_category' => 'Categoría del Libro',
    'select_category_placeholder' => '-- Seleccionar Categoría --',
    'book_tags' => 'Etiquetas del Libro',
    'no_tags_available' => 'No hay etiquetas disponibles.',
    'general_information' => 'Información General',
    'internal_title_placeholder' => 'ej., resumen-habitos-atomicos',
    'internal_title_hint' => 'Identificador interno único de referencia (no se muestra a los visitantes).',
    'published_year' => 'Año de Publicación',
    'published_year_placeholder' => 'ej. 2023',
    'pages_count' => 'Cantidad de Páginas',
    'pages_count_placeholder' => 'ej. 320',
    'book_status' => 'Estado del Libro',
    'main_cover_fallback' => 'Imagen de Portada Principal (Respaldo)',
    'main_cover_fallback_hint' => 'Se usa si no se proporciona una portada específica por idioma.',
    'main_cover_alt' => 'Portada Principal',

    // Statuses
    'status_draft' => 'Borrador',
    'status_pending' => 'Pendiente',
    'status_published' => 'Publicado',

    // Per-Language Translation Sections
    'language_translation' => 'Traducción en :lang',
    'book_title_lang' => 'Título del Libro (:lang)',
    'book_title_placeholder' => 'Ingresa el título del libro',
    'author_name_lang' => 'Nombre del Autor (:lang)',
    'author_name_placeholder' => 'Ingresa el nombre del autor',
    'cover_image_lang' => 'Imagen de Portada (:lang)',
    'translation_cover_alt' => 'Portada',
    'affiliate_url_lang' => 'URL de Afiliado (:lang)',
    'affiliate_url_placeholder' => 'https://amazon.com/...',
    'price' => 'Precio',
    'price_placeholder' => '19.99',
    'currency' => 'Moneda',
    'currency_placeholder' => 'USD',
    'slug_lang' => 'Slug (:lang)',
    'slug_placeholder' => 'Déjalo en blanco para generarlo automáticamente desde el título',
    'status_lang' => 'Estado (:lang)',
    'summary_lang' => 'Resumen / Reseña del Libro (:lang)',
    'summary_placeholder' => 'Escribe un resumen completo del libro aquí...',

    // Toast Notifications
    'toast_success' => 'Éxito',
    'toast_error' => 'Error',
    'toast_warning' => 'Advertencia',
    'toast_info' => 'Información',
];