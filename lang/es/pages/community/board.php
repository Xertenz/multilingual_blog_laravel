<?php
// lang/es/pages/community/board.php

return [
    // الهيدر والقيود
    'heading' => 'Tablero del Detective',
    'subtitle' => 'Un espacio comunitario documentado para revisar y discutir casos misteriosos y crímenes.',
    'account_restricted' => 'Cuenta restringida: :reason',
    'add_new_case' => 'Agregar Nuevo Caso',
    'login_to_participate' => 'Inicia sesión para participar',

    // الفلترة والبطاقات
    'all' => 'Todos',
    'language' => 'Idioma',
    'all_languages' => 'Todos los Idiomas',
    'general' => 'General',
    'anonymous_detective' => 'Detective Anónimo',
    'upvote' => 'Votar a Favor',
    'downvote' => 'Votar en Contra',
    'edit' => 'Editar',
    'delete' => 'Eliminar',
    'confirm_delete' => '¿Estás seguro de que quieres eliminar este caso?',
    'report' => 'Reportar',
    'empty_state' => 'Aún no se han publicado casos en esta categoría. ¡Sé el primero en enviar uno!',

    // نافذة إضافة قضية جديدة
    'create_modal_title' => 'Enviar un Nuevo Caso al Tablero del Detective',
    'cannot_add_cases' => 'Lo sentimos, no puedes agregar nuevos casos.',
    'active_penalty_reason' => 'Tu cuenta tiene una sanción activa. Razón: :reason',
    'account_banned_flash' => 'Tu cuenta está suspendida temporalmente porque: :reason',
    'field_category' => 'Categoría del Caso',
    'choose_category' => 'Elige una categoría...',
    'field_status' => 'Estado del Caso',
    'field_title' => 'Título del Caso',
    'field_body' => 'Detalles y Evidencia del Caso',
    'placeholder_body' => 'Escribe los detalles y circunstancias del caso aquí...',

    // المواقع الجغرافية
    'locations_section' => 'Ubicaciones del Caso (Opcional)',
    'add_location' => 'Agregar Ubicación',
    'location_item' => 'Ubicación #:num',
    'remove_location' => 'Eliminar',
    'field_location_title' => 'Título de la Ubicación',
    'placeholder_location_title' => 'ej. Distrito del Puerto Viejo',
    'field_latitude' => 'Latitud',
    'field_longitude' => 'Longitud',
    'field_location_notes' => 'Notas de la Ubicación',
    'placeholder_location_notes' => 'Detalles adicionales sobre este lugar...',
    'default_location_title' => 'Ubicación del Caso',

    // أزرار وإشعارات الإنشاء
    'cancel' => 'Cancelar',
    'submit_for_review' => 'Enviar para Revisión',
    'case_published_success' => '¡Tu caso se ha publicado correctamente!',
    'case_submitted_pending' => '¡Tu caso se ha enviado correctamente! Aparecerá en el tablero del detective una vez que la administración lo revise.',

    // تعديل وحذف وصلاحيات
    'edit_modal_title' => 'Editar Caso',
    'edit_pending_notice' => 'Tu edición se enviará para revisión. El caso volverá al estado "pendiente".',
    'update_case' => 'Actualizar Caso',
    'case_updated_success' => '¡Tu caso se ha actualizado correctamente!',
    'case_deleted_success' => '¡El caso se ha eliminado correctamente!',
    'unauthorized_edit' => 'No tienes permiso para editar este caso.',
    'cannot_edit_rejected' => 'Los casos rechazados no se pueden editar.',
    'unauthorized_delete' => 'No tienes permiso para eliminar este caso.',
    'unauthorized_action' => 'Acción no autorizada.',
];