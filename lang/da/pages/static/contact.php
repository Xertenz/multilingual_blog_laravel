<?php
// lang/da/pages/static/contact.php

return [
    'title' => 'Kontakt Os',
    'badge' => 'Kommunikation og Support',
    'subtitle' => 'Vi byder velkommen til dine spørgsmål, redaktionel feedback og forslag til at hjælpe med at forbedre platformen.',

    'cards' => [
        'email' => [
            'title' => 'E-mailadresse',
            'value' => 'contact@example.com',
            'response' => 'Vi vurderer indgående beskeder og svarer typisk inden for 24 til 48 arbejdstimer.',
        ],
        'editorial' => [
            'title' => 'Redaktionel Feedback og Korrektioner',
            'description' => 'Hvis du bemærker en unøjagtig detalje eller en dødt reference i en artikel eller et sammendrag, så lad os vide det, og vores team vil vurdere og opdatere det.',
        ],
    ],

    'form' => [
        'title' => 'Send en Besked',
        'name' => 'Navn',
        'name_placeholder' => 'Indtast dit navn',
        'email' => 'E-mailadresse',
        'email_placeholder' => 'navn@eksempel.com',
        'subject' => 'Emne',
        'subjects' => [
            'select' => 'Vælg et emne...',
            'general' => 'Generel Forespørgsel',
            'correction' => 'Korrektion eller Dødt Link',
            'suggestion' => 'Emne- eller Indholdsforslag',
            'collaboration' => 'Redaktionelt eller Mediesamarbejde',
            'other' => 'Andet',
        ],
        'message' => 'Besked',
        'message_placeholder' => 'Skriv detaljerne i din besked tydeligt...',
        'anonymous' => 'Knyt ikke denne besked til min indloggede konto',
        'submit' => 'Send Besked',
    ],

    'success_message' => 'Din besked er modtaget. Tak, fordi du kontaktede os—vi vurderer den og vender tilbage til dig snart.',
    'error_message' => 'Kontroller de påkrævede felter og ret fejlene nedenfor.',
    'disclaimer' => 'Bemærk: Denne formular er beregnet til generelle forespørgsler og redaktionel feedback, ikke nødrapportering.',
    'privacy_note' => 'Dine kontaktoplysninger bruges udelukkende til at besvare din forespørgsel i overensstemmelse med vores privatlivspolitik.',
];