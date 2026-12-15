<?php
// lang/fr/pages/static/privacy.php

return [
    'title' => 'Politique de Confidentialité',
    'subtitle' => 'Comment nous protégeons vos informations',
    'last_updated' => 'Dernière mise à jour : :date',
    'confidential_stamp' => 'CONFIDENTIEL',

    'sections' => [
        'information_collect' => [
            'title' => 'Informations Que Nous Collectons',
            'content' => 'En tant qu\'enquêteurs de la vérité, nous collectons uniquement les informations nécessaires pour fournir nos services :',
            'items' => [
                [
                    'label' => 'Informations Personnelles :',
                    'text' => 'Nom et adresse e-mail lorsque vous vous abonnez ou commentez.',
                ],
                [
                    'label' => 'Données d\'Affaire :',
                    'text' => 'Informations que vous partagez volontairement dans les notes d\'enquête.',
                ],
                [
                    'label' => 'Données Techniques :',
                    'text' => 'Adresse IP, type de navigateur et informations sur l\'appareil pour la sécurité.',
                ],
            ],
        ],
        'how_we_use' => [
            'title' => 'Comment Nous Utilisons Vos Informations',
            'content' => 'Vos informations nous aident à résoudre le mystère du contenu que vous préférez :',
            'items' => [
                'Pour fournir et maintenir notre service',
                'Pour vous notifier de nouvelles affaires et développements',
                'Pour améliorer nos techniques d\'enquête',
                'Pour nous protéger contre les activités frauduleuses',
            ],
        ],
        'data_protection' => [
            'title' => 'Protection des Données',
            'content' => 'Nous employons des mesures de sécurité de pointe dignes des enquêtes les plus sensibles :',
            'items' => [
                'Chiffrement de 256 bits pour toute transmission de données',
                'Audits de sécurité réguliers',
                'Contrôles d\'accès stricts',
                'Données anonymes à des fins de recherche',
            ],
        ],
        'cookies' => [
            'title' => 'Cookies',
            'content' => 'Comme des indices sur une scène de crime, les cookies nous aident à comprendre votre parcours :',
            'description' => 'Nous utilisons des cookies essentiels pour la fonctionnalité du site et des cookies d\'analyse optionnels pour améliorer notre contenu. Vous pouvez désactiver les cookies dans les paramètres de votre navigateur, mais certaines fonctionnalités peuvent ne pas fonctionner correctement.',
        ],
        'third_party' => [
            'title' => 'Liens Tiers',
            'content' => 'Nos dossiers d\'affaires peuvent contenir des liens vers des preuves externes. Nous ne sommes pas responsables des pratiques de confidentialité de ces sites externes.',
        ],
        'your_rights' => [
            'title' => 'Vos Droits',
            'content' => 'Vous avez le droit de :',
            'items' => [
                'Accéder à vos données personnelles',
                'Corriger les informations inexactes',
                'Demander la suppression de vos données',
                'Vous désinscrire des communications',
            ],
        ],
        'contact' => [
            'title' => 'Contactez-Nous',
            'content' => 'Pour les demandes liées à la confidentialité, contactez notre Délégué à la Protection des Données :',
            'email_label' => 'E-mail :',
            'email_value' => 'privacy@crimechronicles.com',
            'response_time_label' => 'Temps de Réponse :',
            'response_time_value' => 'Dans les 48 heures',
        ],
    ],
];