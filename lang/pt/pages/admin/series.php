<?php
// lang/pt/pages/admin/series.php

return [
    // Page Titles & Subtitles
    'index_title' => 'Séries',
    'index_heading' => 'Gerenciamento de Séries',
    'index_subtitle' => 'Gerencie e organize suas séries de conteúdo em todas as seções',
    'create_series_btn' => '+ Nova Série',

    'create_title' => 'Nova Série',
    'create_heading' => 'Nova Série',
    'create_subtitle' => 'Organize artigos, casos da comunidade, livros, jogos e resumos de mídia em uma playlist multilíngue.',

    'edit_title' => 'Editar Série',
    'edit_heading_prefix' => 'Editar Série:',
    'edit_subtitle' => 'Atualize traduções, status e itens conectados à série.',
    'back_to_series' => 'Voltar às Séries',

    // General Information
    'general_info_heading' => 'Informações Gerais',
    'label_field' => 'Rótulo (Identificador Único)',
    'label_placeholder' => 'ex. serie-misterios-sem-solucao',
    'label_help' => 'Usado pelo sistema para identificar a série nos templates.',
    'status_field' => 'Status',

    // Translations Section
    'translations_heading' => 'Traduções',
    'create_translations_hint' => 'Preencha os idiomas que deseja oferecer para esta série.',
    'edit_translations_hint' => "Deixe o título de um idioma em branco para remover essa tradução.",
    'series_title_label' => 'Título da Série (:locale)',
    'series_title_placeholder' => 'Digite o título da série',
    'slug_label' => 'Slug (:locale)',
    'slug_placeholder' => 'Deixe em branco para gerar automaticamente do título',
    'translation_status_label' => 'Status da Tradução (:locale)',
    'description_label' => 'Descrição (:locale)',
    'description_placeholder' => 'Descrição opcional...',

    // Connected Content Items
    'connected_articles_heading' => 'Artigos Conectados',
    'connected_articles_create_hint' => 'Selecione os artigos a incluir nesta série.',
    'connected_articles_edit_hint' => 'Selecione ou atualize os artigos desta série.',
    'untitled_article' => 'Artigo Sem Título #:id',
    'no_articles_available' => 'Nenhum artigo disponível.',

    'connected_cases_heading' => 'Casos da Comunidade Conectados',
    'connected_cases_create_hint' => 'Selecione os casos da comunidade a incluir nesta série.',
    'connected_cases_edit_hint' => 'Selecione ou atualize os casos da comunidade desta série.',
    'case_fallback_title' => 'Caso #:id',
    'no_cases_available' => 'Nenhum caso da comunidade disponível.',

    'connected_books_heading' => 'Livros Conectados',
    'connected_books_create_hint' => 'Selecione os livros a incluir nesta série.',
    'connected_books_edit_hint' => 'Selecione ou atualize os livros desta série.',
    'book_fallback_title' => 'Livro #:id',
    'no_books_available' => 'Nenhum livro disponível.',

    'connected_games_heading' => 'Jogos Conectados',
    'connected_games_create_hint' => 'Selecione os jogos a incluir nesta série.',
    'connected_games_edit_hint' => 'Selecione ou atualize os jogos desta série.',
    'game_fallback_title' => 'Jogo #:id',
    'no_games_available' => 'Nenhum jogo disponível.',

    'connected_media_heading' => 'Resumos de Mídia Conectados',
    'connected_media_create_hint' => 'Selecione os resumos de mídia a incluir nesta série.',
    'connected_media_edit_hint' => 'Selecione ou atualize os resumos de mídia desta série.',
    'media_fallback_title' => 'Mídia #:id',
    'no_media_available' => 'Nenhum resumo de mídia disponível.',

    // Form Buttons
    'cancel_btn' => 'Cancelar',
    'save_create_btn' => 'Salvar e Criar Série',
    'update_series_btn' => 'Atualizar Série',

    // Index Table & Actions
    'col_id' => 'ID',
    'col_internal_title' => 'Título Interno',
    'col_title' => 'Título',
    'col_items_count' => 'Quantidade de Itens',
    'col_status_languages' => 'Status e Idiomas',
    'col_actions' => 'Ações',
    'untitled_series' => 'Sem Título',
    'items_count_badge' => ':count Itens',
    'locale_added_title' => ':locale: Adicionado',
    'locale_not_added_title' => ':locale: Não adicionado',
    'edit_btn' => 'Editar',
    'delete_btn' => 'Excluir',
    'confirm_delete_series' => 'Tem certeza de que deseja excluir esta série?',
    'empty_series_title' => 'Nenhuma série encontrada.',
    'create_first_series' => 'Crie sua primeira série',

    'statuses' => [
        'draft' => 'Rascunho',
        'pending' => 'Aguardando Revisão',
        'published' => 'Publicada',
        'archived' => 'Arquivada',
    ],
];