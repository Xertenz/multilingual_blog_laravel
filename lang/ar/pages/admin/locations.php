<?php

return [
    'page_title' => 'إدارة مواقع المقالات والقضايا',
    'page_heading' => 'إدارة مواقع المقالات والقضايا',
    'page_subtitle' => 'اختر مقالاً أو قضية، وانقر على الخريطة لالتقاط الإحداثيات تلقائياً، وأضف الترجمات لكل لغة.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'اختر مقالاً لتعيين موقع له',
    'location_count_one' => ':count موقع',
    'location_count_other' => ':count مواقع',
    'category_label' => 'التصنيف: :category',
    'uncategorized' => 'بدون تصنيف',

    // Right Column: Selected Article & Map
    'selected_article_heading' => 'المقال المحدد:',
    'click_map_hint' => 'انقر في أي مكان على الخريطة أدناه لالتقاط الإحداثيات مباشرة.',
    'interactive_map_label' => 'خريطة تفاعلية (انقر لتثبيت موقع)',
    'currently_recorded_locations' => 'المواقع المسجلة حالياً لهذا المقال:',
    'untitled_location' => '📍 (موقع بدون عنوان)',
    'coordinates_display' => 'خط العرض: :lat، خط الطول: :lng',
    'edit_or_locales' => 'تعديل / اللغات',
    'confirm_delete_location' => 'هل أنت متأكد من رغبتك في حذف هذا الموقع؟',

    // Edit Location Modal
    'edit_location_modal_title' => 'تعديل تفاصيل الموقع (المعرّف: :id)',
    'latitude' => 'خط العرض (Latitude)',
    'longitude' => 'خط الطول (Longitude)',
    'add_or_edit_translations' => 'إضافة / تعديل الترجمات:',
    'location_title_placeholder' => 'عنوان الموقع بهذه اللغة...',
    'location_description_placeholder' => 'وصف الموقع بهذه اللغة...',
    'cancel' => 'إلغاء',
    'save_changes' => 'حفظ التغييرات',

    // Add New Location Form
    'add_new_location_heading' => 'إضافة موقع جديد وترجماته',
    'coord_input_hint' => '(انقر على الخريطة أو اكتب يدوياً)',
    'lat_placeholder' => '33.3152...',
    'lng_placeholder' => '44.3661...',
    'title_and_desc_per_language' => 'العنوان والوصف لكل لغة:',
    'fallback_arabic' => 'العربية',
    'fallback_english' => 'English',
    'optional_badge' => 'اختياري',
    'location_title_label' => 'عنوان الموقع',
    'location_title_example' => 'مثال: مسرح الجريمة الرئيسي',
    'location_desc_label' => 'وصف الموقع (اختياري)',
    'location_desc_example' => 'تفاصيل إضافية حول هذا الموقع...',
    'save_location_and_translations' => 'حفظ الموقع والترجمات',

    // Empty State
    'no_article_selected_message' => 'يرجى اختيار مقال من القائمة الجانبية لتعيين موقعه الجغرافي وترجماته.',

    // Map & Toast
    'map_default_location_title' => 'موقع',
    'map_selected_point_popup' => 'النقطة المحددة حالياً',
    'toast_success' => 'نجاح',
    'toast_error' => 'خطأ',
    'toast_validation_error' => 'خطأ في التحقق',
];
