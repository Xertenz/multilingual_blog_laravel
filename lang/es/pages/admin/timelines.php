<?php
// lang/es/pages/admin/timelines.php

return [
    'page_title' => 'Líneas de Tiempo de Artículos',
    'page_heading' => 'Líneas de Tiempo de Artículos',
    'page_subtitle' => 'Selecciona un artículo para administrar su línea de tiempo, establecer fechas o año/mes, orden de clasificación y traducciones por idioma.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'Selecciona un Artículo',
    'event_count_one' => ':count evento',
    'event_count_other' => ':count eventos',
    'uncategorized' => 'Sin Categoría',

    // Right Column: Selected Article & Existing Events
    'timeline_for_article_heading' => 'Línea de Tiempo para el Artículo:',
    'timeline_manage_hint' => 'Administra los eventos de la línea de tiempo ordenados por orden de clasificación o fecha del evento.',
    'untitled_event' => '(Evento Sin Título)',
    'edit_or_locales' => 'Editar / Idiomas',
    'confirm_delete_event' => '¿Estás seguro de que quieres eliminar este evento de la línea de tiempo?',
    'delete' => 'Eliminar',
    'no_events_recorded' => 'Aún no se han registrado eventos de línea de tiempo para este artículo.',

    // Edit Event Modal
    'edit_event_modal_title' => 'Editar Evento de Línea de Tiempo (ID: :id)',
    'full_event_date' => 'Fecha Completa del Evento (Opcional)',
    'sort_order' => 'Orden de Clasificación',
    'year_only' => 'Solo Año (Opcional)',
    'year_placeholder' => 'ej. 2005',
    'month_with_year' => 'Mes (Opcional, con Año)',
    'none_option' => '-- Ninguno --',
    'event_details_by_locale' => 'Detalles del Evento por Idioma:',
    'time_label_edit_placeholder' => 'Etiqueta de tiempo o período en este idioma (ej., Medianoche / 1998)',
    'event_title_edit_placeholder' => 'Título del evento en este idioma...',
    'event_description_edit_placeholder' => 'Descripción o detalles del evento en este idioma...',
    'cancel' => 'Cancelar',
    'save_changes' => 'Guardar Cambios',

    // Add New Event Form
    'add_new_event_heading' => 'Agregar Nuevo Evento de Línea de Tiempo',
    'event_details_per_locale' => 'Detalles del Evento por Idioma:',
    'optional_badge' => 'Opcional',
    'time_label_period' => 'Etiqueta de Tiempo / Período',
    'time_label_create_placeholder' => 'ej. 1999-12-31 o Tarde en la noche',
    'event_title_label' => 'Título del Evento',
    'event_title_create_placeholder' => 'Título corto para el evento',
    'event_description_label' => 'Descripción del Evento (Opcional)',
    'event_description_create_placeholder' => 'Detalles adicionales sobre este evento...',
    'save_timeline_event' => 'Guardar Evento de Línea de Tiempo',

    // Empty State
    'no_article_selected_message' => 'Por favor, selecciona un artículo de la barra lateral para administrar su línea de tiempo.',

    // Toast Titles
    'toast_success' => 'Éxito',
    'toast_error' => 'Error',
    'toast_validation_error' => 'Error de Validación',
];