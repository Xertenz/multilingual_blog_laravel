<?php
// lang/nb/pages/admin/timelines.php

return [
    'page_title' => 'Artikkeltidslinjer',
    'page_heading' => 'Artikkeltidslinjer',
    'page_subtitle' => 'Velg en artikkel for å administrere tidslinjen, angi datoer eller år/måned, sorteringsrekkefølge og oversettelser per språk.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'Velg en Artikkel',
    'event_count_one' => ':count hendelse',
    'event_count_other' => ':count hendelser',
    'uncategorized' => 'Ingen Kategori',

    // Right Column: Selected Article & Existing Events
    'timeline_for_article_heading' => 'Tidslinje for Artikkel:',
    'timeline_manage_hint' => 'Administrer hendelser sortert etter sorteringsrekkefølge eller hendelsesdato.',
    'untitled_event' => '(Hendelse Uten Tittel)',
    'edit_or_locales' => 'Rediger / Språk',
    'confirm_delete_event' => 'Er du sikker på at du vil slette denne tidslinjehendelsen?',
    'delete' => 'Slett',
    'no_events_recorded' => 'Ingen tidslinjehendelser registrert for denne artikkelen ennå.',

    // Edit Event Modal
    'edit_event_modal_title' => 'Rediger Tidslinjehendelse (ID: :id)',
    'full_event_date' => 'Fullstendig Hendelsesdato (Valgfritt)',
    'sort_order' => 'Sorteringsrekkefølge',
    'year_only' => 'Kun År (Valgfritt)',
    'year_placeholder' => 'f.eks. 2005',
    'month_with_year' => 'Måned (Valgfritt, med År)',
    'none_option' => '-- Ingen --',
    'event_details_by_locale' => 'Hendelsesdetaljer per Språk:',
    'time_label_edit_placeholder' => 'Tidsetikett eller periode på dette språket (f.eks., Midnatt / 1998)',
    'event_title_edit_placeholder' => 'Hendelsestittel på dette språket...',
    'event_description_edit_placeholder' => 'Hendelsesbeskrivelse eller detaljer på dette språket...',
    'cancel' => 'Avbryt',
    'save_changes' => 'Lagre Endringer',

    // Add New Event Form
    'add_new_event_heading' => 'Legg til Ny Tidslinjehendelse',
    'event_details_per_locale' => 'Hendelsesdetaljer per Språk:',
    'optional_badge' => 'Valgfritt',
    'time_label_period' => 'Tidsetikett / Periode',
    'time_label_create_placeholder' => 'f.eks. 1999-12-31 eller Sen Kveld',
    'event_title_label' => 'Hendelsestittel',
    'event_title_create_placeholder' => 'Kort tittel for hendelsen',
    'event_description_label' => 'Hendelsesbeskrivelse (Valgfritt)',
    'event_description_create_placeholder' => 'Ytterligere detaljer om denne hendelsen...',
    'save_timeline_event' => 'Lagre Tidslinjehendelse',

    // Empty State
    'no_article_selected_message' => 'Vennligst velg en artikkel fra sidepanelet for å administrere tidslinjen.',

    // Toast Titles
    'toast_success' => 'Suksess',
    'toast_error' => 'Feil',
    'toast_validation_error' => 'Valideringsfeil',
];