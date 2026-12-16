<?php
// lang/sv/pages/static/privacy.php

return [
    'title' => 'Integritetspolicy',
    'subtitle' => 'Hur vi skyddar din information',
    'last_updated' => 'Senast uppdaterad: :date',
    'confidential_stamp' => 'KONFIDENTIELLT',

    'sections' => [
        'information_collect' => [
            'title' => 'Information Vi Samlar In',
            'content' => 'Som utredare av sanningen samlar vi bara in den information som är nödvändig för att tillhandahålla våra tjänster:',
            'items' => [
                [
                    'label' => 'Personlig Information:',
                    'text' => 'Namn och e-postadress när du prenumererar eller kommenterar.',
                ],
                [
                    'label' => 'Ärendedata:',
                    'text' => 'Information du frivilligt delar i utredningsanteckningar.',
                ],
                [
                    'label' => 'Teknisk Data:',
                    'text' => 'IP-adress, webbläsartyp och enhetsinformation av säkerhetsskäl.',
                ],
            ],
        ],
        'how_we_use' => [
            'title' => 'Hur Vi Använder Din Information',
            'content' => 'Din information hjälper oss att lösa mysteriet om vilket innehåll du föredrar:',
            'items' => [
                'För att tillhandahålla och underhålla vår tjänst',
                'För att meddela dig om nya fall och utvecklingar',
                'För att förbättra våra utredningstekniker',
                'För att skydda mot bedrägerier',
            ],
        ],
        'data_protection' => [
            'title' => 'Dataskydd',
            'content' => 'Vi använder avancerade säkerhetsåtgärder värda de mest känsliga utredningarna:',
            'items' => [
                '256-bitars kryptering för all dataöverföring',
                'Regelbundna säkerhetsrevisioner',
                'Strikta åtkomstkontroller',
                'Anonym data för forskningsändamål',
            ],
        ],
        'cookies' => [
            'title' => 'Cookies',
            'content' => 'Som ledtrådar på en brottsplats hjälper cookies oss att förstå din resa:',
            'description' => 'Vi använder nödvändiga cookies för webbplatsens funktionalitet och valfria analyscookies för att förbättra vårt innehåll. Du kan inaktivera cookies i dina webbläsarinställningar, men vissa funktioner kanske inte fungerar korrekt.',
        ],
        'third_party' => [
            'title' => 'Länkar till Tredjeparter',
            'content' => 'Våra ärendedokument kan innehålla länkar till externa bevis. Vi är inte ansvariga för integritetspraxis på dessa externa webbplatser.',
        ],
        'your_rights' => [
            'title' => 'Dina Rättigheter',
            'content' => 'Du har rätt att:',
            'items' => [
                'Få tillgång till dina personuppgifter',
                'Korrigera felaktig information',
                'Begära radering av dina uppgifter',
                'Avregistrera dig från kommunikation',
            ],
        ],
        'contact' => [
            'title' => 'Kontakta Oss',
            'content' => 'För integritetsrelaterade frågor, kontakta vårt dataskyddsombud:',
            'email_label' => 'E-post:',
            'email_value' => 'privacy@crimechronicles.com',
            'response_time_label' => 'Svarstid:',
            'response_time_value' => 'Inom 48 timmar',
        ],
    ],
];