<?php
// lang/nl/pages/admin/series.php

return [
    // Page Titles & Subtitles
    'index_title' => 'Series',
    'index_heading' => 'Series Beheer',
    'index_subtitle' => 'Beheer en organiseer je inhoudseries in alle secties',
    'create_series_btn' => '+ Nieuwe Serie',

    'create_title' => 'Nieuwe Serie',
    'create_heading' => 'Nieuwe Serie',
    'create_subtitle' => 'Organiseer artikelen, community zaken, boeken, games en media samenvattingen in een meertalige playlist.',

    'edit_title' => 'Serie Bewerken',
    'edit_heading_prefix' => 'Serie Bewerken:',
    'edit_subtitle' => 'Werk vertalingen, status en gekoppelde items van de serie bij.',
    'back_to_series' => 'Terug naar Series',

    // General Information
    'general_info_heading' => 'Algemene Informatie',
    'label_field' => 'Label (Unieke Identificatie)',
    'label_placeholder' => 'bijv., serie-onopgeloste-mysteries',
    'label_help' => 'Wordt programmatisch gebruikt om de serie in templates te identificeren.',
    'status_field' => 'Status',

    // Translations Section
    'translations_heading' => 'Vertalingen',
    'create_translations_hint' => 'Vul de talen in die je voor deze serie wilt ondersteunen.',
    'edit_translations_hint' => "Laat de titel van een taal leeg om die vertaling te verwijderen.",
    'series_title_label' => 'Serietitel (:locale)',
    'series_title_placeholder' => 'Voer serietitel in',
    'slug_label' => 'Slug (:locale)',
    'slug_placeholder' => 'Laat leeg om automatisch te genereren uit de titel',
    'translation_status_label' => 'Vertaalstatus (:locale)',
    'description_label' => 'Beschrijving (:locale)',
    'description_placeholder' => 'Optionele beschrijving...',

    // Connected Content Items
    'connected_articles_heading' => 'Gekoppelde Artikelen',
    'connected_articles_create_hint' => 'Selecteer artikelen om op te nemen in deze serie.',
    'connected_articles_edit_hint' => 'Selecteer of werk artikelen in deze serie bij.',
    'untitled_article' => 'Artikel Zonder Titel #:id',
    'no_articles_available' => 'Geen artikelen beschikbaar.',

    'connected_cases_heading' => 'Gekoppelde Community Zaken',
    'connected_cases_create_hint' => 'Selecteer community zaken om op te nemen in deze serie.',
    'connected_cases_edit_hint' => 'Selecteer of werk community zaken in deze serie bij.',
    'case_fallback_title' => 'Zaak #:id',
    'no_cases_available' => 'Geen community zaken beschikbaar.',

    'connected_books_heading' => 'Gekoppelde Boeken',
    'connected_books_create_hint' => 'Selecteer boeken om op te nemen in deze serie.',
    'connected_books_edit_hint' => 'Selecteer of werk boeken in deze serie bij.',
    'book_fallback_title' => 'Boek #:id',
    'no_books_available' => 'Geen boeken beschikbaar.',

    'connected_games_heading' => 'Gekoppelde Games',
    'connected_games_create_hint' => 'Selecteer games om op te nemen in deze serie.',
    'connected_games_edit_hint' => 'Selecteer of werk games in deze serie bij.',
    'game_fallback_title' => 'Game #:id',
    'no_games_available' => 'Geen games beschikbaar.',

    'connected_media_heading' => 'Gekoppelde Media Samenvattingen',
    'connected_media_create_hint' => 'Selecteer media samenvattingen om op te nemen in deze serie.',
    'connected_media_edit_hint' => 'Selecteer of werk media samenvattingen in deze serie bij.',
    'media_fallback_title' => 'Media #:id',
    'no_media_available' => 'Geen media samenvattingen beschikbaar.',

    // Form Buttons
    'cancel_btn' => 'Annuleren',
    'save_create_btn' => 'Opslaan & Serie Aanmaken',
    'update_series_btn' => 'Serie Bijwerken',

    // Index Table & Actions
    'col_id' => 'ID',
    'col_internal_title' => 'Interne Titel',
    'col_title' => 'Titel',
    'col_items_count' => 'Aantal Items',
    'col_status_languages' => 'Status en Talen',
    'col_actions' => 'Acties',
    'untitled_series' => 'Zonder Titel',
    'items_count_badge' => ':count Items',
    'locale_added_title' => ':locale: Toegevoegd',
    'locale_not_added_title' => ':locale: Niet toegevoegd',
    'edit_btn' => 'Bewerken',
    'delete_btn' => 'Verwijderen',
    'confirm_delete_series' => 'Weet je zeker dat je deze serie wilt verwijderen?',
    'empty_series_title' => 'Geen series gevonden.',
    'create_first_series' => 'Maak je eerste serie',

    'statuses' => [
        'draft' => 'Concept',
        'pending' => 'In Afwachting van Beoordeling',
        'published' => 'Gepubliceerd',
        'archived' => 'Gearchiveerd',
    ],
];