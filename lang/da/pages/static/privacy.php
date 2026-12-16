<?php
// lang/da/pages/static/privacy.php

return [
    'title' => 'Privatlivspolitik',
    'subtitle' => 'Hvordan vi beskytter dine oplysninger',
    'last_updated' => 'Sidst opdateret: :date',
    'confidential_stamp' => 'FORTROLIGT',

    'sections' => [
        'information_collect' => [
            'title' => 'Oplysninger Vi Indsamler',
            'content' => 'Som efterforskere af sandheden indsamler vi kun de oplysninger, der er nødvendige for at levere vores tjenester:',
            'items' => [
                [
                    'label' => 'Personlige Oplysninger:',
                    'text' => 'Navn og e-mailadresse, når du abonnerer eller kommenterer.',
                ],
                [
                    'label' => 'Sagsdata:',
                    'text' => 'Oplysninger, du frivilligt deler i efterforskningsnotater.',
                ],
                [
                    'label' => 'Tekniske Data:',
                    'text' => 'IP-adresse, browsertype og enhedsoplysninger af sikkerhedshensyn.',
                ],
            ],
        ],
        'how_we_use' => [
            'title' => 'Hvordan Vi Bruger Dine Oplysninger',
            'content' => 'Dine oplysninger hjælper os med at løse mysteriet om, hvilket indhold du foretrækker:',
            'items' => [
                'For at levere og vedligeholde vores tjeneste',
                'For at underrette dig om nye sager og udviklinger',
                'For at forbedre vores efterforskningsteknikker',
                'For at beskytte mod svindelaktivitet',
            ],
        ],
        'data_protection' => [
            'title' => 'Databeskyttelse',
            'content' => 'Vi bruger avancerede sikkerhedsforanstaltninger, der er værdige til de mest følsomme efterforskninger:',
            'items' => [
                '256-bit kryptering for al dataoverførsel',
                'Regelmæssige sikkerhedsrevisioner',
                'Strenge adgangskontroller',
                'Anonyme data til forskningsformål',
            ],
        ],
        'cookies' => [
            'title' => 'Cookies',
            'content' => 'Som spor på et gerningssted hjælper cookies os med at forstå din rejse:',
            'description' => 'Vi bruger essentielle cookies til webstedets funktionalitet og valgfrie analyse-cookies for at forbedre vores indhold. Du kan deaktivere cookies i dine browserindstillinger, men nogle funktioner fungerer muligvis ikke korrekt.',
        ],
        'third_party' => [
            'title' => 'Links til Tredjeparter',
            'content' => 'Vores sagsdokumenter kan indeholde links til eksterne beviser. Vi er ikke ansvarlige for privatlivspraksissen på disse eksterne websteder.',
        ],
        'your_rights' => [
            'title' => 'Dine Rettigheder',
            'content' => 'Du har ret til at:',
            'items' => [
                'Få adgang til dine personlige data',
                'Korrigere unøjagtige oplysninger',
                'Anmode om sletning af dine data',
                'Afmelde dig kommunikation',
            ],
        ],
        'contact' => [
            'title' => 'Kontakt Os',
            'content' => 'For privatlivsrelaterede henvendelser, kontakt vores databeskyttelsesrådgiver:',
            'email_label' => 'E-mail:',
            'email_value' => 'privacy@crimechronicles.com',
            'response_time_label' => 'Svartid:',
            'response_time_value' => 'Inden for 48 timer',
        ],
    ],
];