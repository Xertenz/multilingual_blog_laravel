<?php
// lang/it/pages/admin/books.php

return [
    'page_title_index' => 'Gestione Libri e Riepiloghi',
    'page_subtitle_index' => 'Esplora, aggiungi e gestisci riepiloghi di libri, traduzioni e link affiliati.',
    'add_new_book_short' => '+ Nuovo Libro',

    'page_title_create' => 'Nuovo Riepilogo Libro',
    'page_subtitle_create' => 'Crea un riepilogo multilingue con supporto affiliato e copertine per lingua.',
    'save_book' => 'Salva Libro',

    'page_title_edit' => 'Modifica Riepilogo Libro',
    'page_subtitle_edit' => 'Aggiorna traduzioni, prezzi, link affiliati e copertine per lingua.',
    'update_book' => 'Aggiorna Libro',

    'back_to_books' => 'Torna ai Libri',
    'cancel' => 'Annulla',

    // Table Columns
    'cover' => 'Copertina',
    'category_and_tags' => 'Categoria e Tag',
    'internal_title' => 'Titolo Interno',
    'author' => 'Autore',
    'status' => 'Stato',
    'pages' => 'Pagine',
    'year' => 'Anno',
    'actions' => 'Azioni',

    // Table Values & States
    'no_image' => 'Nessuna Immagine',
    'no_category' => '[Nessuna]',
    'not_available' => 'N/D',
    'translation_status_tooltip' => ':lang: :status',
    'translation_not_added_tooltip' => ':lang: non ancora aggiunta',
    'edit' => 'Modifica',
    'delete' => 'Elimina',
    'confirm_delete_book' => 'Vuoi davvero eliminare questo libro?',
    'no_books_found' => 'Nessun libro trovato. Clicca "+ Nuovo Libro" per iniziare.',

    // Global Form Fields
    'book_category' => 'Categoria Libro',
    'select_category_placeholder' => '-- Seleziona Categoria --',
    'book_tags' => 'Tag del Libro',
    'no_tags_available' => 'Nessun tag disponibile.',
    'general_information' => 'Informazioni Generali',
    'internal_title_placeholder' => 'es. riepilogo-abitudini-atomiche',
    'internal_title_hint' => 'Identificativo interno univoco (non visibile ai visitatori).',
    'published_year' => 'Anno di Pubblicazione',
    'published_year_placeholder' => 'es. 2023',
    'pages_count' => 'Numero di Pagine',
    'pages_count_placeholder' => 'es. 320',
    'book_status' => 'Stato del Libro',
    'main_cover_fallback' => 'Copertina Principale (Fallback)',
    'main_cover_fallback_hint' => 'Usata se non è disponibile una copertina specifica per lingua.',
    'main_cover_alt' => 'Copertina Principale',

    // Statuses
    'status_draft' => 'Bozza',
    'status_pending' => 'In Attesa',
    'status_published' => 'Pubblicato',

    // Per-Language Translation Sections
    'language_translation' => 'Traduzione :lang',
    'book_title_lang' => 'Titolo del Libro (:lang)',
    'book_title_placeholder' => 'Inserisci il titolo del libro',
    'author_name_lang' => 'Nome dell\'Autore (:lang)',
    'author_name_placeholder' => 'Inserisci il nome dell\'autore',
    'cover_image_lang' => 'Copertina (:lang)',
    'translation_cover_alt' => 'Copertina',
    'affiliate_url_lang' => 'URL Affiliato (:lang)',
    'affiliate_url_placeholder' => 'https://amazon.com/...',
    'price' => 'Prezzo',
    'price_placeholder' => '19.99',
    'currency' => 'Valuta',
    'currency_placeholder' => 'USD',
    'slug_lang' => 'Slug (:lang)',
    'slug_placeholder' => 'Lascia vuoto per generarlo dal titolo',
    'status_lang' => 'Stato (:lang)',
    'summary_lang' => 'Riepilogo / Recensione (:lang)',
    'summary_placeholder' => 'Scrivi qui un riepilogo completo del libro...',

    // Toast Notifications
    'toast_success' => 'Fatto',
    'toast_error' => 'Errore',
    'toast_warning' => 'Attenzione',
    'toast_info' => 'Info',
];