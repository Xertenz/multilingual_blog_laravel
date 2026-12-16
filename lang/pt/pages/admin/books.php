<?php
// lang/pt/pages/admin/books.php

return [
    'page_title_index' => 'Gerenciar Livros e Resumos',
    'page_subtitle_index' => 'Explore, adicione e gerencie resumos de livros, traduções e links de afiliados.',
    'add_new_book_short' => '+ Novo Livro',

    'page_title_create' => 'Novo Resumo de Livro',
    'page_subtitle_create' => 'Crie um resumo de livro multilíngue com suporte a afiliados e capas específicas por idioma.',
    'save_book' => 'Salvar Livro',

    'page_title_edit' => 'Editar Resumo de Livro',
    'page_subtitle_edit' => 'Atualize traduções, preços, links de afiliados e capas específicas por idioma.',
    'update_book' => 'Atualizar Livro',

    'back_to_books' => 'Voltar aos Livros',
    'cancel' => 'Cancelar',

    // Table Columns
    'cover' => 'Capa',
    'category_and_tags' => 'Categoria e Tags',
    'internal_title' => 'Título Interno',
    'author' => 'Autor',
    'status' => 'Status',
    'pages' => 'Páginas',
    'year' => 'Ano',
    'actions' => 'Ações',

    // Table Values & States
    'no_image' => 'Sem Imagem',
    'no_category' => '[Sem Categoria]',
    'not_available' => 'N/D',
    'translation_status_tooltip' => ':lang: :status',
    'translation_not_added_tooltip' => ':lang: ainda não adicionado',
    'edit' => 'Editar',
    'delete' => 'Excluir',
    'confirm_delete_book' => 'Tem certeza de que deseja excluir este livro?',
    'no_books_found' => 'Nenhum livro encontrado ainda. Clique em "+ Novo Livro" para começar.',

    // Global Form Fields
    'book_category' => 'Categoria do Livro',
    'select_category_placeholder' => '-- Selecionar Categoria --',
    'book_tags' => 'Tags do Livro',
    'no_tags_available' => 'Nenhuma tag disponível.',
    'general_information' => 'Informações Gerais',
    'internal_title_placeholder' => 'ex., resumo-habitos-atomicos',
    'internal_title_hint' => 'Identificador interno único (não exibido aos visitantes).',
    'published_year' => 'Ano de Publicação',
    'published_year_placeholder' => 'ex. 2023',
    'pages_count' => 'Número de Páginas',
    'pages_count_placeholder' => 'ex. 320',
    'book_status' => 'Status do Livro',
    'main_cover_fallback' => 'Capa Principal (Fallback)',
    'main_cover_fallback_hint' => 'Usada se uma capa específica por idioma não for fornecida.',
    'main_cover_alt' => 'Capa Principal',

    // Statuses
    'status_draft' => 'Rascunho',
    'status_pending' => 'Pendente',
    'status_published' => 'Publicado',

    // Per-Language Translation Sections
    'language_translation' => 'Tradução em :lang',
    'book_title_lang' => 'Título do Livro (:lang)',
    'book_title_placeholder' => 'Digite o título do livro',
    'author_name_lang' => 'Nome do Autor (:lang)',
    'author_name_placeholder' => 'Digite o nome do autor',
    'cover_image_lang' => 'Capa (:lang)',
    'translation_cover_alt' => 'Capa',
    'affiliate_url_lang' => 'URL de Afiliado (:lang)',
    'affiliate_url_placeholder' => 'https://amazon.com/...',
    'price' => 'Preço',
    'price_placeholder' => '19.99',
    'currency' => 'Moeda',
    'currency_placeholder' => 'USD',
    'slug_lang' => 'Slug (:lang)',
    'slug_placeholder' => 'Deixe em branco para gerar automaticamente do título',
    'status_lang' => 'Status (:lang)',
    'summary_lang' => 'Resumo / Resenha do Livro (:lang)',
    'summary_placeholder' => 'Escreva aqui um resumo completo do livro...',

    // Toast Notifications
    'toast_success' => 'Sucesso',
    'toast_error' => 'Erro',
    'toast_warning' => 'Aviso',
    'toast_info' => 'Informação',
];