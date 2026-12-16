<?php
// lang/pt/pages/static/privacy.php

return [
    'title' => 'Política de Privacidade',
    'subtitle' => 'Como protegemos suas informações',
    'last_updated' => 'Última atualização: :date',
    'confidential_stamp' => 'CONFIDENCIAL',

    'sections' => [
        'information_collect' => [
            'title' => 'Informações que Coletamos',
            'content' => 'Como investigadores da verdade, coletamos apenas as informações necessárias para fornecer nossos serviços:',
            'items' => [
                [
                    'label' => 'Informações Pessoais:',
                    'text' => 'Nome e endereço de e-mail quando você se inscreve ou comenta.',
                ],
                [
                    'label' => 'Dados do Caso:',
                    'text' => 'Informações que você compartilha voluntariamente nas notas de investigação.',
                ],
                [
                    'label' => 'Dados Técnicos:',
                    'text' => 'Endereço IP, tipo de navegador e informações do dispositivo por segurança.',
                ],
            ],
        ],
        'how_we_use' => [
            'title' => 'Como Usamos Suas Informações',
            'content' => 'Suas informações nos ajudam a resolver o mistério de qual conteúdo você prefere:',
            'items' => [
                'Para fornecer e manter nosso serviço',
                'Para notificá-lo sobre novos casos e desenvolvimentos',
                'Para melhorar nossas técnicas de investigação',
                'Para nos proteger contra atividades fraudulentas',
            ],
        ],
        'data_protection' => [
            'title' => 'Proteção de Dados',
            'content' => 'Empregamos medidas de segurança de ponta, dignas das investigações mais sensíveis:',
            'items' => [
                'Criptografia de 256 bits para toda transmissão de dados',
                'Auditorias de segurança regulares',
                'Controles de acesso rigorosos',
                'Dados anônimos para fins de pesquisa',
            ],
        ],
        'cookies' => [
            'title' => 'Cookies',
            'content' => 'Como pistas na cena de um crime, os cookies nos ajudam a entender seu trajeto:',
            'description' => 'Usamos cookies essenciais para a funcionalidade do site e cookies analíticos opcionais para melhorar nosso conteúdo. Você pode desativar os cookies nas configurações do navegador, mas alguns recursos podem não funcionar corretamente.',
        ],
        'third_party' => [
            'title' => 'Links de Terceiros',
            'content' => 'Nossos arquivos de casos podem conter links para evidências externas. Não somos responsáveis pelas práticas de privacidade desses sites externos.',
        ],
        'your_rights' => [
            'title' => 'Seus Direitos',
            'content' => 'Você tem o direito de:',
            'items' => [
                'Acessar seus dados pessoais',
                'Corrigir informações imprecisas',
                'Solicitar a exclusão dos seus dados',
                'Cancelar o recebimento de comunicações',
            ],
        ],
        'contact' => [
            'title' => 'Fale Conosco',
            'content' => 'Para consultas relacionadas à privacidade, entre em contato com nosso Encarregado de Proteção de Dados:',
            'email_label' => 'E-mail:',
            'email_value' => 'privacy@crimechronicles.com',
            'response_time_label' => 'Tempo de Resposta:',
            'response_time_value' => 'Em até 48 horas',
        ],
    ],
];