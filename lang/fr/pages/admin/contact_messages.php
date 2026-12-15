<?php
// lang/fr/pages/admin/contact_messages.php

return [
    'title' => 'Messages de Contact',
    'heading' => 'Messages de Contact',
    'subtitle' => 'Examinez et gérez les demandes soumises via la page Contactez-Nous',

    // Filters
    'filter_all' => 'Tous',
    'filter_unread' => 'Non Lus',
    'filter_read' => 'Lus',
    'filter_replied' => 'Répondu',

    // Table Headers
    'col_id' => 'ID',
    'col_sender' => 'Expéditeur',
    'col_subject' => 'Sujet',
    'col_message' => 'Aperçu du Message',
    'col_status' => 'Statut',
    'col_date' => 'Reçu le',
    'col_actions' => 'Actions',

    // Statuses
    'status_unread' => 'Non Lu',
    'status_read' => 'Lu',
    'status_replied' => 'Répondu',

    // Subjects
    'subjects' => [
        'general' => 'Demande Générale',
        'correction' => 'Correction ou Lien Cassé',
        'suggestion' => 'Suggestion de Sujet ou de Contenu',
        'collaboration' => 'Collaboration Éditoriale ou Média',
        'other' => 'Autre',
    ],

    // Sender Badges
    'registered_user' => 'Utilisateur Enregistré',
    'guest_or_anonymous' => 'Invité / Non Lié',

    // Actions & Show Page
    'view_btn' => 'Voir',
    'delete_btn' => 'Supprimer',
    'back_btn' => 'Retour aux Messages',
    'message_details' => 'Détails du Message',
    'sender_info' => 'Informations de l\'Expéditeur',
    'sender_name' => 'Nom',
    'sender_email' => 'Adresse E-mail',
    'linked_account' => 'Compte Lié',
    'no_linked_account' => 'Aucun compte lié',
    'ip_address' => 'Adresse IP',
    'sent_at' => 'Envoyé le',
    'full_message' => 'Message Complet',
    'reply_via_email' => 'Répondre par E-mail',
    'change_status' => 'Changer le Statut',
    'update_status_btn' => 'Mettre à Jour',

    // Empty & Confirmations
    'empty_title' => 'Aucun message de contact trouvé.',
    'confirm_delete_title' => 'Supprimer ce message ?',
    'confirm_delete_text' => 'Ce message sera définitivement supprimé et ne pourra pas être restauré.',
    'confirm_delete_btn' => 'Oui, supprimer',
    'cancel_btn' => 'Annuler',

    // Flash Messages
    'status_updated' => 'Statut du message mis à jour avec succès.',
    'deleted_success' => 'Message supprimé avec succès.',
];