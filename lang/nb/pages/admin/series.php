<?php
// lang/nb/pages/admin/series.php

return [
    // Page Titles & Subtitles
    'index_title' => 'Serier',
    'index_heading' => 'Serieadministrasjon',
    'index_subtitle' => 'Administrer og organiser innholdsseriene dine i alle seksjoner',
    'create_series_btn' => '+ Ny Serie',

    'create_title' => 'Ny Serie',
    'create_heading' => 'Ny Serie',
    'create_subtitle' => 'Organiser artikler, fellesskapssaker, bøker, spill og mediesammendrag i en flerspråklig spilleliste.',

    'edit_title' => 'Rediger Serie',
    'edit_heading_prefix' => 'Rediger Serie:',
    'edit_subtitle' => 'Oppdater oversettelser, status og tilknyttede elementer for serien.',
    'back_to_series' => 'Tilbake til Serier',

    // General Information
    'general_info_heading' => 'Generell Informasjon',
    'label_field' => 'Etikett (Unik Identifikator)',
    'label_placeholder' => 'f.eks., serie-uoppklarte-mysterier',
    'label_help' => 'Brukes programmatisk for å identifisere serien i maler.',
    'status_field' => 'Status',

    // Translations Section
    'translations_heading' => 'Oversettelser',
    'create_translations_hint' => 'Fyll inn språkene du vil støtte for denne serien.',
    'edit_translations_hint' => "La tittelen for et språk stå tom for å fjerne den oversettelsen.",
    'series_title_label' => 'Serietittel (:locale)',
    'series_title_placeholder' => 'Skriv inn serietittel',
    'slug_label' => 'Slug (:locale)',
    'slug_placeholder' => 'La stå tom for å generere automatisk fra tittelen',
    'translation_status_label' => 'Oversettelsesstatus (:locale)',
    'description_label' => 'Beskrivelse (:locale)',
    'description_placeholder' => 'Valgfri beskrivelse...',

    // Connected Content Items
    'connected_articles_heading' => 'Tilknyttede Artikler',
    'connected_articles_create_hint' => 'Velg artikler som skal inkluderes i denne serien.',
    'connected_articles_edit_hint' => 'Velg eller oppdater artikler i denne serien.',
    'untitled_article' => 'Artikkel Uten Tittel #:id',
    'no_articles_available' => 'Ingen artikler tilgjengelig.',

    'connected_cases_heading' => 'Tilknyttede Fellesskapssaker',
    'connected_cases_create_hint' => 'Velg fellesskapssaker som skal inkluderes i denne serien.',
    'connected_cases_edit_hint' => 'Velg eller oppdater fellesskapssaker i denne serien.',
    'case_fallback_title' => 'Sak #:id',
    'no_cases_available' => 'Ingen fellesskapssaker tilgjengelig.',

    'connected_books_heading' => 'Tilknyttede Bøker',
    'connected_books_create_hint' => 'Velg bøker som skal inkluderes i denne serien.',
    'connected_books_edit_hint' => 'Velg eller oppdater bøker i denne serien.',
    'book_fallback_title' => 'Bok #:id',
    'no_books_available' => 'Ingen bøker tilgjengelig.',

    'connected_games_heading' => 'Tilknyttede Spill',
    'connected_games_create_hint' => 'Velg spill som skal inkluderes i denne serien.',
    'connected_games_edit_hint' => 'Velg eller oppdater spill i denne serien.',
    'game_fallback_title' => 'Spill #:id',
    'no_games_available' => 'Ingen spill tilgjengelig.',

    'connected_media_heading' => 'Tilknyttede Mediesammendrag',
    'connected_media_create_hint' => 'Velg mediesammendrag som skal inkluderes i denne serien.',
    'connected_media_edit_hint' => 'Velg eller oppdater mediesammendrag i denne serien.',
    'media_fallback_title' => 'Media #:id',
    'no_media_available' => 'Ingen mediesammendrag tilgjengelig.',

    // Form Buttons
    'cancel_btn' => 'Avbryt',
    'save_create_btn' => 'Lagre & Opprett Serie',
    'update_series_btn' => 'Oppdater Serie',

    // Index Table & Actions
    'col_id' => 'ID',
    'col_internal_title' => 'Intern Tittel',
    'col_title' => 'Tittel',
    'col_items_count' => 'Antall Elementer',
    'col_status_languages' => 'Status og Språk',
    'col_actions' => 'Handlinger',
    'untitled_series' => 'Uten Tittel',
    'items_count_badge' => ':count Elementer',
    'locale_added_title' => ':locale: Lagt til',
    'locale_not_added_title' => ':locale: Ikke lagt til',
    'edit_btn' => 'Rediger',
    'delete_btn' => 'Slett',
    'confirm_delete_series' => 'Er du sikker på at du vil slette denne serien?',
    'empty_series_title' => 'Ingen serier funnet.',
    'create_first_series' => 'Opprett din første serie',

    'statuses' => [
        'draft' => 'Utkast',
        'pending' => 'Til Vurdering',
        'published' => 'Publisert',
        'archived' => 'Arkivert',
    ],
];