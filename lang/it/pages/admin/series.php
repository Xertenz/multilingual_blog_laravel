<?php
// lang/it/pages/admin/series.php

return [
    // Page Titles & Subtitles
    'index_title' => 'Serie',
    'index_heading' => 'Gestione Serie',
    'index_subtitle' => 'Gestisci e organizza le tue serie di contenuti in tutte le sezioni',
    'create_series_btn' => '+ Nuova Serie',

    'create_title' => 'Nuova Serie',
    'create_heading' => 'Nuova Serie',
    'create_subtitle' => 'Organizza articoli, casi community, libri, giochi e riepiloghi media in una playlist multilingue.',

    'edit_title' => 'Modifica Serie',
    'edit_heading_prefix' => 'Modifica Serie:',
    'edit_subtitle' => 'Aggiorna traduzioni, stato e contenuti collegati alla serie.',
    'back_to_series' => 'Torna alle Serie',

    // General Information
    'general_info_heading' => 'Informazioni Generali',
    'label_field' => 'Etichetta (Identificativo Univoco)',
    'label_placeholder' => 'es. serie-misteri-irrisolti',
    'label_help' => 'Usata dal sistema per identificare la serie nei template.',
    'status_field' => 'Stato',

    // Translations Section
    'translations_heading' => 'Traduzioni',
    'create_translations_hint' => 'Compila le lingue che vuoi supportare per questa serie.',
    'edit_translations_hint' => "Lascia vuoto il titolo di una lingua per rimuovere quella traduzione.",
    'series_title_label' => 'Titolo Serie (:locale)',
    'series_title_placeholder' => 'Inserisci il titolo della serie',
    'slug_label' => 'Slug (:locale)',
    'slug_placeholder' => 'Lascia vuoto per generarlo dal titolo',
    'translation_status_label' => 'Stato Traduzione (:locale)',
    'description_label' => 'Descrizione (:locale)',
    'description_placeholder' => 'Descrizione facoltativa...',

    // Connected Content Items
    'connected_articles_heading' => 'Articoli Collegati',
    'connected_articles_create_hint' => 'Seleziona gli articoli da includere in questa serie.',
    'connected_articles_edit_hint' => 'Seleziona o aggiorna gli articoli di questa serie.',
    'untitled_article' => 'Articolo Senza Titolo #:id',
    'no_articles_available' => 'Nessun articolo disponibile.',

    'connected_cases_heading' => 'Casi Community Collegati',
    'connected_cases_create_hint' => 'Seleziona i casi community da includere in questa serie.',
    'connected_cases_edit_hint' => 'Seleziona o aggiorna i casi community di questa serie.',
    'case_fallback_title' => 'Caso #:id',
    'no_cases_available' => 'Nessun caso community disponibile.',

    'connected_books_heading' => 'Libri Collegati',
    'connected_books_create_hint' => 'Seleziona i libri da includere in questa serie.',
    'connected_books_edit_hint' => 'Seleziona o aggiorna i libri di questa serie.',
    'book_fallback_title' => 'Libro #:id',
    'no_books_available' => 'Nessun libro disponibile.',

    'connected_games_heading' => 'Giochi Collegati',
    'connected_games_create_hint' => 'Seleziona i giochi da includere in questa serie.',
    'connected_games_edit_hint' => 'Seleziona o aggiorna i giochi di questa serie.',
    'game_fallback_title' => 'Gioco #:id',
    'no_games_available' => 'Nessun gioco disponibile.',

    'connected_media_heading' => 'Riepiloghi Media Collegati',
    'connected_media_create_hint' => 'Seleziona i riepiloghi media da includere in questa serie.',
    'connected_media_edit_hint' => 'Seleziona o aggiorna i riepiloghi media di questa serie.',
    'media_fallback_title' => 'Media #:id',
    'no_media_available' => 'Nessun riepilogo media disponibile.',

    // Form Buttons
    'cancel_btn' => 'Annulla',
    'save_create_btn' => 'Salva e Crea Serie',
    'update_series_btn' => 'Aggiorna Serie',

    // Index Table & Actions
    'col_id' => 'ID',
    'col_internal_title' => 'Titolo Interno',
    'col_title' => 'Titolo',
    'col_items_count' => 'Numero Elementi',
    'col_status_languages' => 'Stato e Lingue',
    'col_actions' => 'Azioni',
    'untitled_series' => 'Senza Titolo',
    'items_count_badge' => ':count Elementi',
    'locale_added_title' => ':locale: Aggiunta',
    'locale_not_added_title' => ':locale: Non aggiunta',
    'edit_btn' => 'Modifica',
    'delete_btn' => 'Elimina',
    'confirm_delete_series' => 'Vuoi davvero eliminare questa serie?',
    'empty_series_title' => 'Nessuna serie trovata.',
    'create_first_series' => 'Crea la tua prima serie',

    'statuses' => [
        'draft' => 'Bozza',
        'pending' => 'In Attesa di Revisione',
        'published' => 'Pubblicata',
        'archived' => 'Archiviata',
    ],
];