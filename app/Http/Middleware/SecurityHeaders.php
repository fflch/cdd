<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adiciona headers de segurança HTTP em todas as respostas.
 *
 * - X-Frame-Options: previne clickjacking
 * - X-Content-Type-Options: previne MIME sniffing
 * - X-XSS-Protection: ativa filtro XSS do navegador
 * - Referrer-Policy: controla informações de referer
 * - Permissions-Policy: restringe funcionalidades do navegador
 * - Content-Security-Policy: previne XSS e injeção de conteúdo
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set(
            'Permissions-Policy',
            'camera=(), microphone=(), geolocation=(), payment=()'
        );
        $response->headers->set(
            'Content-Security-Policy',
            "default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://cdn.datatables.net; style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://fonts.googleapis.com https://cdn.jsdelivr.net https://cdn.datatables.net; img-src 'self' data: https: blob:; font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com; connect-src 'self' https:; frame-ancestors 'none'; base-uri 'self' http://localhost:8001; form-action 'self' https://senhaunica.usp.br https://uspdigital.usp.br http://auth.local:3142 http://localhost:3142;"
        );

        return $response;
    }
}
