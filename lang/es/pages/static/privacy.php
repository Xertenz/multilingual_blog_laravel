<?php
// lang/es/pages/static/privacy.php

return [
    'title' => 'Política de Privacidad',
    'subtitle' => 'Cómo protegemos tu información',
    'last_updated' => 'Última actualización: :date',
    'confidential_stamp' => 'CONFIDENCIAL',

    'sections' => [
        'information_collect' => [
            'title' => 'Información que Recopilamos',
            'content' => 'Como investigadores de la verdad, recopilamos solo la información necesaria para proporcionar nuestros servicios:',
            'items' => [
                [
                    'label' => 'Información Personal:',
                    'text' => 'Nombre y dirección de correo electrónico cuando te suscribes o comentas.',
                ],
                [
                    'label' => 'Datos del Caso:',
                    'text' => 'Información que compartes voluntariamente en las notas de investigación.',
                ],
                [
                    'label' => 'Datos Técnicos:',
                    'text' => 'Dirección IP, tipo de navegador e información del dispositivo por seguridad.',
                ],
            ],
        ],
        'how_we_use' => [
            'title' => 'Cómo Usamos Tu Información',
            'content' => 'Tu información nos ayuda a resolver el misterio de qué contenido prefieres:',
            'items' => [
                'Para proporcionar y mantener nuestro servicio',
                'Para notificarte sobre nuevos casos y desarrollos',
                'Para mejorar nuestras técnicas de investigación',
                'Para protegernos contra actividades fraudulentas',
            ],
        ],
        'data_protection' => [
            'title' => 'Protección de Datos',
            'content' => 'Empleamos medidas de seguridad de última generación dignas de las investigaciones más sensibles:',
            'items' => [
                'Cifrado de 256 bits para toda transmisión de datos',
                'Auditorías de seguridad regulares',
                'Controles de acceso estrictos',
                'Datos anónimos para fines de investigación',
            ],
        ],
        'cookies' => [
            'title' => 'Cookies',
            'content' => 'Como pistas en la escena de un crimen, las cookies nos ayudan a entender tu recorrido:',
            'description' => 'Usamos cookies esenciales para la funcionalidad del sitio y cookies de análisis opcionales para mejorar nuestro contenido. Puedes desactivar las cookies en la configuración de tu navegador, pero algunas funciones pueden no funcionar correctamente.',
        ],
        'third_party' => [
            'title' => 'Enlaces de Terceros',
            'content' => 'Nuestros archivos de casos pueden contener enlaces a evidencia externa. No somos responsables de las prácticas de privacidad de estos sitios externos.',
        ],
        'your_rights' => [
            'title' => 'Tus Derechos',
            'content' => 'Tienes derecho a:',
            'items' => [
                'Acceder a tus datos personales',
                'Corregir información inexacta',
                'Solicitar la eliminación de tus datos',
                'Darte de baja de las comunicaciones',
            ],
        ],
        'contact' => [
            'title' => 'Contáctanos',
            'content' => 'Para consultas relacionadas con la privacidad, contacta a nuestro Oficial de Protección de Datos:',
            'email_label' => 'Correo Electrónico:',
            'email_value' => 'privacy@crimechronicles.com',
            'response_time_label' => 'Tiempo de Respuesta:',
            'response_time_value' => 'Dentro de 48 horas',
        ],
    ],
];