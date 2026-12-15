<?php

return [
    'page_title' => 'Управление локациями статей и дел',
    'page_heading' => 'Управление локациями статей и дел',
    'page_subtitle' => 'Выберите статью, нажмите на карту для автоматического определения координат и добавьте переводы для каждого языка.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'Выберите статью для привязки локации',
    'location_count_one' => ':count локация',
    'location_count_other' => ':count локаций',
    'category_label' => 'Категория: :category',
    'uncategorized' => 'Без категории',

    // Right Column: Selected Article & Map
    'selected_article_heading' => 'Выбранная статья:',
    'click_map_hint' => 'Нажмите в любом месте карты ниже, чтобы сразу получить координаты.',
    'interactive_map_label' => 'Интерактивная карта (нажмите, чтобы поставить метку)',
    'currently_recorded_locations' => 'Записанные локации для этой статьи:',
    'untitled_location' => '📍 (Локация без названия)',
    'coordinates_display' => 'Широта: :lat, Долгота: :lng',
    'edit_or_locales' => 'Редактировать / Языки',
    'confirm_delete_location' => 'Вы уверены, что хотите удалить эту локацию?',

    // Edit Location Modal
    'edit_location_modal_title' => 'Редактировать данные локации (ID: :id)',
    'latitude' => 'Широта (Latitude)',
    'longitude' => 'Долгота (Longitude)',
    'add_or_edit_translations' => 'Добавить / редактировать переводы:',
    'location_title_placeholder' => 'Название локации на этом языке...',
    'location_description_placeholder' => 'Описание локации на этом языке...',
    'cancel' => 'Отмена',
    'save_changes' => 'Сохранить изменения',

    // Add New Location Form
    'add_new_location_heading' => 'Добавить новую локацию и переводы',
    'coord_input_hint' => '(Нажмите на карту или введите вручную)',
    'lat_placeholder' => '33.3152...',
    'lng_placeholder' => '44.3661...',
    'title_and_desc_per_language' => 'Название и описание по языкам:',
    'fallback_arabic' => 'العربية',
    'fallback_english' => 'English',
    'optional_badge' => 'Необязательно',
    'location_title_label' => 'Название локации',
    'location_title_example' => 'например: Основное место происшествия',
    'location_desc_label' => 'Описание локации (необязательно)',
    'location_desc_example' => 'Дополнительные сведения об этой локации...',
    'save_location_and_translations' => 'Сохранить локацию и переводы',

    // Empty State
    'no_article_selected_message' => 'Выберите статью на боковой панели, чтобы привязать к ней географическую локацию и переводы.',

    // Map & Toast
    'map_default_location_title' => 'Локация',
    'map_selected_point_popup' => 'Выбранная точка',
    'toast_success' => 'Успешно',
    'toast_error' => 'Ошибка',
    'toast_validation_error' => 'Ошибка проверки данных',
];
