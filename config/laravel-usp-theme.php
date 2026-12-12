<?php

$menu = [
    [
        'text' => '<i class="fas fa-home"></i> Dashboard',
        'url' => '/',
    ],
    [
        'text' => '<i class="fas fa-book"></i> CDD',
        'submenu' => [
            ['text' => '<i class="fas fa-list"></i> Gerenciar Termos', 'url' => 'cdd', 'can' => 'admin'],
            ['text' => '<i class="fas fa-search"></i> Buscar CDD', 'url' => 'busca-cdd'],
        ],
        'can' => 'logged',
    ],
    [
        'text' => '<i class="fas fa-cog"></i> Administração',
        'submenu' => [
            ['text' => '<i class="fas fa-users"></i> Gerenciar Usuários', 'url' => 'usuarios', 'can' => 'admin'],
        ],
        'can' => 'admin',
    ],
    [
        'text' => '<i class="fas fa-chart-bar"></i> Estatísticas',
        'submenu' => [
            ['text' => 'Todos os Relatórios', 'url' => 'relatorios'],
            ['text' => 'Relatório Geral', 'url' => 'relatorios/consolidado'],
            ['text' => 'Termos por Categoria', 'url' => 'relatorios/termos-categoria'],
            ['text' => 'Evolução Temporal', 'url' => 'relatorios/evolucao-temporal'],
            ['text' => 'Status Normalização', 'url' => 'relatorios/status-normalizacao'],
            ['text' => 'Produtividade Usuários', 'url' => 'relatorios/produtividade-usuarios'],
            ['text' => 'Análise CDD', 'url' => 'relatorios/analise-cdd'],
            ['text' => 'Remissivas', 'url' => 'relatorios/remissivas'],
        ],
        'can' => 'logged',
    ],
];

$right_menu = [
    [
        // Menu dinâmico da senhaunica-socialite: renderiza "Gerenciar Usuários"
        // e "Assumir Identidade" (admin) ou "Undo" (quando em login-as mode).
        'key' => 'senhaunica-socialite',
    ],
    [
        'key' => 'laravel-tools',
    ],
];

$cadastrosAuxiliaresUrl = rtrim((string) env('CADASTROS_AUXILIARES_URL', ''), '/');
$cadastrosAuxiliaresMensagensEndpoint = $cadastrosAuxiliaresUrl !== ''
    ? $cadastrosAuxiliaresUrl.'/api/mensagens'
    : '';

return [
    // valor default para a tag title, dentro da section title.
    // valor pode ser substituido pela aplicação.
    'title' => config('app.name'),

    // USP_THEME_SKIN deve ser colocado no .env da aplicação
    'skin' => env('USP_THEME_SKIN', 'uspdev'),

    // chave da sessão. Troque em caso de colisão com outra variável de sessão.
    'session_key' => 'laravel-usp-theme',

    // usado na tag base, permite usar caminhos relativos nos menus e demais elementos html
    // na versão 1 era dashboard_url
    'app_url' => config('app.url'),

    // login e logout
    // URLs absolutas a partir da raiz: não dependem da tag <base> (que é
    // bloqueada pela CSP se o APP_URL estiver com esquema/host diferente) nem
    // da página atual (ex.: /relatorios/logout).
    'logout_method' => 'POST',
    'logout_url' => '/logout',
    // O botão "Entrar" da tarja superior dispara DIRETAMENTE o OAuth da Senha
    // Única USP (1 clique), sem tela/card intermediário.
    'login_url' => '/login/senhaunica',

    // menus
    'menu' => $menu,
    'right_menu' => $right_menu,

    // mensagens flash - https://uspdev.github.io/laravel#31-mensagens-flash
    'mensagensFlash' => true,

    // integração opcional com endpoint de mensagens do cadastros-auxiliares
    'cadastros_auxiliares_mensagens_integracao' => env('CADASTROS_AUXILIARES_MENSAGENS_INTEGRACAO', false),
    'cadastros_auxiliares_mensagens_endpoint_url' => env('CADASTROS_AUXILIARES_MENSAGENS_ENDPOINT_URL', $cadastrosAuxiliaresMensagensEndpoint),
    'cadastros_auxiliares_mensagens_sistema' => env('CADASTROS_AUXILIARES_SISTEMA_NAME', ''),
    'cadastros_auxiliares_mensagens_limite' => (int) env('CADASTROS_AUXILIARES_MENSAGENS_LIMITE', 5),
    'cadastros_auxiliares_mensagens_timeout' => (int) env('CADASTROS_AUXILIARES_MENSAGENS_TIMEOUT', 5),
    'cadastros_auxiliares_mensagens_refresh' => (int) env('CADASTROS_AUXILIARES_MENSAGENS_REFRESH', 30),
    'cadastros_auxiliares_password' => env('CADASTROS_AUXILIARES_PASSWORD', ''),

    // container ou container-fluid
    'container' => 'container-fluid',

];
