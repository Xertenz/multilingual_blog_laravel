<?php
// lang/sv/pages/admin/series.php

return [
    // Page Titles & Subtitles
    'index_title' => 'Serier',
    'index_heading' => 'Seriehantering',
    'index_subtitle' => 'Hantera och organisera dina innehållsserier i alla sektioner',
    'create_series_btn' => '+ Ny Serie',

    'create_title' => 'Ny Serie',
    'create_heading' => 'Ny Serie',
    'create_subtitle' => 'Organisera artiklar, community-ärenden, böcker, spel och mediesammanfattningar i en flerspråkig spellista.',

    'edit_title' => 'Redigera Serie',
    'edit_heading_prefix' => 'Redigera Serie:',
    'edit_subtitle' => 'Uppdatera översättningar, status och kopplade objekt för serien.',
    'back_to_series' => 'Tillbaka till Serier',

    // General Information
    'general_info_heading' => 'Allmän Information',
    'label_field' => 'Etikett (Unik Identifierare)',
    'label_placeholder' => 't.ex., serie-olösta-mysterier',
    'label_help' => 'Används programmatiskt för att identifiera serien i mallar.',
    'status_field' => 'Status',

    // Translations Section
    'translations_heading' => 'Översättningar',
    'create_translations_hint' => 'Fyll i de språk du vill stödja för denna serie.',
    'edit_translations_hint' => "Lämna titeln för ett språk tom för att ta bort den översättningen.",
    'series_title_label' => 'Serietitel (:locale)',
    'series_title_placeholder' => 'Ange serietitel',
    'slug_label' => 'Slug (:locale)',
    'slug_placeholder' => 'Lämna tomt för att automatiskt generera från titeln',
    'translation_status_label' => 'Översättningsstatus (:locale)',
    'description_label' => 'Beskrivning (:locale)',
    'description_placeholder' => 'Valfri beskrivning...',

    // Connected Content Items
    'connected_articles_heading' => 'Kopplade Artiklar',
    'connected_articles_create_hint' => 'Välj artiklar att inkludera i denna serie.',
    'connected_articles_edit_hint' => 'Välj eller uppdatera artiklar i denna serie.',
    'untitled_article' => 'Artikel Utan Titel #:id',
    'no_articles_available' => 'Inga artiklar tillgängliga.',

    'connected_cases_heading' => 'Kopplade Community-ärenden',
    'connected_cases_create_hint' => 'Välj community-ärenden att inkludera i denna serie.',
    'connected_cases_edit_hint' => 'Välj eller uppdatera community-ärenden i denna serie.',
    'case_fallback_title' => 'Ärende #:id',
    'no_cases_available' => 'Inga community-ärenden tillgängliga.',

    'connected_books_heading' => 'Kopplade Böcker',
    'connected_books_create_hint' => 'Välj böcker att inkludera i denna serie.',
    'connected_books_edit_hint' => 'Välj eller uppdatera böcker i denna serie.',
    'book_fallback_title' => 'Bok #:id',
    'no_books_available' => 'Inga böcker tillgängliga.',

    'connected_games_heading' => 'Kopplade Spel',
    'connected_games_create_hint' => 'Välj spel att inkludera i denna serie.',
    'connected_games_edit_hint' => 'Välj eller uppdatera spel i denna serie.',
    'game_fallback_title' => 'Spel #:id',
    'no_games_available' => 'Inga spel tillgängliga.',

    'connected_media_heading' => 'Kopplade Mediesammanfattningar',
    'connected_media_create_hint' => 'Välj mediesammanfattningar att inkludera i denna serie.',
    'connected_media_edit_hint' => 'Välj eller uppdatera mediesammanfattningar i denna serie.',
    'media_fallback_title' => 'Medie #:id',
    'no_media_available' => 'Inga mediesammanfattningar tillgängliga.',

    // Form Buttons
    'cancel_btn' => 'Avbryt',
    'save_create_btn' => 'Spara & Skapa Serie',
    'update_series_btn' => 'Uppdatera Serie',

    // Index Table & Actions
    'col_id' => 'ID',
    'col_internal_title' => 'Intern Titel',
    'col_title' => 'Titel',
    'col_items_count' => 'Antal Objekt',
    'col_status_languages' => 'Status och Språk',
    'col_actions' => 'Åtgärder',
    'untitled_series' => 'Utan Titel',
    'items_count_badge' => ':count Objekt',
    'locale_added_title' => ':locale: Tillagd',
    'locale_not_added_title' => ':locale: Inte tillagd',
    'edit_btn' => 'Redigera',
    'delete_btn' => 'Radera',
    'confirm_delete_series' => 'Är du säker på att du vill radera denna serie?',
    'empty_series_title' => 'Inga serier hittades.',
    'create_first_series' => 'Skapa din första serie',

    'statuses' => [
        'draft' => 'Utkast',
        'pending' => 'Att Granska',
        'published' => 'Publicerad',
        'archived' => 'Arkiverad',
    ],
];