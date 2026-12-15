<?php
// lang/fr/pages/admin/books.php

return [
    'page_title_index' => 'Gérer les Livres et Résumés',
    'page_subtitle_index' => 'Explorez, ajoutez et gérez les résumés de livres, les traductions et les liens d\'affiliation.',
    'add_new_book_short' => '+ Ajouter un Nouveau Livre',

    'page_title_create' => 'Ajouter un Nouveau Résumé de Livre',
    'page_subtitle_create' => 'Créez un résumé de livre multilingue avec support d\'affiliation et couvertures spécifiques à chaque langue.',
    'save_book' => 'Enregistrer le Livre',

    'page_title_edit' => 'Modifier le Résumé de Livre',
    'page_subtitle_edit' => 'Mettez à jour les traductions du livre, les prix, les liens d\'affiliation et les couvertures spécifiques à chaque langue.',
    'update_book' => 'Mettre à Jour le Livre',

    'back_to_books' => 'Retour aux Livres',
    'cancel' => 'Annuler',

    // Table Columns
    'cover' => 'Couverture',
    'category_and_tags' => 'Catégorie et Étiquettes',
    'internal_title' => 'Titre Interne',
    'author' => 'Auteur',
    'status' => 'Statut',
    'pages' => 'Pages',
    'year' => 'Année',
    'actions' => 'Actions',

    // Table Values & States
    'no_image' => 'Aucune Image',
    'no_category' => '[Nul]',
    'not_available' => 'N/D',
    'translation_status_tooltip' => ':lang : :status',
    'translation_not_added_tooltip' => ':lang : Pas encore ajouté',
    'edit' => 'Modifier',
    'delete' => 'Supprimer',
    'confirm_delete_book' => 'Êtes-vous sûr de vouloir supprimer ce livre ?',
    'no_books_found' => 'Aucun livre trouvé pour le moment. Cliquez sur "+ Ajouter un Nouveau Livre" pour commencer.',

    // Global Form Fields
    'book_category' => 'Catégorie du Livre',
    'select_category_placeholder' => '-- Sélectionner une Catégorie --',
    'book_tags' => 'Étiquettes du Livre',
    'no_tags_available' => 'Aucune étiquette disponible.',
    'general_information' => 'Informations Générales',
    'internal_title_placeholder' => 'ex., resume-habitudes-atomiques',
    'internal_title_hint' => 'Identifiant de référence interne unique (non affiché aux visiteurs).',
    'published_year' => 'Année de Publication',
    'published_year_placeholder' => 'ex. 2023',
    'pages_count' => 'Nombre de Pages',
    'pages_count_placeholder' => 'ex. 320',
    'book_status' => 'Statut du Livre',
    'main_cover_fallback' => 'Image de Couverture Principale (Repli)',
    'main_cover_fallback_hint' => 'Utilisée si une couverture spécifique à une langue n\'est pas fournie.',
    'main_cover_alt' => 'Couverture Principale',

    // Statuses
    'status_draft' => 'Brouillon',
    'status_pending' => 'En Attente',
    'status_published' => 'Publié',

    // Per-Language Translation Sections
    'language_translation' => 'Traduction en :lang',
    'book_title_lang' => 'Titre du Livre (:lang)',
    'book_title_placeholder' => 'Entrez le titre du livre',
    'author_name_lang' => 'Nom de l\'Auteur (:lang)',
    'author_name_placeholder' => 'Entrez le nom de l\'auteur',
    'cover_image_lang' => 'Image de Couverture (:lang)',
    'translation_cover_alt' => 'Couverture',
    'affiliate_url_lang' => 'URL d\'Affiliation (:lang)',
    'affiliate_url_placeholder' => 'https://amazon.com/...',
    'price' => 'Prix',
    'price_placeholder' => '19.99',
    'currency' => 'Devise',
    'currency_placeholder' => 'USD',
    'slug_lang' => 'Slug (:lang)',
    'slug_placeholder' => 'Laissez vide pour générer automatiquement à partir du titre',
    'status_lang' => 'Statut (:lang)',
    'summary_lang' => 'Résumé / Critique du Livre (:lang)',
    'summary_placeholder' => 'Écrivez un résumé complet du livre ici...',

    // Toast Notifications
    'toast_success' => 'Succès',
    'toast_error' => 'Erreur',
    'toast_warning' => 'Avertissement',
    'toast_info' => 'Information',
];