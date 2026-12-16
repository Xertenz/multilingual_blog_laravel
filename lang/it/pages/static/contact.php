<?php
// lang/it/pages/static/contact.php

return [
    'title' => 'Contattaci',
    'badge' => 'Comunicazione e Supporto',
    'subtitle' => 'Accogliamo con piacere le tue domande, il feedback editoriale e i suggerimenti per migliorare la piattaforma.',

    'cards' => [
        'email' => [
            'title' => 'Indirizzo Email',
            'value' => 'contact@example.com',
            'response' => 'Revisioniamo i messaggi in arrivo e di solito rispondiamo entro 24-48 ore lavorative.',
        ],
        'editorial' => [
            'title' => 'Feedback Editoriale e Correzioni',
            'description' => 'Se noti un dettaglio impreciso o un riferimento non funzionante in un articolo o riepilogo, faccelo sapere: il nostro team lo revisionerà e aggiornerà.',
        ],
    ],

    'form' => [
        'title' => 'Invia un Messaggio',
        'name' => 'Nome',
        'name_placeholder' => 'Inserisci il tuo nome',
        'email' => 'Indirizzo Email',
        'email_placeholder' => 'nome@esempio.com',
        'subject' => 'Oggetto',
        'subjects' => [
            'select' => 'Seleziona un oggetto...',
            'general' => 'Richiesta Generale',
            'correction' => 'Correzione o Link Rotto',
            'suggestion' => 'Suggerimento di Argomento o Contenuto',
            'collaboration' => 'Collaborazione Editoriale o Media',
            'other' => 'Altro',
        ],
        'message' => 'Messaggio',
        'message_placeholder' => 'Scrivi chiaramente i dettagli del tuo messaggio...',
        'anonymous' => 'Non collegare questo messaggio al mio account',
        'submit' => 'Invia Messaggio',
    ],

    'success_message' => 'Il tuo messaggio è stato ricevuto. Grazie per averci contattato: lo revisioneremo e ti risponderemo presto.',
    'error_message' => 'Controlla i campi obbligatori e correggi gli errori qui sotto.',
    'disclaimer' => 'Nota: questo modulo è destinato a richieste generali e feedback editoriale, non a segnalazioni di emergenza.',
    'privacy_note' => 'I tuoi dati di contatto vengono utilizzati esclusivamente per rispondere alla tua richiesta in conformità con la nostra Informativa sulla Privacy.',
];