<?php
// lang/fr/pages/admin/series.php

return [
    // Page Titles & Subtitles
    'index_title' => 'Séries',
    'index_heading' => 'Gestion des Séries',
    'index_subtitle' => 'Gérez et organisez vos séries de contenu dans toutes les sections',
    'create_series_btn' => '+ Créer une Série',

    'create_title' => 'Créer une Nouvelle Série',
    'create_heading' => 'Créer une Nouvelle Série',
    'create_subtitle' => 'Organisez des articles, des affaires communautaires, des livres, des jeux et des résumés de médias dans une playlist multilingue.',

    'edit_title' => 'Modifier la Série',
    'edit_heading_prefix' => 'Modifier la Série :',
    'edit_subtitle' => 'Mettre à jour les traductions de la série, le statut et les éléments connectés.',
    'back_to_series' => 'Retour aux Séries',

    // General Information
    'general_info_heading' => 'Informations Générales',
    'label_field' => 'Étiquette (Identifiant Unique)',
    'label_placeholder' => 'ex., serie-mysteres-non-resolus',
    'label_help' => 'Utilisée par programmation pour identifier la série dans les modèles.',
    'status_field' => 'Statut',

    // Translations Section
    'translations_heading' => 'Traductions',
    'create_translations_hint' => 'Remplissez les langues que vous souhaitez prendre en charge pour cette série.',
    'edit_translations_hint' => "Laissez le titre d'une langue vide pour supprimer cette traduction.",
    'series_title_label' => 'Titre de la Série (:locale)',
    'series_title_placeholder' => 'Entrez le titre de la série',
    'slug_label' => 'Slug (:locale)',
    'slug_placeholder' => 'Laissez vide pour générer automatiquement à partir du titre',
    'translation_status_label' => 'Statut de Traduction (:locale)',
    'description_label' => 'Description (:locale)',
    'description_placeholder' => 'Description optionnelle...',

    // Connected Content Items (All 5 Morph Sections)
    'connected_articles_heading' => 'Articles Connectés',
    'connected_articles_create_hint' => 'Sélectionnez des articles à inclure dans cette série.',
    'connected_articles_edit_hint' => 'Sélectionnez ou mettez à jour des articles dans cette série.',
    'untitled_article' => 'Article Sans Titre #:id',
    'no_articles_available' => 'Aucun article disponible.',

    'connected_cases_heading' => 'Affaires Communautaires Connectées',
    'connected_cases_create_hint' => 'Sélectionnez des affaires communautaires à inclure dans cette série.',
    'connected_cases_edit_hint' => 'Sélectionnez ou mettez à jour des affaires communautaires dans cette série.',
    'case_fallback_title' => 'Affaire #:id',
    'no_cases_available' => 'Aucune affaire communautaire disponible.',

    'connected_books_heading' => 'Livres Connectés',
    'connected_books_create_hint' => 'Sélectionnez des livres à inclure dans cette série.',
    'connected_books_edit_hint' => 'Sélectionnez ou mettez à jour des livres dans cette série.',
    'book_fallback_title' => 'Livre #:id',
    'no_books_available' => 'Aucun livre disponible.',

    'connected_games_heading' => 'Jeux Connectés',
    'connected_games_create_hint' => 'Sélectionnez des jeux à inclure dans cette série.',
    'connected_games_edit_hint' => 'Sélectionnez ou mettez à jour des jeux dans cette série.',
    'game_fallback_title' => 'Jeu #:id',
    'no_games_available' => 'Aucun jeu disponible.',

    'connected_media_heading' => 'Résumés de Médias Connectés',
    'connected_media_create_hint' => 'Sélectionnez des résumés de médias à inclure dans cette série.',
    'connected_media_edit_hint' => 'Sélectionnez ou mettez à jour des résumés de médias dans cette série.',
    'media_fallback_title' => 'Média #:id',
    'no_media_available' => 'Aucun résumé de média disponible.',

    // Form Buttons
    'cancel_btn' => 'Annuler',
    'save_create_btn' => 'Enregistrer et Créer la Série',
    'update_series_btn' => 'Mettre à Jour la Série',

    // Index Table & Actions
    'col_id' => 'ID',
    'col_internal_title' => 'Titre Interne',
    'col_title' => 'Titre',
    'col_items_count' => 'Nombre d\'Éléments',
    'col_status_languages' => 'Statut et Langues',
    'col_actions' => 'Actions',
    'untitled_series' => 'Sans Titre',
    'items_count_badge' => ':count Éléments',
    'locale_added_title' => ':locale : Ajouté',
    'locale_not_added_title' => ':locale : Non ajouté',
    'edit_btn' => 'Modifier',
    'delete_btn' => 'Supprimer',
    'confirm_delete_series' => 'Êtes-vous sûr de vouloir supprimer cette série ?',
    'empty_series_title' => 'Aucune série trouvée.',
    'create_first_series' => 'Créez votre première série',

    'statuses' => [
        'draft' => 'Brouillon',
        'pending' => 'En Attente de Révision',
        'published' => 'Publié',
        'archived' => 'Archivé',
    ],
];