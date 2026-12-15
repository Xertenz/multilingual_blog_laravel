<?php
// lang/fr/pages/static/contact.php

return [
    'title' => 'Contactez-Nous',
    'badge' => 'Communication et Support',
    'subtitle' => 'Nous accueillons vos questions, commentaires éditoriaux et suggestions pour aider à améliorer la plateforme.',

    'cards' => [
        'email' => [
            'title' => 'Adresse E-mail',
            'value' => 'contact@example.com',
            'response' => 'Nous examinons les messages entrants et répondons généralement dans un délai de 24 à 48 heures ouvrables.',
        ],
        'editorial' => [
            'title' => 'Commentaires Éditoriaux et Corrections',
            'description' => 'Si vous remarquez un détail inexact ou une référence cassée dans un article ou un résumé, faites-le-nous savoir et notre équipe l\'examinera et le mettra à jour.',
        ],
    ],

    'form' => [
        'title' => 'Envoyer un Message',
        'name' => 'Nom',
        'name_placeholder' => 'Entrez votre nom',
        'email' => 'Adresse E-mail',
        'email_placeholder' => 'nom@exemple.com',
        'subject' => 'Sujet',
        'subjects' => [
            'select' => 'Sélectionnez un sujet...',
            'general' => 'Demande Générale',
            'correction' => 'Correction ou Lien Cassé',
            'suggestion' => 'Suggestion de Sujet ou de Contenu',
            'collaboration' => 'Collaboration Éditoriale ou Média',
            'other' => 'Autre',
        ],
        'message' => 'Message',
        'message_placeholder' => 'Écrivez clairement les détails de votre message...',
        'anonymous' => 'Ne pas lier ce message à mon compte connecté',
        'submit' => 'Envoyer le Message',
    ],

    'success_message' => 'Votre message a été reçu. Merci de nous avoir contactés—nous l\'examinerons et vous répondrons bientôt.',
    'error_message' => 'Veuillez vérifier les champs obligatoires et corriger les erreurs ci-dessous.',
    'disclaimer' => 'Remarque : Ce formulaire est destiné aux demandes générales et aux commentaires éditoriaux, et non aux signalements d\'urgence.',
    'privacy_note' => 'Vos coordonnées sont utilisées uniquement pour répondre à votre demande conformément à notre Politique de Confidentialité.',
];