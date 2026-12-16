<?php
// lang/nb/pages/admin/books.php

return [
    'page_title_index' => 'Administrer Bøker & Sammendrag',
    'page_subtitle_index' => 'Utforsk, legg til og administrer boksammendrag, oversettelser og affiliate-lenker.',
    'add_new_book_short' => '+ Ny Bok',

    'page_title_create' => 'Nytt Boksammendrag',
    'page_subtitle_create' => 'Opprett et flerspråklig boksammendrag med affiliate-støtte og språkspesifikke omslag.',
    'save_book' => 'Lagre Bok',

    'page_title_edit' => 'Rediger Boksammendrag',
    'page_subtitle_edit' => 'Oppdater bokoversettelser, priser, affiliate-lenker og språkspesifikke omslag.',
    'update_book' => 'Oppdater Bok',

    'back_to_books' => 'Tilbake til Bøker',
    'cancel' => 'Avbryt',

    // Table Columns
    'cover' => 'Omslag',
    'category_and_tags' => 'Kategori & Tagger',
    'internal_title' => 'Intern Tittel',
    'author' => 'Forfatter',
    'status' => 'Status',
    'pages' => 'Sider',
    'year' => 'År',
    'actions' => 'Handlinger',

    // Table Values & States
    'no_image' => 'Ingen Bilde',
    'no_category' => '[Ingen]',
    'not_available' => 'N/A',
    'translation_status_tooltip' => ':lang: :status',
    'translation_not_added_tooltip' => ':lang: ikke lagt til ennå',
    'edit' => 'Rediger',
    'delete' => 'Slett',
    'confirm_delete_book' => 'Er du sikker på at du vil slette denne boken?',
    'no_books_found' => 'Ingen bøker funnet ennå. Klikk "+ Ny Bok" for å komme i gang.',

    // Global Form Fields
    'book_category' => 'Bokkategori',
    'select_category_placeholder' => '-- Velg Kategori --',
    'book_tags' => 'Boktagger',
    'no_tags_available' => 'Ingen tagger tilgjengelig.',
    'general_information' => 'Generell Informasjon',
    'internal_title_placeholder' => 'f.eks., sammendrag-atomic-habits',
    'internal_title_hint' => 'Unik intern referanse (ikke synlig for besøkende).',
    'published_year' => 'Publiseringsår',
    'published_year_placeholder' => 'f.eks. 2023',
    'pages_count' => 'Antall Sider',
    'pages_count_placeholder' => 'f.eks. 320',
    'book_status' => 'Bokstatus',
    'main_cover_fallback' => 'Hovedomslag (Fallback)',
    'main_cover_fallback_hint' => 'Brukes hvis et språkspesifikt omslag ikke er oppgitt.',
    'main_cover_alt' => 'Hovedomslag',

    // Statuses
    'status_draft' => 'Utkast',
    'status_pending' => 'Til Vurdering',
    'status_published' => 'Publisert',

    // Per-Language Translation Sections
    'language_translation' => ':lang-oversettelse',
    'book_title_lang' => 'Boktittel (:lang)',
    'book_title_placeholder' => 'Skriv inn boktittel',
    'author_name_lang' => 'Forfatternavn (:lang)',
    'author_name_placeholder' => 'Skriv inn forfatternavn',
    'cover_image_lang' => 'Omslagsbilde (:lang)',
    'translation_cover_alt' => 'Omslag',
    'affiliate_url_lang' => 'Affiliate-URL (:lang)',
    'affiliate_url_placeholder' => 'https://amazon.com/...',
    'price' => 'Pris',
    'price_placeholder' => '19.99',
    'currency' => 'Valuta',
    'currency_placeholder' => 'USD',
    'slug_lang' => 'Slug (:lang)',
    'slug_placeholder' => 'La stå tom for å generere automatisk fra tittelen',
    'status_lang' => 'Status (:lang)',
    'summary_lang' => 'Boksammendrag / Anmeldelse (:lang)',
    'summary_placeholder' => 'Skriv et omfattende boksammendrag her...',

    // Toast Notifications
    'toast_success' => 'Suksess',
    'toast_error' => 'Feil',
    'toast_warning' => 'Advarsel',
    'toast_info' => 'Informasjon',
];