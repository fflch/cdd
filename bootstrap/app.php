<?php

use App\Http\Middleware\AuditAction;
use App\Http\Middleware\CheckAdmin;
use App\Http\Middleware\OAuthCallbackRateLimit;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Produção roda atrás de um proxy reverso que termina o TLS. Sem confiar
        // nos headers X-Forwarded-*, o Laravel enxerga a requisição como HTTP,
        // gera URLs http:// e o navegador bloqueia o POST de logout pela CSP
        // (form-action 'self' não casa com esquema diferente). Se o proxy tiver
        // IP fixo, troque '*' pela lista de IPs/sub-redes do proxy.
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'admin' => CheckAdmin::class,
            'audit' => AuditAction::class,
            'oauth-ratelimit' => OAuthCallbackRateLimit::class,
        ]);

        $middleware->throttleApi();

        $middleware->web(append: [
            SecurityHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
