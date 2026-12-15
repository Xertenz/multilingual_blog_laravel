<?php
// lang/de/pages/admin/books.php

return [
    'page_title_index' => 'Bücher & Zusammenfassungen Verwalten',
    'page_subtitle_index' => 'Entdecken, hinzufügen und verwalten Sie Buchzusammenfassungen, Übersetzungen und Affiliate-Links.',
    'add_new_book_short' => '+ Neues Buch Hinzufügen',

    'page_title_create' => 'Neue Buchzusammenfassung Hinzufügen',
    'page_subtitle_create' => 'Erstellen Sie eine mehrsprachige Buchzusammenfassung mit Affiliate-Unterstützung und sprachspezifischen Covern.',
    'save_book' => 'Buch Speichern',

    'page_title_edit' => 'Buchzusammenfassung Bearbeiten',
    'page_subtitle_edit' => 'Aktualisieren Sie Buchübersetzungen, Preise, Affiliate-Links und sprachspezifische Cover.',
    'update_book' => 'Buch Aktualisieren',

    'back_to_books' => 'Zurück zu den Büchern',
    'cancel' => 'Abbrechen',

    // Table Columns
    'cover' => 'Cover',
    'category_and_tags' => 'Kategorie & Tags',
    'internal_title' => 'Interner Titel',
    'author' => 'Autor',
    'status' => 'Status',
    'pages' => 'Seiten',
    'year' => 'Jahr',
    'actions' => 'Aktionen',

    // Table Values & States
    'no_image' => 'Kein Bild',
    'no_category' => '[Null]',
    'not_available' => 'N/V',
    'translation_status_tooltip' => ':lang: :status',
    'translation_not_added_tooltip' => ':lang: Noch nicht hinzugefügt',
    'edit' => 'Bearbeiten',
    'delete' => 'Löschen',
    'confirm_delete_book' => 'Sind Sie sicher, dass Sie dieses Buch löschen möchten?',
    'no_books_found' => 'Noch keine Bücher gefunden. Klicken Sie auf "+ Neues Buch Hinzufügen", um zu beginnen.',

    // Global Form Fields
    'book_category' => 'Buchkategorie',
    'select_category_placeholder' => '-- Kategorie Auswählen --',
    'book_tags' => 'Buch-Tags',
    'no_tags_available' => 'Keine Tags verfügbar.',
    'general_information' => 'Allgemeine Informationen',
    'internal_title_placeholder' => 'z.B., atomare-gewohnheiten-zusammenfassung',
    'internal_title_hint' => 'Eindeutiger interner Referenzbezeichner (wird Besuchern nicht angezeigt).',
    'published_year' => 'Veröffentlichungsjahr',
    'published_year_placeholder' => 'z.B. 2023',
    'pages_count' => 'Seitenanzahl',
    'pages_count_placeholder' => 'z.B. 320',
    'book_status' => 'Buchstatus',
    'main_cover_fallback' => 'Hauptcover-Bild (Fallback)',
    'main_cover_fallback_hint' => 'Wird verwendet, wenn kein sprachspezifisches Cover bereitgestellt wird.',
    'main_cover_alt' => 'Hauptcover',

    // Statuses
    'status_draft' => 'Entwurf',
    'status_pending' => 'Ausstehend',
    'status_published' => 'Veröffentlicht',

    // Per-Language Translation Sections
    'language_translation' => ':lang-Übersetzung',
    'book_title_lang' => 'Buchtitel (:lang)',
    'book_title_placeholder' => 'Buchtitel eingeben',
    'author_name_lang' => 'Autorenname (:lang)',
    'author_name_placeholder' => 'Autorenname eingeben',
    'cover_image_lang' => 'Cover-Bild (:lang)',
    'translation_cover_alt' => 'Cover',
    'affiliate_url_lang' => 'Affiliate-URL (:lang)',
    'affiliate_url_placeholder' => 'https://amazon.com/...',
    'price' => 'Preis',
    'price_placeholder' => '19.99',
    'currency' => 'Währung',
    'currency_placeholder' => 'USD',
    'slug_lang' => 'Slug (:lang)',
    'slug_placeholder' => 'Leer lassen, um automatisch aus dem Titel zu generieren',
    'status_lang' => 'Status (:lang)',
    'summary_lang' => 'Buchzusammenfassung / Rezension (:lang)',
    'summary_placeholder' => 'Schreiben Sie hier eine umfassende Buchzusammenfassung...',

    // Toast Notifications
    'toast_success' => 'Erfolg',
    'toast_error' => 'Fehler',
    'toast_warning' => 'Warnung',
    'toast_info' => 'Information',
];