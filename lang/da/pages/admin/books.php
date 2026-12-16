<?php
// lang/da/pages/admin/books.php

return [
    'page_title_index' => 'Administrer Bøger & Sammendrag',
    'page_subtitle_index' => 'Udforsk, tilføj og administrer bogsammendrag, oversættelser og affiliate-links.',
    'add_new_book_short' => '+ Ny Bog',

    'page_title_create' => 'Nyt Bogsammendrag',
    'page_subtitle_create' => 'Opret et flersproget bogsammendrag med affiliate-støtte og sprogspecifikke omslag.',
    'save_book' => 'Gem Bog',

    'page_title_edit' => 'Rediger Bogsammendrag',
    'page_subtitle_edit' => 'Opdater bogoversættelser, priser, affiliate-links og sprogspecifikke omslag.',
    'update_book' => 'Opdater Bog',

    'back_to_books' => 'Tilbage til Bøger',
    'cancel' => 'Annuller',

    // Table Columns
    'cover' => 'Omslag',
    'category_and_tags' => 'Kategori & Tags',
    'internal_title' => 'Intern Titel',
    'author' => 'Forfatter',
    'status' => 'Status',
    'pages' => 'Sider',
    'year' => 'År',
    'actions' => 'Handlinger',

    // Table Values & States
    'no_image' => 'Intet Billede',
    'no_category' => '[Ingen]',
    'not_available' => 'N/A',
    'translation_status_tooltip' => ':lang: :status',
    'translation_not_added_tooltip' => ':lang: ikke tilføjet endnu',
    'edit' => 'Rediger',
    'delete' => 'Slet',
    'confirm_delete_book' => 'Er du sikker på, at du vil slette denne bog?',
    'no_books_found' => 'Ingen bøger fundet endnu. Klik "+ Ny Bog" for at komme i gang.',

    // Global Form Fields
    'book_category' => 'Bogkategori',
    'select_category_placeholder' => '-- Vælg Kategori --',
    'book_tags' => 'Bogtags',
    'no_tags_available' => 'Ingen tags tilgængelige.',
    'general_information' => 'Generel Information',
    'internal_title_placeholder' => 'f.eks., sammendrag-atomic-habits',
    'internal_title_hint' => 'Unik intern reference (ikke synlig for besøgende).',
    'published_year' => 'Publiceringsår',
    'published_year_placeholder' => 'f.eks. 2023',
    'pages_count' => 'Antal Sider',
    'pages_count_placeholder' => 'f.eks. 320',
    'book_status' => 'Bogstatus',
    'main_cover_fallback' => 'Hovedomslag (Fallback)',
    'main_cover_fallback_hint' => 'Bruges, hvis der ikke er angivet et sprogspecifikt omslag.',
    'main_cover_alt' => 'Hovedomslag',

    // Statuses
    'status_draft' => 'Kladde',
    'status_pending' => 'Til Vurdering',
    'status_published' => 'Publiceret',

    // Per-Language Translation Sections
    'language_translation' => ':lang-oversættelse',
    'book_title_lang' => 'Bogtitel (:lang)',
    'book_title_placeholder' => 'Indtast bogtitel',
    'author_name_lang' => 'Forfatternavn (:lang)',
    'author_name_placeholder' => 'Indtast forfatternavn',
    'cover_image_lang' => 'Omslagsbillede (:lang)',
    'translation_cover_alt' => 'Omslag',
    'affiliate_url_lang' => 'Affiliate-URL (:lang)',
    'affiliate_url_placeholder' => 'https://amazon.com/...',
    'price' => 'Pris',
    'price_placeholder' => '19.99',
    'currency' => 'Valuta',
    'currency_placeholder' => 'USD',
    'slug_lang' => 'Slug (:lang)',
    'slug_placeholder' => 'Lad stå tom for automatisk generering fra titlen',
    'status_lang' => 'Status (:lang)',
    'summary_lang' => 'Bogsammendrag / Anmeldelse (:lang)',
    'summary_placeholder' => 'Skriv et omfattende bogsammendrag her...',

    // Toast Notifications
    'toast_success' => 'Succes',
    'toast_error' => 'Fejl',
    'toast_warning' => 'Advarsel',
    'toast_info' => 'Information',
];