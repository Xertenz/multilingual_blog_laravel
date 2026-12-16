<?php
// lang/it/pages/static/privacy.php

return [
    'title' => 'Informativa sulla Privacy',
    'subtitle' => 'Come proteggiamo le tue informazioni',
    'last_updated' => 'Ultimo aggiornamento: :date',
    'confidential_stamp' => 'RISERVATO',

    'sections' => [
        'information_collect' => [
            'title' => 'Informazioni che Raccogliamo',
            'content' => 'Come investigatori della verità, raccogliamo solo le informazioni necessarie per fornire i nostri servizi:',
            'items' => [
                [
                    'label' => 'Informazioni Personali:',
                    'text' => 'Nome e indirizzo email quando ti iscrivi o commenti.',
                ],
                [
                    'label' => 'Dati del Caso:',
                    'text' => 'Informazioni che condividi volontariamente nelle note investigative.',
                ],
                [
                    'label' => 'Dati Tecnici:',
                    'text' => 'Indirizzo IP, tipo di browser e informazioni sul dispositivo per la sicurezza.',
                ],
            ],
        ],
        'how_we_use' => [
            'title' => 'Come Utilizziamo le Tue Informazioni',
            'content' => 'Le tue informazioni ci aiutano a risolvere il mistero di quali contenuti preferisci:',
            'items' => [
                'Per fornire e mantenere il nostro servizio',
                'Per notificarti nuovi casi e sviluppi',
                'Per migliorare le nostre tecniche investigative',
                'Per proteggerci da attività fraudolente',
            ],
        ],
        'data_protection' => [
            'title' => 'Protezione dei Dati',
            'content' => 'Utilizziamo misure di sicurezza all\'avanguardia, degne delle indagini più sensibili:',
            'items' => [
                'Crittografia a 256 bit per tutte le trasmissioni di dati',
                'Audit di sicurezza regolari',
                'Controlli di accesso rigorosi',
                'Dati anonimi per scopi di ricerca',
            ],
        ],
        'cookies' => [
            'title' => 'Cookie',
            'content' => 'Come indizi sulla scena di un crimine, i cookie ci aiutano a capire il tuo percorso:',
            'description' => 'Utilizziamo cookie essenziali per la funzionalità del sito e cookie analitici opzionali per migliorare i contenuti. Puoi disabilitare i cookie nelle impostazioni del browser, ma alcune funzionalità potrebbero non funzionare correttamente.',
        ],
        'third_party' => [
            'title' => 'Link a Terze Parti',
            'content' => 'I nostri fascicoli investigativi possono contenere link a prove esterne. Non siamo responsabili delle pratiche sulla privacy di questi siti esterni.',
        ],
        'your_rights' => [
            'title' => 'I Tuoi Diritti',
            'content' => 'Hai il diritto di:',
            'items' => [
                'Accedere ai tuoi dati personali',
                'Correggere informazioni imprecise',
                'Richiedere la cancellazione dei tuoi dati',
                'Annullare l\'iscrizione alle comunicazioni',
            ],
        ],
        'contact' => [
            'title' => 'Contattaci',
            'content' => 'Per richieste relative alla privacy, contatta il nostro Responsabile della Protezione dei Dati:',
            'email_label' => 'Email:',
            'email_value' => 'privacy@crimechronicles.com',
            'response_time_label' => 'Tempo di Risposta:',
            'response_time_value' => 'Entro 48 ore',
        ],
    ],
];