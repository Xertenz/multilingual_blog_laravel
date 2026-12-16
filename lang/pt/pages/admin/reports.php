<?php
// lang/pt/pages/admin/reports.php

return [
    'page_title' => 'Moderação de Denúncias',
    'page_heading' => 'Moderação de Denúncias',
    'page_subtitle' => 'Revise denúncias de usuários, altere o status, remova conteúdo irregular ou aplique penalidades',

    // Table Headers
    'col_reporter' => 'Denunciante',
    'col_target_type' => 'Tipo de Alvo',
    'col_reason_details' => 'Motivo e Detalhes',
    'col_status' => 'Status',
    'col_date' => 'Data',
    'col_actions' => 'Ações',
    'col_penalty' => 'Penalidade',

    // Table Row Values & Actions
    'deleted_user' => 'Usuário Excluído',
    'no_additional_details' => 'Nenhum detalhe adicional',
    'confirm_delete_content' => 'Tem certeza de que deseja excluir este conteúdo denunciado?',
    'delete_content_btn' => 'Excluir Conteúdo',
    'issue_penalty_btn' => 'Aplicar Penalidade',
    'not_available' => 'N/D',
    'empty_reports_title' => 'Nenhuma denúncia encontrada.',

    // Penalty Modal
    'penalty_modal_title' => 'Aplicar Penalidade ao Usuário:',
    'penalty_level_label' => 'Nível da Penalidade',
    'penalty_level_1' => 'Nível 1: Advertência (Sem banimento temporário)',
    'penalty_level_2' => 'Nível 2: Banimento Temporário (24 horas)',
    'penalty_level_3' => 'Nível 3: Banimento Temporário (7 dias)',
    'penalty_level_4' => 'Nível 4: Banimento Temporário (30 dias)',
    'penalty_level_5' => 'Nível 5: Banimento Permanente',
    'penalty_reason_label' => 'Motivo / Detalhes da Violação',
    'penalty_reason_placeholder' => 'Digite um motivo claro para esta penalidade...',
    'cancel_btn' => 'Cancelar',
    'confirm_penalty_btn' => 'Confirmar Penalidade',
];