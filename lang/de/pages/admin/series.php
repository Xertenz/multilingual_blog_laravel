<?php
// lang/de/pages/admin/series.php

return [
    // Page Titles & Subtitles
    'index_title' => 'Serien',
    'index_heading' => 'Serienverwaltung',
    'index_subtitle' => 'Verwalten und organisieren Sie Ihre Inhaltsserien in allen Bereichen',
    'create_series_btn' => '+ Serie Erstellen',

    'create_title' => 'Neue Serie Erstellen',
    'create_heading' => 'Neue Serie Erstellen',
    'create_subtitle' => 'Organisieren Sie Artikel, Community-Fälle, Bücher, Spiele und Medienzusammenfassungen in einer mehrsprachigen Playlist.',

    'edit_title' => 'Serie Bearbeiten',
    'edit_heading_prefix' => 'Serie Bearbeiten:',
    'edit_subtitle' => 'Aktualisieren Sie Serienübersetzungen, Status und verbundene Elemente.',
    'back_to_series' => 'Zurück zu den Serien',

    // General Information
    'general_info_heading' => 'Allgemeine Informationen',
    'label_field' => 'Label (Eindeutiger Bezeichner)',
    'label_placeholder' => 'z.B., serie-ungeloeste-mysterien',
    'label_help' => 'Wird programmatisch verwendet, um die Serie in Vorlagen zu identifizieren.',
    'status_field' => 'Status',

    // Translations Section
    'translations_heading' => 'Übersetzungen',
    'create_translations_hint' => 'Füllen Sie die Sprachen aus, die Sie für diese Serie unterstützen möchten.',
    'edit_translations_hint' => "Lassen Sie den Titel einer Sprache leer, um diese Übersetzung zu entfernen.",
    'series_title_label' => 'Serientitel (:locale)',
    'series_title_placeholder' => 'Serientitel eingeben',
    'slug_label' => 'Slug (:locale)',
    'slug_placeholder' => 'Leer lassen, um automatisch aus dem Titel zu generieren',
    'translation_status_label' => 'Übersetzungsstatus (:locale)',
    'description_label' => 'Beschreibung (:locale)',
    'description_placeholder' => 'Optionale Beschreibung...',

    // Connected Content Items (All 5 Morph Sections)
    'connected_articles_heading' => 'Verbundene Artikel',
    'connected_articles_create_hint' => 'Wählen Sie Artikel aus, die in diese Serie aufgenommen werden sollen.',
    'connected_articles_edit_hint' => 'Wählen Sie Artikel in dieser Serie aus oder aktualisieren Sie sie.',
    'untitled_article' => 'Artikel ohne Titel #:id',
    'no_articles_available' => 'Keine Artikel verfügbar.',

    'connected_cases_heading' => 'Verbundene Community-Fälle',
    'connected_cases_create_hint' => 'Wählen Sie Community-Fälle aus, die in diese Serie aufgenommen werden sollen.',
    'connected_cases_edit_hint' => 'Wählen Sie Community-Fälle in dieser Serie aus oder aktualisieren Sie sie.',
    'case_fallback_title' => 'Fall #:id',
    'no_cases_available' => 'Keine Community-Fälle verfügbar.',

    'connected_books_heading' => 'Verbundene Bücher',
    'connected_books_create_hint' => 'Wählen Sie Bücher aus, die in diese Serie aufgenommen werden sollen.',
    'connected_books_edit_hint' => 'Wählen Sie Bücher in dieser Serie aus oder aktualisieren Sie sie.',
    'book_fallback_title' => 'Buch #:id',
    'no_books_available' => 'Keine Bücher verfügbar.',

    'connected_games_heading' => 'Verbundene Spiele',
    'connected_games_create_hint' => 'Wählen Sie Spiele aus, die in diese Serie aufgenommen werden sollen.',
    'connected_games_edit_hint' => 'Wählen Sie Spiele in dieser Serie aus oder aktualisieren Sie sie.',
    'game_fallback_title' => 'Spiel #:id',
    'no_games_available' => 'Keine Spiele verfügbar.',

    'connected_media_heading' => 'Verbundene Medienzusammenfassungen',
    'connected_media_create_hint' => 'Wählen Sie Medienzusammenfassungen aus, die in diese Serie aufgenommen werden sollen.',
    'connected_media_edit_hint' => 'Wählen Sie Medienzusammenfassungen in dieser Serie aus oder aktualisieren Sie sie.',
    'media_fallback_title' => 'Medium #:id',
    'no_media_available' => 'Keine Medienzusammenfassungen verfügbar.',

    // Form Buttons
    'cancel_btn' => 'Abbrechen',
    'save_create_btn' => 'Speichern & Serie Erstellen',
    'update_series_btn' => 'Serie Aktualisieren',

    // Index Table & Actions
    'col_id' => 'ID',
    'col_internal_title' => 'Interner Titel',
    'col_title' => 'Titel',
    'col_items_count' => 'Anzahl der Elemente',
    'col_status_languages' => 'Status & Sprachen',
    'col_actions' => 'Aktionen',
    'untitled_series' => 'Ohne Titel',
    'items_count_badge' => ':count Elemente',
    'locale_added_title' => ':locale: Hinzugefügt',
    'locale_not_added_title' => ':locale: Nicht hinzugefügt',
    'edit_btn' => 'Bearbeiten',
    'delete_btn' => 'Löschen',
    'confirm_delete_series' => 'Sind Sie sicher, dass Sie diese Serie löschen möchten?',
    'empty_series_title' => 'Keine Serien gefunden.',
    'create_first_series' => 'Erstellen Sie Ihre erste Serie',

    'statuses' => [
        'draft' => 'Entwurf',
        'pending' => 'Ausstehende Überprüfung',
        'published' => 'Veröffentlicht',
        'archived' => 'Archiviert',
    ],
];