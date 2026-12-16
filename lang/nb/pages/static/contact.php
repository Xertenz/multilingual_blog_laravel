<?php
// lang/nb/pages/static/contact.php

return [
    'title' => 'Kontakt Oss',
    'badge' => 'Kommunikasjon og Støtte',
    'subtitle' => 'Vi ønsker velkommen dine spørsmål, redaksjonell tilbakemelding og forslag for å hjelpe til med å forbedre plattformen.',

    'cards' => [
        'email' => [
            'title' => 'E-postadresse',
            'value' => 'contact@example.com',
            'response' => 'Vi vurderer innkommende meldinger og svarer vanligvis innen 24 til 48 arbeidstimer.',
        ],
        'editorial' => [
            'title' => 'Redaksjonell Tilbakemelding og Korreksjoner',
            'description' => 'Hvis du oppdager en unøyaktig detalj eller en ødelagt referanse i en artikkel eller et sammendrag, la oss få vite det, så vurderer og oppdaterer teamet vårt det.',
        ],
    ],

    'form' => [
        'title' => 'Send en Melding',
        'name' => 'Navn',
        'name_placeholder' => 'Skriv inn navnet ditt',
        'email' => 'E-postadresse',
        'email_placeholder' => 'navn@eksempel.com',
        'subject' => 'Emne',
        'subjects' => [
            'select' => 'Velg et emne...',
            'general' => 'Generell Forespørsel',
            'correction' => 'Korreksjon eller Ødelagt Lenke',
            'suggestion' => 'Emne- eller Innholdsforslag',
            'collaboration' => 'Redaksjonelt eller Mediesamarbeid',
            'other' => 'Annet',
        ],
        'message' => 'Melding',
        'message_placeholder' => 'Skriv detaljene i meldingen din tydelig...',
        'anonymous' => 'Ikke knytt denne meldingen til min innloggede konto',
        'submit' => 'Send Melding',
    ],

    'success_message' => 'Meldingen din er mottatt. Takk for at du kontaktet oss—vi vurderer den og svarer deg snart.',
    'error_message' => 'Kontroller de påkrevde feltene og rett opp feilene nedenfor.',
    'disclaimer' => 'Merk: Dette skjemaet er beregnet på generelle forespørsler og redaksjonell tilbakemelding, ikke nødmeldinger.',
    'privacy_note' => 'Kontaktopplysningene dine brukes utelukkende til å svare på forespørselen din i samsvar med vår personvernerklæring.',
];