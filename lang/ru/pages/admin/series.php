<?php

return [
    // Page Titles & Subtitles
    'index_title' => 'Серии',
    'index_heading' => 'Управление сериями',
    'index_subtitle' => 'Управляйте и систематизируйте серии материалов во всех разделах',
    'create_series_btn' => '+ Создать серию',

    'create_title' => 'Создать новую серию',
    'create_heading' => 'Создать новую серию',
    'create_subtitle' => 'Объединяйте статьи, дела сообщества, книги, игры и обзоры медиа в многоязычную подборку.',

    'edit_title' => 'Редактировать серию',
    'edit_heading_prefix' => 'Редактировать серию:',
    'edit_subtitle' => 'Обновите переводы серии, статус и связанные материалы.',
    'back_to_series' => 'Назад к сериям',

    // General Information
    'general_info_heading' => 'Общая информация',
    'label_field' => 'Метка (уникальный идентификатор)',
    'label_placeholder' => 'например: unsolved-mysteries-series',
    'label_help' => 'Используется в коде шаблонов для идентификации серии.',
    'status_field' => 'Статус',

    // Translations Section
    'translations_heading' => 'Переводы',
    'create_translations_hint' => 'Заполните языки, которые вы хотите поддерживать для этой серии.',
    'edit_translations_hint' => 'Оставьте заголовок языка пустым, чтобы удалить этот перевод.',
    'series_title_label' => 'Название серии (:locale)',
    'series_title_placeholder' => 'Введите название серии',
    'slug_label' => 'Slug (:locale)',
    'slug_placeholder' => 'Оставьте пустым для автогенерации из названия',
    'translation_status_label' => 'Статус перевода (:locale)',
    'description_label' => 'Описание (:locale)',
    'description_placeholder' => 'Необязательное описание...',

    // Connected Content Items (All 5 Morph Sections)
    'connected_articles_heading' => 'Связанные статьи',
    'connected_articles_create_hint' => 'Выберите статьи, которые войдут в эту серию.',
    'connected_articles_edit_hint' => 'Выберите или обновите статьи в этой серии.',
    'untitled_article' => 'Статья без названия #:id',
    'no_articles_available' => 'Доступных статей нет.',

    'connected_cases_heading' => 'Связанные дела сообщества',
    'connected_cases_create_hint' => 'Выберите дела сообщества, которые войдут в эту серию.',
    'connected_cases_edit_hint' => 'Выберите или обновите дела сообщества в этой серии.',
    'case_fallback_title' => 'Дело #:id',
    'no_cases_available' => 'Доступных дел сообщества нет.',

    'connected_books_heading' => 'Связанные книги',
    'connected_books_create_hint' => 'Выберите книги, которые войдут в эту серию.',
    'connected_books_edit_hint' => 'Выберите или обновите книги в этой серии.',
    'book_fallback_title' => 'Книга #:id',
    'no_books_available' => 'Доступных книг нет.',

    'connected_games_heading' => 'Связанные игры',
    'connected_games_create_hint' => 'Выберите игры, которые войдут в эту серию.',
    'connected_games_edit_hint' => 'Выберите или обновите игры в этой серии.',
    'game_fallback_title' => 'Игра #:id',
    'no_games_available' => 'Доступных игр нет.',

    'connected_media_heading' => 'Связанные обзоры медиа',
    'connected_media_create_hint' => 'Выберите обзоры медиа, которые войдут в эту серию.',
    'connected_media_edit_hint' => 'Выберите или обновите обзоры медиа в этой серии.',
    'media_fallback_title' => 'Медиа #:id',
    'no_media_available' => 'Доступных обзоров медиа нет.',

    // Form Buttons
    'cancel_btn' => 'Отмена',
    'save_create_btn' => 'Сохранить и создать серию',
    'update_series_btn' => 'Обновить серию',

    // Index Table & Actions
    'col_id' => 'ID',
    'col_internal_title' => 'Внутреннее название',
    'col_title' => 'Заголовок',
    'col_items_count' => 'Количество элементов',
    'col_status_languages' => 'Статус и языки',
    'col_actions' => 'Действия',
    'untitled_series' => 'Без названия',
    'items_count_badge' => ':count шт.',
    'locale_added_title' => ':locale: Добавлено',
    'locale_not_added_title' => ':locale: Не добавлено',
    'edit_btn' => 'Редактировать',
    'delete_btn' => 'Удалить',
    'confirm_delete_series' => 'Вы уверены, что хотите удалить эту серию?',
    'empty_series_title' => 'Серии не найдены.',
    'create_first_series' => 'Создать первую серию',

    'statuses' => [
        'draft' => 'Черновик',
        'pending' => 'На проверке',
        'published' => 'Опубликовано',
        'archived' => 'В архиве',
    ],
];
