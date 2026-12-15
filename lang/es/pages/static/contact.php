<?php
// lang/es/pages/static/contact.php

return [
    'title' => 'Contáctanos',
    'badge' => 'Comunicación y Soporte',
    'subtitle' => 'Damos la bienvenida a tus preguntas, comentarios editoriales y sugerencias para ayudar a mejorar la plataforma.',

    'cards' => [
        'email' => [
            'title' => 'Dirección de Correo Electrónico',
            'value' => 'contact@example.com',
            'response' => 'Revisamos los mensajes entrantes y generalmente respondemos dentro de 24 a 48 horas hábiles.',
        ],
        'editorial' => [
            'title' => 'Comentarios Editoriales y Correcciones',
            'description' => 'Si notas un detalle inexacto o una referencia rota en cualquier artículo o resumen, avísanos y nuestro equipo lo revisará y actualizará.',
        ],
    ],

    'form' => [
        'title' => 'Enviar un Mensaje',
        'name' => 'Nombre',
        'name_placeholder' => 'Ingresa tu nombre',
        'email' => 'Dirección de Correo Electrónico',
        'email_placeholder' => 'nombre@ejemplo.com',
        'subject' => 'Asunto',
        'subjects' => [
            'select' => 'Selecciona un asunto...',
            'general' => 'Consulta General',
            'correction' => 'Corrección o Enlace Roto',
            'suggestion' => 'Sugerencia de Tema o Contenido',
            'collaboration' => 'Colaboración Editorial o de Medios',
            'other' => 'Otro',
        ],
        'message' => 'Mensaje',
        'message_placeholder' => 'Escribe los detalles de tu mensaje claramente...',
        'anonymous' => 'No vincular este mensaje a mi cuenta iniciada',
        'submit' => 'Enviar Mensaje',
    ],

    'success_message' => 'Tu mensaje ha sido recibido. Gracias por contactarnos—lo revisaremos y te responderemos pronto.',
    'error_message' => 'Por favor, verifica los campos obligatorios y corrige los errores a continuación.',
    'disclaimer' => 'Nota: Este formulario está destinado a consultas generales y comentarios editoriales, no para reportes de emergencia.',
    'privacy_note' => 'Tus datos de contacto se utilizan únicamente para responder a tu consulta de acuerdo con nuestra Política de Privacidad.',
];