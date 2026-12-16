<?php
// lang/da/pages/admin/series.php

return [
    // Page Titles & Subtitles
    'index_title' => 'Serier',
    'index_heading' => 'Serieadministration',
    'index_subtitle' => 'Administrer og organiser dine indholdsserier i alle sektioner',
    'create_series_btn' => '+ Ny Serie',

    'create_title' => 'Ny Serie',
    'create_heading' => 'Ny Serie',
    'create_subtitle' => 'Organiser artikler, community-sager, bøger, spil og mediesammendrag i en flersproget playliste.',

    'edit_title' => 'Rediger Serie',
    'edit_heading_prefix' => 'Rediger Serie:',
    'edit_subtitle' => 'Opdater oversættelser, status og tilknyttede elementer for serien.',
    'back_to_series' => 'Tilbage til Serier',

    // General Information
    'general_info_heading' => 'Generel Information',
    'label_field' => 'Label (Unik Identifikator)',
    'label_placeholder' => 'f.eks., serie-uopklarede-mysterier',
    'label_help' => 'Bruges programmatisk til at identificere serien i skabeloner.',
    'status_field' => 'Status',

    // Translations Section
    'translations_heading' => 'Oversættelser',
    'create_translations_hint' => 'Udfyld de sprog, du vil støtte for denne serie.',
    'edit_translations_hint' => "Lad titlen for et sprog stå tom for at fjerne den oversættelse.",
    'series_title_label' => 'Serietitel (:locale)',
    'series_title_placeholder' => 'Indtast serietitel',
    'slug_label' => 'Slug (:locale)',
    'slug_placeholder' => 'Lad stå tom for automatisk generering fra titlen',
    'translation_status_label' => 'Oversættelsesstatus (:locale)',
    'description_label' => 'Beskrivelse (:locale)',
    'description_placeholder' => 'Valgfri beskrivelse...',

    // Connected Content Items
    'connected_articles_heading' => 'Tilknyttede Artikler',
    'connected_articles_create_hint' => 'Vælg artikler, der skal inkluderes i denne serie.',
    'connected_articles_edit_hint' => 'Vælg eller opdater artikler i denne serie.',
    'untitled_article' => 'Artikel Uden Titel #:id',
    'no_articles_available' => 'Ingen artikler tilgængelige.',

    'connected_cases_heading' => 'Tilknyttede Community-sager',
    'connected_cases_create_hint' => 'Vælg community-sager, der skal inkluderes i denne serie.',
    'connected_cases_edit_hint' => 'Vælg eller opdater community-sager i denne serie.',
    'case_fallback_title' => 'Sag #:id',
    'no_cases_available' => 'Ingen community-sager tilgængelige.',

    'connected_books_heading' => 'Tilknyttede Bøger',
    'connected_books_create_hint' => 'Vælg bøger, der skal inkluderes i denne serie.',
    'connected_books_edit_hint' => 'Vælg eller opdater bøger i denne serie.',
    'book_fallback_title' => 'Bog #:id',
    'no_books_available' => 'Ingen bøger tilgængelige.',

    'connected_games_heading' => 'Tilknyttede Spil',
    'connected_games_create_hint' => 'Vælg spil, der skal inkluderes i denne serie.',
    'connected_games_edit_hint' => 'Vælg eller opdater spil i denne serie.',
    'game_fallback_title' => 'Spil #:id',
    'no_games_available' => 'Ingen spil tilgængelige.',

    'connected_media_heading' => 'Tilknyttede Mediesammendrag',
    'connected_media_create_hint' => 'Vælg mediesammendrag, der skal inkluderes i denne serie.',
    'connected_media_edit_hint' => 'Vælg eller opdater mediesammendrag i denne serie.',
    'media_fallback_title' => 'Medie #:id',
    'no_media_available' => 'Ingen mediesammendrag tilgængelige.',

    // Form Buttons
    'cancel_btn' => 'Annuller',
    'save_create_btn' => 'Gem & Opret Serie',
    'update_series_btn' => 'Opdater Serie',

    // Index Table & Actions
    'col_id' => 'ID',
    'col_internal_title' => 'Intern Titel',
    'col_title' => 'Titel',
    'col_items_count' => 'Antal Elementer',
    'col_status_languages' => 'Status og Sprog',
    'col_actions' => 'Handlinger',
    'untitled_series' => 'Uden Titel',
    'items_count_badge' => ':count Elementer',
    'locale_added_title' => ':locale: Tilføjet',
    'locale_not_added_title' => ':locale: Ikke tilføjet',
    'edit_btn' => 'Rediger',
    'delete_btn' => 'Slet',
    'confirm_delete_series' => 'Er du sikker på, at du vil slette denne serie?',
    'empty_series_title' => 'Ingen serier fundet.',
    'create_first_series' => 'Opret din første serie',

    'statuses' => [
        'draft' => 'Kladde',
        'pending' => 'Til Vurdering',
        'published' => 'Publiceret',
        'archived' => 'Arkiveret',
    ],
];