<?php

return [
    'title' => 'رسائل التواصل',
    'heading' => 'رسائل التواصل',
    'subtitle' => 'استعراض وإدارة الرسائل والاستفسارات الواردة من صفحة اتصل بنا',

    // Filters
    'filter_all' => 'الكل',
    'filter_unread' => 'غير مقروءة',
    'filter_read' => 'مقروءة',
    'filter_replied' => 'تم الرد',

    // Table Headers
    'col_id' => 'المعرّف',
    'col_sender' => 'المرسل',
    'col_subject' => 'الموضوع',
    'col_message' => 'مقتطف الرسالة',
    'col_status' => 'الحالة',
    'col_date' => 'تاريخ الإرسال',
    'col_actions' => 'الإجراءات',

    // Statuses
    'status_unread' => 'غير مقروءة',
    'status_read' => 'مقروءة',
    'status_replied' => 'تم الرد',

    // Subjects
    'subjects' => [
        'general' => 'استفسار عام',
        'correction' => 'تصحيح معلومة أو رابط',
        'suggestion' => 'اقتراح موضوع أو محتوى',
        'collaboration' => 'تعاون تحريري أو إعلاني',
        'other' => 'أخرى',
    ],

    // Sender Badges
    'registered_user' => 'عضو مسجّل',
    'guest_or_anonymous' => 'زائر / غير مرتبط بحساب',

    // Actions & Show Page
    'view_btn' => 'عرض',
    'delete_btn' => 'حذف',
    'back_btn' => 'العودة إلى الرسائل',
    'message_details' => 'تفاصيل الرسالة',
    'sender_info' => 'بيانات المرسل',
    'sender_name' => 'الاسم',
    'sender_email' => 'البريد الإلكتروني',
    'linked_account' => 'الحساب المرتبط',
    'no_linked_account' => 'لا يوجد حساب مرتبط',
    'ip_address' => 'عنوان IP',
    'sent_at' => 'وقت الإرسال',
    'full_message' => 'نص الرسالة الكامل',
    'reply_via_email' => 'الرد عبر البريد الإلكتروني',
    'change_status' => 'تغيير الحالة',
    'update_status_btn' => 'تحديث',

    // Empty & Confirmations
    'empty_title' => 'لا توجد رسائل تواصل حالياً.',
    'confirm_delete_title' => 'حذف الرسالة؟',
    'confirm_delete_text' => 'سيتم حذف هذه الرسالة نهائياً ولا يمكن التراجع عن هذا الإجراء.',
    'confirm_delete_btn' => 'نعم، احذف',
    'cancel_btn' => 'إلغاء',

    // Flash Messages
    'status_updated' => 'تم تحديث حالة الرسالة بنجاح.',
    'deleted_success' => 'تم حذف الرسالة بنجاح.',
];
