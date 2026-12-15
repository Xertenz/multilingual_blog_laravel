<?php

return [
    'page_title_index' => 'Управление книгами и обзорами',
    'page_subtitle_index' => 'Просматривайте, добавляйте и управляйте обзорами книг, переводами и партнёрскими ссылками.',
    'add_new_book_short' => '+ Добавить книгу',

    'page_title_create' => 'Добавить обзор книги',
    'page_subtitle_create' => 'Создайте многоязычный обзор книги с поддержкой партнёрских ссылок и обложек для каждого языка.',
    'save_book' => 'Сохранить книгу',

    'page_title_edit' => 'Редактировать обзор книги',
    'page_subtitle_edit' => 'Обновите переводы книги, цены, партнёрские ссылки и обложки для разных языков.',
    'update_book' => 'Обновить книгу',

    'back_to_books' => 'Назад к книгам',
    'cancel' => 'Отмена',

    // Table Columns
    'cover' => 'Обложка',
    'category_and_tags' => 'Категория и теги',
    'internal_title' => 'Внутреннее название',
    'author' => 'Автор',
    'status' => 'Статус',
    'pages' => 'Страницы',
    'year' => 'Год',
    'actions' => 'Действия',

    // Table Values & States
    'no_image' => 'Нет изображения',
    'no_category' => '[Без категории]',
    'not_available' => 'Н/Д',
    'translation_status_tooltip' => ':lang: :status',
    'translation_not_added_tooltip' => ':lang: Ещё не добавлено',
    'edit' => 'Редактировать',
    'delete' => 'Удалить',
    'confirm_delete_book' => 'Вы уверены, что хотите удалить эту книгу?',
    'no_books_found' => 'Книг пока нет. Нажмите «+ Добавить книгу», чтобы начать.',

    // Global Form Fields
    'book_category' => 'Категория книги',
    'select_category_placeholder' => '-- Выберите категорию --',
    'book_tags' => 'Теги книги',
    'no_tags_available' => 'Доступных тегов нет.',
    'general_information' => 'Общая информация',
    'internal_title_placeholder' => 'например: atomic-habits-summary',
    'internal_title_hint' => 'Уникальный внутренний идентификатор (не отображается посетителям).',
    'published_year' => 'Год публикации',
    'published_year_placeholder' => 'например: 2023',
    'pages_count' => 'Количество страниц',
    'pages_count_placeholder' => 'например: 320',
    'book_status' => 'Статус книги',
    'main_cover_fallback' => 'Основная обложка (резервная)',
    'main_cover_fallback_hint' => 'Используется, если не указана обложка для конкретного языка.',
    'main_cover_alt' => 'Основная обложка',

    // Statuses
    'status_draft' => 'Черновик',
    'status_pending' => 'На проверке',
    'status_published' => 'Опубликовано',

    // Per-Language Translation Sections
    'language_translation' => 'Перевод (:lang)',
    'book_title_lang' => 'Название книги (:lang)',
    'book_title_placeholder' => 'Введите название книги',
    'author_name_lang' => 'Имя автора (:lang)',
    'author_name_placeholder' => 'Введите имя автора',
    'cover_image_lang' => 'Обложка (:lang)',
    'translation_cover_alt' => 'Обложка',
    'affiliate_url_lang' => 'Партнёрская ссылка (:lang)',
    'affiliate_url_placeholder' => 'https://amazon.com/...',
    'price' => 'Цена',
    'price_placeholder' => '19.99',
    'currency' => 'Валюта',
    'currency_placeholder' => 'USD',
    'slug_lang' => 'Slug (:lang)',
    'slug_placeholder' => 'Оставьте пустым для автогенерации из названия',
    'status_lang' => 'Статус (:lang)',
    'summary_lang' => 'Краткое содержание / обзор книги (:lang)',
    'summary_placeholder' => 'Напишите подробный обзор или пересказ книги здесь...',

    // Toast Notifications
    'toast_success' => 'Успешно',
    'toast_error' => 'Ошибка',
    'toast_warning' => 'Предупреждение',
    'toast_info' => 'Информация',
];
