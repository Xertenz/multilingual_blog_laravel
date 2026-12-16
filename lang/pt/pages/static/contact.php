<?php
// lang/pt/pages/static/contact.php

return [
    'title' => 'Fale Conosco',
    'badge' => 'Comunicação e Suporte',
    'subtitle' => 'Acolhemos suas perguntas, feedback editorial e sugestões para ajudar a melhorar a plataforma.',

    'cards' => [
        'email' => [
            'title' => 'Endereço de E-mail',
            'value' => 'contact@example.com',
            'response' => 'Revisamos as mensagens recebidas e geralmente respondemos em 24 a 48 horas úteis.',
        ],
        'editorial' => [
            'title' => 'Feedback Editorial e Correções',
            'description' => 'Se você notar um detalhe impreciso ou uma referência quebrada em qualquer artigo ou resumo, avise-nos e nossa equipe irá revisar e atualizar.',
        ],
    ],

    'form' => [
        'title' => 'Enviar uma Mensagem',
        'name' => 'Nome',
        'name_placeholder' => 'Digite seu nome',
        'email' => 'Endereço de E-mail',
        'email_placeholder' => 'nome@exemplo.com',
        'subject' => 'Assunto',
        'subjects' => [
            'select' => 'Selecione um assunto...',
            'general' => 'Consulta Geral',
            'correction' => 'Correção ou Link Quebrado',
            'suggestion' => 'Sugestão de Tópico ou Conteúdo',
            'collaboration' => 'Colaboração Editorial ou de Mídia',
            'other' => 'Outro',
        ],
        'message' => 'Mensagem',
        'message_placeholder' => 'Escreva claramente os detalhes da sua mensagem...',
        'anonymous' => 'Não vincular esta mensagem à minha conta',
        'submit' => 'Enviar Mensagem',
    ],

    'success_message' => 'Sua mensagem foi recebida. Obrigado por entrar em contato — vamos revisá-la e responder em breve.',
    'error_message' => 'Verifique os campos obrigatórios e corrija os erros abaixo.',
    'disclaimer' => 'Nota: este formulário é destinado a consultas gerais e feedback editorial, não a relatos de emergência.',
    'privacy_note' => 'Seus dados de contato são usados exclusivamente para responder à sua consulta, em conformidade com nossa Política de Privacidade.',
];