<?php

return [
    // Page Titles & Subtitles
    'index_title' => 'Series',
    'index_heading' => 'Series Management',
    'index_subtitle' => 'Manage and organize your content series across all sections',
    'create_series_btn' => '+ Create Series',

    'create_title' => 'Create New Series',
    'create_heading' => 'Create New Series',
    'create_subtitle' => 'Organize articles, community cases, books, games, and media summaries into a multi-language playlist.',

    'edit_title' => 'Edit Series',
    'edit_heading_prefix' => 'Edit Series:',
    'edit_subtitle' => 'Update series translations, status, and connected items.',
    'back_to_series' => 'Back to Series',

    // General Information
    'general_info_heading' => 'General Information',
    'label_field' => 'Label (Unique Identifier)',
    'label_placeholder' => 'e.g., unsolved-mysteries-series',
    'label_help' => 'Used programmatically to identify the series in templates.',
    'status_field' => 'Status',

    // Translations Section
    'translations_heading' => 'Translations',
    'create_translations_hint' => 'Fill in the languages you want to support for this series.',
    'edit_translations_hint' => "Leave a language's title blank to remove that translation.",
    'series_title_label' => 'Series Title (:locale)',
    'series_title_placeholder' => 'Enter series title',
    'slug_label' => 'Slug (:locale)',
    'slug_placeholder' => 'Leave blank to auto-generate from title',
    'translation_status_label' => 'Translation Status (:locale)',
    'description_label' => 'Description (:locale)',
    'description_placeholder' => 'Optional description...',

    // Connected Content Items (All 5 Morph Sections)
    'connected_articles_heading' => 'Connected Articles',
    'connected_articles_create_hint' => 'Select articles to include in this series.',
    'connected_articles_edit_hint' => 'Select or update articles in this series.',
    'untitled_article' => 'Untitled Article #:id',
    'no_articles_available' => 'No articles available.',

    'connected_cases_heading' => 'Connected Community Cases',
    'connected_cases_create_hint' => 'Select community cases to include in this series.',
    'connected_cases_edit_hint' => 'Select or update community cases in this series.',
    'case_fallback_title' => 'Case #:id',
    'no_cases_available' => 'No community cases available.',

    'connected_books_heading' => 'Connected Books',
    'connected_books_create_hint' => 'Select books to include in this series.',
    'connected_books_edit_hint' => 'Select or update books in this series.',
    'book_fallback_title' => 'Book #:id',
    'no_books_available' => 'No books available.',

    'connected_games_heading' => 'Connected Games',
    'connected_games_create_hint' => 'Select games to include in this series.',
    'connected_games_edit_hint' => 'Select or update games in this series.',
    'game_fallback_title' => 'Game #:id',
    'no_games_available' => 'No games available.',

    'connected_media_heading' => 'Connected Media Summaries',
    'connected_media_create_hint' => 'Select media summaries to include in this series.',
    'connected_media_edit_hint' => 'Select or update media summaries in this series.',
    'media_fallback_title' => 'Media #:id',
    'no_media_available' => 'No media summaries available.',

    // Form Buttons
    'cancel_btn' => 'Cancel',
    'save_create_btn' => 'Save & Create Series',
    'update_series_btn' => 'Update Series',

    // Index Table & Actions
    'col_id' => 'ID',
    'col_internal_title' => 'Internal Title',
    'col_title' => 'Title',
    'col_items_count' => 'Items Count',
    'col_status_languages' => 'Status & Languages',
    'col_actions' => 'Actions',
    'untitled_series' => 'Untitled',
    'items_count_badge' => ':count Items',
    'locale_added_title' => ':locale: Added',
    'locale_not_added_title' => ':locale: Not added',
    'edit_btn' => 'Edit',
    'delete_btn' => 'Delete',
    'confirm_delete_series' => 'Are you sure you want to delete this series?',
    'empty_series_title' => 'No series found.',
    'create_first_series' => 'Create your first series',

    'statuses' => [
        'draft' => 'Draft',
        'pending' => 'Pending Review',
        'published' => 'Published',
        'archived' => 'Archived',
    ],
];
