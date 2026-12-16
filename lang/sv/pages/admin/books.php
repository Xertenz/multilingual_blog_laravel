<?php
// lang/sv/pages/admin/books.php

return [
    'page_title_index' => 'Hantera Böcker & Sammanfattningar',
    'page_subtitle_index' => 'Utforska, lägg till och hantera boksammanfattningar, översättningar och affiliatelänkar.',
    'add_new_book_short' => '+ Ny Bok',

    'page_title_create' => 'Ny Boksammanfattning',
    'page_subtitle_create' => 'Skapa en flerspråkig boksammanfattning med affiliatestöd och språkspecifika omslag.',
    'save_book' => 'Spara Bok',

    'page_title_edit' => 'Redigera Boksammanfattning',
    'page_subtitle_edit' => 'Uppdatera boköversättningar, priser, affiliatelänkar och språkspecifika omslag.',
    'update_book' => 'Uppdatera Bok',

    'back_to_books' => 'Tillbaka till Böcker',
    'cancel' => 'Avbryt',

    // Table Columns
    'cover' => 'Omslag',
    'category_and_tags' => 'Kategori & Taggar',
    'internal_title' => 'Intern Titel',
    'author' => 'Författare',
    'status' => 'Status',
    'pages' => 'Sidor',
    'year' => 'År',
    'actions' => 'Åtgärder',

    // Table Values & States
    'no_image' => 'Ingen Bild',
    'no_category' => '[Ingen]',
    'not_available' => 'N/A',
    'translation_status_tooltip' => ':lang: :status',
    'translation_not_added_tooltip' => ':lang: inte tillagd ännu',
    'edit' => 'Redigera',
    'delete' => 'Radera',
    'confirm_delete_book' => 'Är du säker på att du vill radera denna bok?',
    'no_books_found' => 'Inga böcker hittades ännu. Klicka på "+ Ny Bok" för att komma igång.',

    // Global Form Fields
    'book_category' => 'Bokkategori',
    'select_category_placeholder' => '-- Välj Kategori --',
    'book_tags' => 'Boktaggar',
    'no_tags_available' => 'Inga taggar tillgängliga.',
    'general_information' => 'Allmän Information',
    'internal_title_placeholder' => 't.ex., sammanfattning-atomic-habits',
    'internal_title_hint' => 'Unik intern referens (inte synlig för besökare).',
    'published_year' => 'Publiceringsår',
    'published_year_placeholder' => 't.ex. 2023',
    'pages_count' => 'Antal Sidor',
    'pages_count_placeholder' => 't.ex. 320',
    'book_status' => 'Bokstatus',
    'main_cover_fallback' => 'Huvudomslag (Fallback)',
    'main_cover_fallback_hint' => 'Används om ett språkspecifikt omslag inte har angetts.',
    'main_cover_alt' => 'Huvudomslag',

    // Statuses
    'status_draft' => 'Utkast',
    'status_pending' => 'Att Granska',
    'status_published' => 'Publicerad',

    // Per-Language Translation Sections
    'language_translation' => ':lang-översättning',
    'book_title_lang' => 'Boktitel (:lang)',
    'book_title_placeholder' => 'Ange boktitel',
    'author_name_lang' => 'Författarnamn (:lang)',
    'author_name_placeholder' => 'Ange författarnamn',
    'cover_image_lang' => 'Omslagsbild (:lang)',
    'translation_cover_alt' => 'Omslag',
    'affiliate_url_lang' => 'Affiliate-URL (:lang)',
    'affiliate_url_placeholder' => 'https://amazon.com/...',
    'price' => 'Pris',
    'price_placeholder' => '19.99',
    'currency' => 'Valuta',
    'currency_placeholder' => 'USD',
    'slug_lang' => 'Slug (:lang)',
    'slug_placeholder' => 'Lämna tomt för att automatiskt generera från titeln',
    'status_lang' => 'Status (:lang)',
    'summary_lang' => 'Boksammanfattning / Recension (:lang)',
    'summary_placeholder' => 'Skriv en omfattande boksammanfattning här...',

    // Toast Notifications
    'toast_success' => 'Lyckades',
    'toast_error' => 'Fel',
    'toast_warning' => 'Varning',
    'toast_info' => 'Information',
];