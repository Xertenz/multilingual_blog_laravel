<?php
// lang/nb/pages/static/privacy.php

return [
    'title' => 'Personvernerklæring',
    'subtitle' => 'Hvordan vi beskytter informasjonen din',
    'last_updated' => 'Sist oppdatert: :date',
    'confidential_stamp' => 'KONFIDENSIELT',

    'sections' => [
        'information_collect' => [
            'title' => 'Informasjon Vi Samler Inn',
            'content' => 'Som etterforskere av sannheten samler vi bare inn informasjonen som er nødvendig for å levere tjenestene våre:',
            'items' => [
                [
                    'label' => 'Personlig Informasjon:',
                    'text' => 'Navn og e-postadresse når du abonnerer eller kommenterer.',
                ],
                [
                    'label' => 'Saksdata:',
                    'text' => 'Informasjon du frivillig deler i etterforskningsnotater.',
                ],
                [
                    'label' => 'Tekniske Data:',
                    'text' => 'IP-adresse, nettlesertype og enhetsinformasjon for sikkerhet.',
                ],
            ],
        ],
        'how_we_use' => [
            'title' => 'Hvordan Vi Bruker Informasjonen Din',
            'content' => 'Informasjonen din hjelper oss med å løse mysteriet om hvilket innhold du foretrekker:',
            'items' => [
                'For å levere og vedlikeholde tjenesten vår',
                'For å varsle deg om nye saker og utviklinger',
                'For å forbedre etterforskningsteknikkene våre',
                'For å beskytte mot svindelaktivitet',
            ],
        ],
        'data_protection' => [
            'title' => 'Databeskyttelse',
            'content' => 'Vi bruker avanserte sikkerhetstiltak verdig de mest sensitive etterforskningene:',
            'items' => [
                '256-bits kryptering for all dataoverføring',
                'Regelmessige sikkerhetsrevisjoner',
                'Strenge tilgangskontroller',
                'Anonyme data for forskningsformål',
            ],
        ],
        'cookies' => [
            'title' => 'Cookies',
            'content' => 'Som ledetråder på et åsted hjelper cookies oss med å forstå reisen din:',
            'description' => 'Vi bruker essensielle cookies for nettstedets funksjonalitet og valgfrie analyse-cookies for å forbedre innholdet vårt. Du kan deaktivere cookies i nettleserinnstillingene dine, men enkelte funksjoner kan da slutte å fungere som de skal.',
        ],
        'third_party' => [
            'title' => 'Lenker til Tredjeparter',
            'content' => 'Saksdokumentene våre kan inneholde lenker til eksternt bevis. Vi er ikke ansvarlige for personvernpraksisen til disse eksterne nettstedene.',
        ],
        'your_rights' => [
            'title' => 'Dine Rettigheter',
            'content' => 'Du har rett til å:',
            'items' => [
                'Få innsyn i dine personlige data',
                'Korrigere unøyaktig informasjon',
                'Be om sletting av dataene dine',
                'Melde deg av kommunikasjon',
            ],
        ],
        'contact' => [
            'title' => 'Kontakt Oss',
            'content' => 'For personvernrelaterte henvendelser, kontakt vår personvernombud:',
            'email_label' => 'E-post:',
            'email_value' => 'privacy@crimechronicles.com',
            'response_time_label' => 'Svartid:',
            'response_time_value' => 'Innen 48 timer',
        ],
    ],
];