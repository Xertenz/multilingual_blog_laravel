<?php
// lang/de/pages/static/contact.php

return [
    'title' => 'Kontaktieren Sie Uns',
    'badge' => 'Kommunikation & Support',
    'subtitle' => 'Wir freuen uns über Ihre Fragen, redaktionelles Feedback und Vorschläge zur Verbesserung der Plattform.',

    'cards' => [
        'email' => [
            'title' => 'E-Mail-Adresse',
            'value' => 'contact@example.com',
            'response' => 'Wir überprüfen eingehende Nachrichten und antworten in der Regel innerhalb von 24 bis 48 Geschäftsstunden.',
        ],
        'editorial' => [
            'title' => 'Redaktionelles Feedback & Korrekturen',
            'description' => 'Wenn Sie ein ungenaues Detail oder eine defekte Referenz in einem Artikel oder einer Zusammenfassung bemerken, teilen Sie uns dies mit und unser Team wird es überprüfen und aktualisieren.',
        ],
    ],

    'form' => [
        'title' => 'Nachricht Senden',
        'name' => 'Name',
        'name_placeholder' => 'Geben Sie Ihren Namen ein',
        'email' => 'E-Mail-Adresse',
        'email_placeholder' => 'name@beispiel.com',
        'subject' => 'Betreff',
        'subjects' => [
            'select' => 'Wählen Sie einen Betreff...',
            'general' => 'Allgemeine Anfrage',
            'correction' => 'Korrektur oder Defekter Link',
            'suggestion' => 'Themen- oder Inhaltsvorschlag',
            'collaboration' => 'Redaktionelle oder Medienzusammenarbeit',
            'other' => 'Sonstiges',
        ],
        'message' => 'Nachricht',
        'message_placeholder' => 'Schreiben Sie die Details Ihrer Nachricht klar...',
        'anonymous' => 'Diese Nachricht nicht mit meinem angemeldeten Konto verknüpfen',
        'submit' => 'Nachricht Senden',
    ],

    'success_message' => 'Ihre Nachricht wurde erhalten. Vielen Dank für Ihre Kontaktaufnahme—wir werden sie überprüfen und uns bald bei Ihnen melden.',
    'error_message' => 'Bitte überprüfen Sie die erforderlichen Felder und beheben Sie die Fehler unten.',
    'disclaimer' => 'Hinweis: Dieses Formular ist für allgemeine Anfragen und redaktionelles Feedback bestimmt, nicht für Notfallmeldungen.',
    'privacy_note' => 'Ihre Kontaktdaten werden ausschließlich zur Beantwortung Ihrer Anfrage gemäß unserer Datenschutzerklärung verwendet.',
];