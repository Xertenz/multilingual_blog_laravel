<?php
// lang/fr/pages/admin/timelines.php

return [
    'page_title' => 'Chronologies des Articles',
    'page_heading' => 'Chronologies des Articles',
    'page_subtitle' => 'Sélectionnez un article pour gérer sa chronologie, définir des dates ou année/mois, l\'ordre de tri et les traductions par langue.',

    // Left Sidebar: Articles List
    'select_article_heading' => 'Sélectionnez un Article',
    'event_count_one' => ':count événement',
    'event_count_other' => ':count événements',
    'uncategorized' => 'Sans Catégorie',

    // Right Column: Selected Article & Existing Events
    'timeline_for_article_heading' => 'Chronologie de l\'Article :',
    'timeline_manage_hint' => 'Gérez les événements de la chronologie triés par ordre de tri ou par date d\'événement.',
    'untitled_event' => '(Événement Sans Titre)',
    'edit_or_locales' => 'Modifier / Langues',
    'confirm_delete_event' => 'Êtes-vous sûr de vouloir supprimer cet événement de la chronologie ?',
    'delete' => 'Supprimer',
    'no_events_recorded' => 'Aucun événement de chronologie enregistré pour cet article pour le moment.',

    // Edit Event Modal
    'edit_event_modal_title' => 'Modifier l\'Événement de Chronologie (ID : :id)',
    'full_event_date' => 'Date Complète de l\'Événement (Optionnel)',
    'sort_order' => 'Ordre de Tri',
    'year_only' => 'Année Seule (Optionnel)',
    'year_placeholder' => 'ex. 2005',
    'month_with_year' => 'Mois (Optionnel, avec Année)',
    'none_option' => '-- Aucun --',
    'event_details_by_locale' => 'Détails de l\'Événement par Langue :',
    'time_label_edit_placeholder' => 'Étiquette de temps ou période dans cette langue (ex., Minuit / 1998)',
    'event_title_edit_placeholder' => 'Titre de l\'événement dans cette langue...',
    'event_description_edit_placeholder' => 'Description ou détails de l\'événement dans cette langue...',
    'cancel' => 'Annuler',
    'save_changes' => 'Enregistrer les Modifications',

    // Add New Event Form
    'add_new_event_heading' => 'Ajouter un Nouvel Événement de Chronologie',
    'event_details_per_locale' => 'Détails de l\'Événement par Langue :',
    'optional_badge' => 'Optionnel',
    'time_label_period' => 'Étiquette de Temps / Période',
    'time_label_create_placeholder' => 'ex. 1999-12-31 ou Tard le soir',
    'event_title_label' => 'Titre de l\'Événement',
    'event_title_create_placeholder' => 'Court titre pour l\'événement',
    'event_description_label' => 'Description de l\'Événement (Optionnel)',
    'event_description_create_placeholder' => 'Détails supplémentaires sur cet événement...',
    'save_timeline_event' => 'Enregistrer l\'Événement de Chronologie',

    // Empty State
    'no_article_selected_message' => 'Veuillez sélectionner un article dans la barre latérale pour gérer sa chronologie.',

    // Toast Titles
    'toast_success' => 'Succès',
    'toast_error' => 'Erreur',
    'toast_validation_error' => 'Erreur de Validation',
];