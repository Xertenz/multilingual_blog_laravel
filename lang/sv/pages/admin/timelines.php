<?php
// lang/sv/pages/admin/timelines.php

return [
    'page_title' => 'Artikeltidslinjer',
    'page_heading' => 'Artikeltidslinjer',
    'page_subtitle' => 'Välj en artikel för att hantera tidslinjen, ange datum eller år/månad, sorteringsordning och översättningar per språk.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'Välj en Artikel',
    'event_count_one' => ':count händelse',
    'event_count_other' => ':count händelser',
    'uncategorized' => 'Ingen Kategori',

    // Right Column: Selected Article & Existing Events
    'timeline_for_article_heading' => 'Tidslinje för Artikel:',
    'timeline_manage_hint' => 'Hantera händelser sorterade efter sorteringsordning eller händelsedatum.',
    'untitled_event' => '(Händelse Utan Titel)',
    'edit_or_locales' => 'Redigera / Språk',
    'confirm_delete_event' => 'Är du säker på att du vill radera denna tidslinjehändelse?',
    'delete' => 'Radera',
    'no_events_recorded' => 'Inga tidslinjehändelser registrerade för denna artikel ännu.',

    // Edit Event Modal
    'edit_event_modal_title' => 'Redigera Tidslinjehändelse (ID: :id)',
    'full_event_date' => 'Fullständigt Händelsedatum (Valfritt)',
    'sort_order' => 'Sorteringsordning',
    'year_only' => 'Endast År (Valfritt)',
    'year_placeholder' => 't.ex. 2005',
    'month_with_year' => 'Månad (Valfritt, med År)',
    'none_option' => '-- Ingen --',
    'event_details_by_locale' => 'Händelsedetaljer per Språk:',
    'time_label_edit_placeholder' => 'Tidsetikett eller period på detta språk (t.ex., Midnatt / 1998)',
    'event_title_edit_placeholder' => 'Händelsetitel på detta språk...',
    'event_description_edit_placeholder' => 'Händelsebeskrivning eller detaljer på detta språk...',
    'cancel' => 'Avbryt',
    'save_changes' => 'Spara Ändringar',

    // Add New Event Form
    'add_new_event_heading' => 'Lägg till Ny Tidslinjehändelse',
    'event_details_per_locale' => 'Händelsedetaljer per Språk:',
    'optional_badge' => 'Valfritt',
    'time_label_period' => 'Tidsetikett / Period',
    'time_label_create_placeholder' => 't.ex. 1999-12-31 eller Sen Kväll',
    'event_title_label' => 'Händelsetitel',
    'event_title_create_placeholder' => 'Kort titel för händelsen',
    'event_description_label' => 'Händelsebeskrivning (Valfritt)',
    'event_description_create_placeholder' => 'Ytterligare detaljer om denna händelse...',
    'save_timeline_event' => 'Spara Tidslinjehändelse',

    // Empty State
    'no_article_selected_message' => 'Välj en artikel från sidopanelen för att hantera tidslinjen.',

    // Toast Titles
    'toast_success' => 'Lyckades',
    'toast_error' => 'Fel',
    'toast_validation_error' => 'Valideringsfel',
];