<?php
// lang/sv/pages/static/contact.php

return [
    'title' => 'Kontakta Oss',
    'badge' => 'Kommunikation och Support',
    'subtitle' => 'Vi välkomnar dina frågor, redaktionell feedback och förslag för att hjälpa till att förbättra plattformen.',

    'cards' => [
        'email' => [
            'title' => 'E-postadress',
            'value' => 'contact@example.com',
            'response' => 'Vi granskar inkommande meddelanden och svarar vanligtvis inom 24 till 48 arbetstimmar.',
        ],
        'editorial' => [
            'title' => 'Redaktionell Feedback och Korrigeringar',
            'description' => 'Om du märker en felaktig detalj eller en trasig referens i en artikel eller sammanfattning, låt oss veta så granskar och uppdaterar vårt team det.',
        ],
    ],

    'form' => [
        'title' => 'Skicka ett Meddelande',
        'name' => 'Namn',
        'name_placeholder' => 'Ange ditt namn',
        'email' => 'E-postadress',
        'email_placeholder' => 'namn@exempel.com',
        'subject' => 'Ämne',
        'subjects' => [
            'select' => 'Välj ett ämne...',
            'general' => 'Allmän Förfrågan',
            'correction' => 'Korrigering eller Död Länk',
            'suggestion' => 'Ämne- eller Innehållsförslag',
            'collaboration' => 'Redaktionellt eller Mediesamarbete',
            'other' => 'Annat',
        ],
        'message' => 'Meddelande',
        'message_placeholder' => 'Skriv detaljerna i ditt meddelande tydligt...',
        'anonymous' => 'Koppla inte detta meddelande till mitt inloggade konto',
        'submit' => 'Skicka Meddelande',
    ],

    'success_message' => 'Ditt meddelande har tagits emot. Tack för att du kontaktade oss—vi granskar det och återkommer till dig snart.',
    'error_message' => 'Kontrollera de obligatoriska fälten och åtgärda felen nedan.',
    'disclaimer' => 'Obs: Detta formulär är avsett för allmänna förfrågningar och redaktionell feedback, inte nödrapportering.',
    'privacy_note' => 'Dina kontaktuppgifter används enbart för att besvara din förfrågan i enlighet med vår integritetspolicy.',
];