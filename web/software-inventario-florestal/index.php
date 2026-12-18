<?php
require_once dirname(__DIR__) . '/seo/landing_template.php';

renderCalyperSeoLanding([
    'lang'              => 'pt',
    'og_locale'         => 'pt_BR',
    'canonical'         => 'https://ahusa.cl/software-inventario-florestal/',
    'title'             => 'Software de Inventário Florestal Online | Sistema Calyper — OpenFields',
    'description'       => 'Valide e processe parcelas de inventário florestal para plantios de eucalipto, pinus e florestas nativas. Curvas hipsométricas (DAP-Altura), Índice de Sítio, volume e relatórios Excel/PDF.',
    'keywords'          => 'software inventario florestal, processamento parcelas florestais, relacao hipsometrica DAP altura, indice de sitio florestal, calculo volume madeira, eucalipto pinus, afilamento, OpenFields Calyper',
    'offer_desc'        => 'Acesso gratuito no modo visitante com planilhas reais de exemplo e planos Profissional / Empresas.',
    'badge'             => 'OpenFields SpA · Mais de 2.000.000 ha processados',
    'h1'                => 'Software de Inventário Florestal na Nuvem para Plantios e Florestas Nativas',
    'lead'              => 'O Sistema Calyper valida automaticamente suas planilhas Excel de campo, ajusta modelos hipsométricos (DAP-Altura), calcula Índice de Sítio e gera relatórios estatísticos e gráficos PDF prontos para auditoria.',
    'cta_primary'       => 'Testar Calyper Grátis Agora',
    'cta_secondary'     => 'Baixar Relatórios Reais (.zip)',
    'cta_register'      => 'Criar Conta Gratuita',
    'stats'             => [
        ['num' => '+2M ha', 'lbl' => 'Hectares processados'],
        ['num' => '9 Modelos', 'lbl' => 'Hipsométricos DAP-H'],
        ['num' => '100% Web', 'lbl' => 'Excel + Gráficos PDF'],
    ],
    'features_title'    => 'Biometria florestal completa com velocidade e precisão de campo',
    'features_subtitle' => 'Criado para consultorias florestais, empresas de celulose e madeira, projetos de carbono e universidades no Brasil, América Latina e Portugal.',
    'features'          => [
        [
            'title' => 'Validação Automática de Dados de Campo',
            'desc'  => 'Identifica erros de digitação em DAP, altura total, altura de desrama, índice de esbeltez, linhas em branco e qualidade do fuste antes do cálculo final.',
        ],
        [
            'title' => 'Relações Hipsométricas (DAP-H) e Índice de Sítio',
            'desc'  => 'Ajuste até 9 modelos de regressão DAP-Altura por talhão e avalie equações personalizadas de Índice de Sítio por espécie e região.',
        ],
        [
            'title' => 'Eucalipto, Pinus e Florestas Multi-Espécie',
            'desc'  => 'Suporta plantios comerciais (inclusive talhadia/brotação) e florestas nativas multi-espécie usando suas próprias equações de volume.',
        ],
        [
            'title' => 'Planilhas Excel e Gráficos PDF Prontos para Entrega',
            'desc'  => 'Cada processamento gera um arquivo ZIP com estatísticas por parcela/talhão, coeficientes ajustados, conferência de volumes e gráficos em PDF.',
        ],
        [
            'title' => 'Planilhas Livres de Macros e Exemplos Reais',
            'desc'  => 'Baixe modelos Excel seguros e inventários reais de Eucalipto, Pinus e Floresta Nativa para testar toda a plataforma em poucos minutos.',
        ],
        [
            'title' => 'Motor Python em Nuvem sem Instalação',
            'desc'  => 'Processe inventários direto no navegador, sem licenças locais complexas e com histórico organizado na sua conta.',
        ],
    ],
    'faq_title'         => 'Perguntas Frequentes sobre o Sistema Calyper',
    'faqs'              => [
        [
            'q' => 'Posso usar o Calyper no Brasil com minhas próprias equações de volume?',
            'a' => 'Sim. Você pode inserir qualquer espécie e equação de volume brasileira ou regional diretamente na planilha Modelos-Volumen.xlsx.',
        ],
        [
            'q' => 'O sistema funciona para plantios de eucalipto (incluindo brotação) e floresta nativa?',
            'a' => 'Sim. O Calyper processa tanto plantios homogêneos (eucalipto, pinus, talhadia) quanto florestas nativas ou mistas multi-espécie.',
        ],
        [
            'q' => 'Preciso instalar programas ou ativar macros no Excel?',
            'a' => 'Não. Todo o processamento ocorre na nuvem pelo navegador e todas as planilhas são 100% livres de macros.',
        ],
    ],
    'cta_band_title'    => 'Valide e processe seu inventário florestal em poucos minutos',
    'cta_band_desc'     => 'Entre no modo visitante com dados reais de exemplo ou crie sua conta gratuita para salvar todo o histórico de processamentos.',
]);
