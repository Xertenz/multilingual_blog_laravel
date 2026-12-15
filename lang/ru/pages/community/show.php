<?php

return [
    // شريط التنقل العلوي والأزرار
    'back_to_board' => 'Назад к доске расследований',
    'edit_case' => 'Редактировать дело',
    'delete_case' => 'Удалить дело',
    'confirm_delete' => 'Вы уверены, что хотите удалить это дело?',

    // بيانات القضية والتصويت
    'general' => 'Общее',
    'status_open' => 'Активное расследование',
    'status_solved' => 'Раскрытое дело',
    'status_closed' => 'Закрыто',
    'upvote' => 'За',
    'downvote' => 'Против',
    'by_author' => 'Автор: :name',
    'views_count' => '{0} :count просмотров|{1} :count просмотр|[2,4] :count просмотра|[5,*] :count просмотров',
    'report' => 'Пожаловаться',

    // المواقع الجغرافية والخريطة
    'case_locations' => 'Локации дела',
    'default_location' => 'Локация',
    'default_case_location' => 'Локация дела',
    'popup_badge' => 'Локация дела',

    // نافذة التعديل
    'edit_modal_title' => 'Редактировать дело',
    'field_category' => 'Категория дела',
    'choose_category' => 'Выберите категорию...',
    'field_status' => 'Статус дела',
    'field_title' => 'Заголовок дела',
    'field_body' => 'Подробности дела и улики',
    'locations_section' => 'Локации дела (необязательно)',
    'add_location' => 'Добавить локацию',
    'location_item' => 'Локация #:num',
    'remove_location' => 'Удалить',
    'field_location_title' => 'Название локации',
    'field_latitude' => 'Широта (Latitude)',
    'field_longitude' => 'Долгота (Longitude)',
    'field_location_notes' => 'Заметки о локации',
    'edit_pending_notice' => 'Ваши изменения будут отправлены на проверку. Дело вернётся в статус «на проверке».',
    'cancel' => 'Отмена',
    'update_case' => 'Обновить дело',

    // التنبيهات والصلاحيات
    'case_updated_success' => 'Ваше дело успешно обновлено!',
    'case_deleted_success' => 'Дело успешно удалено!',
    'cannot_edit_rejected' => 'Нельзя отредактировать отклонённое дело.',
    'unauthorized_edit' => 'У вас нет прав на редактирование этого дела.',
    'unauthorized_delete' => 'У вас нет прав на удаление этого дела.',
    'unauthorized_action' => 'Несанкционированное действие.',
];
