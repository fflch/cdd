<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Senha Única Config
    |--------------------------------------------------------------------------
    |
    | Configurações para integração com o sistema de autenticação da USP
    |
    */

    // URL base do servidor OAuth da Senha Única
    'oauth_url' => env('SENHAUNICA_URL_BASE', 'https://senhaunica.usp.br'),

    // Habilitar rotas automáticas do pacote (desabilitamos para registrar manualmente com middleware)
    'routes' => false,

    // Prefixo para rotas internas (vazio pois registramos manualmente)
    'prefix' => '',

    'middleware' => ['web'],

    // Rota para o gerenciador de usuários interno
    'userRoutes' => 'usuarios',

    // Template a ser estendido pelas views internas
    'template' => 'laravel-usp-theme::master',

    // Habilita botão para remover usuário (destroy)
    'destroyUser' => true,

    // Desabilita o recurso de loginas
    'disableLoginas' => false,

    // Define o gate para a rota de busca de pessoas
    'findUsersGate' => 'admin',

    // View para editar campo de usuário personalizado
    'customUserField' => [],

    // Chave da sessão usada pelo pacote
    'session_key' => 'senhaunica',

    // Ativar controle de permissões baseado em vínculos
    'permission' => true,

    // Permite login somente de usuários já cadastrados na base local ou autorizados
    'onlyLocalUsers' => false,

    // Se true, revoga as permissões do usuário se não estiver no env
    'dropPermissions' => env('SENHAUNICA_DROP_PERMISSIONS', false),

    // Administradores do sistema (lista de codpes separados por vírgula)
    'admins' => array_map('trim', explode(',', (string) env('SENHAUNICA_ADMINS', ''))),

    // Gerentes (lista de codpes separados por vírgula)
    'gerentes' => array_map('trim', explode(',', (string) env('SENHAUNICA_GERENTES', ''))),

    // Usuários autorizados (lista de codpes separados por vírgula)
    'users' => array_map('trim', explode(',', (string) env('SENHAUNICA_USERS', ''))),

    // Código da unidade para identificar logins próprios
    'codigoUnidade' => array_map('trim', explode(',', (string) env('SENHAUNICA_CODIGO_UNIDADE', ''))),

    // Callbacks opcionais para customizar criação/atualização de usuário
    'callbacks' => [
        'onCreateUser' => null,
        'onUpdateUser' => null,
    ],

    // ID do cliente (fornecido pelo IME)
    'client_id' => env('SENHAUNICA_KEY'),

    // Senha do cliente (fornecida pelo IME)
    'client_secret' => env('SENHAUNICA_SECRET'),

    // URL de callback após a autenticação
    'callback_id' => env('SENHAUNICA_CALLBACK_ID'),

    // URL para redirecionamento após login
    'redirect_after_login' => '/',

    // URL para redirecionamento após logout
    'redirect_after_logout' => '/',

    // Controla se a sessão deve ser persistida ao logar usuário
    'rememberSession' => (bool) env('SENHAUNICA_REMEMBER_SESSION', true),

    // URL base do servidor OAuth de desenvolvimento (senhaunica-faker).
    // Deixe "no" (ou vazio) para usar o servidor real da USP.
    // Ex.: http://auth.local:3141/wsusuario/oauth
    'dev' => env('SENHAUNICA_DEV', 'no'),

    // Se true, habilita o modo debug
    'debug' => env('SENHAUNICA_DEBUG', false),

    // Configurações de permissões
    'permissions' => [
        // Permissões hierárquicas disponíveis (5 níveis)
        'available' => [
            'admin' => 'Administrador do sistema',
            'boss' => 'Chefia',
            'manager' => 'Gerente',
            'poweruser' => 'Usuário avançado',
            'user' => 'Usuário comum',
        ],

        // Permissão padrão para novos usuários
        'default' => 'user',
    ],

    // Mapeamento de campos do usuário
    'user' => [
        // Nome do campo na tabela de usuários que armazena o número USP
        'codpes_field' => 'codpes',

        // Nome do campo que armazena o nome do usuário
        'name_field' => 'nome',

        // Nome do campo que armazena o e-mail do usuário
        'email_field' => 'email',
    ],

    // Configurações de cache
    'cache' => [
        // Tempo de cache para os dados do usuário (em minutos)
        'user_data' => 60,
    ],
];
