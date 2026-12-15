<?php
// lang/es/pages/admin/contact_messages.php

return [
    'title' => 'Mensajes de Contacto',
    'heading' => 'Mensajes de Contacto',
    'subtitle' => 'Revisa y administra las consultas enviadas a través de la página Contáctanos',

    // Filters
    'filter_all' => 'Todos',
    'filter_unread' => 'No Leídos',
    'filter_read' => 'Leídos',
    'filter_replied' => 'Respondidos',

    // Table Headers
    'col_id' => 'ID',
    'col_sender' => 'Remitente',
    'col_subject' => 'Asunto',
    'col_message' => 'Vista Previa del Mensaje',
    'col_status' => 'Estado',
    'col_date' => 'Recibido el',
    'col_actions' => 'Acciones',

    // Statuses
    'status_unread' => 'No Leído',
    'status_read' => 'Leído',
    'status_replied' => 'Respondido',

    // Subjects
    'subjects' => [
        'general' => 'Consulta General',
        'correction' => 'Corrección o Enlace Roto',
        'suggestion' => 'Sugerencia de Tema o Contenido',
        'collaboration' => 'Colaboración Editorial o de Medios',
        'other' => 'Otro',
    ],

    // Sender Badges
    'registered_user' => 'Usuario Registrado',
    'guest_or_anonymous' => 'Invitado / Sin Vincular',

    // Actions & Show Page
    'view_btn' => 'Ver',
    'delete_btn' => 'Eliminar',
    'back_btn' => 'Volver a Mensajes',
    'message_details' => 'Detalles del Mensaje',
    'sender_info' => 'Información del Remitente',
    'sender_name' => 'Nombre',
    'sender_email' => 'Correo Electrónico',
    'linked_account' => 'Cuenta Vinculada',
    'no_linked_account' => 'Sin cuenta vinculada',
    'ip_address' => 'Dirección IP',
    'sent_at' => 'Enviado el',
    'full_message' => 'Mensaje Completo',
    'reply_via_email' => 'Responder por Correo',
    'change_status' => 'Cambiar Estado',
    'update_status_btn' => 'Actualizar',

    // Empty & Confirmations
    'empty_title' => 'No se encontraron mensajes de contacto.',
    'confirm_delete_title' => '¿Eliminar este mensaje?',
    'confirm_delete_text' => 'Este mensaje se eliminará permanentemente y no se puede deshacer.',
    'confirm_delete_btn' => 'Sí, eliminar',
    'cancel_btn' => 'Cancelar',

    // Flash Messages
    'status_updated' => 'Estado del mensaje actualizado correctamente.',
    'deleted_success' => 'Mensaje eliminado correctamente.',
];