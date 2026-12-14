<?php

return [
    'page_title_index' => 'إدارة الكتب والملخصات',
    'page_subtitle_index' => 'استعراض وإضافة وإدارة ملخصات الكتب والترجمات وروابط الأفلييت.',
    'add_new_book_short' => '+ إضافة كتاب جديد',

    'page_title_create' => 'إضافة ملخص كتاب جديد',
    'page_subtitle_create' => 'إنشاء ملخص كتاب متعدد اللغات مع دعم روابط الأفلييت وأغلفة مخصصة لكل لغة.',
    'save_book' => 'حفظ الكتاب',

    'page_title_edit' => 'تعديل ملخص الكتاب',
    'page_subtitle_edit' => 'تحديث ترجمات الكتاب والأسعار وروابط الأفلييت والأغلفة الخاصة بكل لغة.',
    'update_book' => 'تحديث الكتاب',

    'back_to_books' => 'العودة إلى الكتب',
    'cancel' => 'إلغاء',

    // Table Columns
    'cover' => 'الغلاف',
    'category_and_tags' => 'التصنيف والوسوم',
    'internal_title' => 'العنوان الداخلي',
    'author' => 'المؤلف',
    'status' => 'الحالة',
    'pages' => 'الصفحات',
    'year' => 'السنة',
    'actions' => 'الإجراءات',

    // Table Values & States
    'no_image' => 'لا توجد صورة',
    'no_category' => '[بدون تصنيف]',
    'not_available' => 'غير متوفر',
    'translation_status_tooltip' => ':lang: :status',
    'translation_not_added_tooltip' => ':lang: لم تُضف بعد',
    'edit' => 'تعديل',
    'delete' => 'حذف',
    'confirm_delete_book' => 'هل أنت متأكد من رغبتك في حذف هذا الكتاب؟',
    'no_books_found' => 'لا توجد كتب بعد. اضغط على "+ إضافة كتاب جديد" للبدء.',

    // Global Form Fields
    'book_category' => 'تصنيف الكتاب',
    'select_category_placeholder' => '-- اختر التصنيف --',
    'book_tags' => 'وسوم الكتاب',
    'no_tags_available' => 'لا توجد وسوم متاحة.',
    'general_information' => 'المعلومات العامة',
    'internal_title_placeholder' => 'مثال: atomic-habits-summary',
    'internal_title_hint' => 'معرّف مرجعي داخلي فريد (لا يظهر للزوار).',
    'published_year' => 'سنة النشر',
    'published_year_placeholder' => 'مثال: 2023',
    'pages_count' => 'عدد الصفحات',
    'pages_count_placeholder' => 'مثال: 320',
    'book_status' => 'حالة الكتاب',
    'main_cover_fallback' => 'صورة الغلاف الرئيسية (احتياطية)',
    'main_cover_fallback_hint' => 'تُستخدم إذا لم يتم توفير غلاف خاص باللغة.',
    'main_cover_alt' => 'الغلاف الرئيسي',

    // Statuses
    'status_draft' => 'مسودة',
    'status_pending' => 'قيد المراجعة',
    'status_published' => 'منشور',

    // Per-Language Translation Sections
    'language_translation' => 'ترجمة :lang',
    'book_title_lang' => 'عنوان الكتاب (:lang)',
    'book_title_placeholder' => 'أدخل عنوان الكتاب',
    'author_name_lang' => 'اسم المؤلف (:lang)',
    'author_name_placeholder' => 'أدخل اسم المؤلف',
    'cover_image_lang' => 'صورة الغلاف (:lang)',
    'translation_cover_alt' => 'غلاف الترجمة',
    'affiliate_url_lang' => 'رابط الأفلييت (:lang)',
    'affiliate_url_placeholder' => 'https://amazon.com/...',
    'price' => 'السعر',
    'price_placeholder' => '19.99',
    'currency' => 'العملة',
    'currency_placeholder' => 'USD',
    'slug_lang' => 'الرابط المختصر Slug (:lang)',
    'slug_placeholder' => 'اتركه فارغاً ليتم توليده تلقائياً من العنوان',
    'status_lang' => 'الحالة (:lang)',
    'summary_lang' => 'ملخص / مراجعة الكتاب (:lang)',
    'summary_placeholder' => 'اكتب ملخصاً شاملاً للكتاب هنا...',

    // Toast Notifications
    'toast_success' => 'نجاح',
    'toast_error' => 'خطأ',
    'toast_warning' => 'تنبيه',
    'toast_info' => 'معلومة',
];
