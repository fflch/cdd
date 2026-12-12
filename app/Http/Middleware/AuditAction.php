<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware de auditoria para ações sensíveis.
 *
 * Registra no log estruturado toda operação de criação, atualização
 * ou exclusão em recursos críticos (usuários, permissões, termos).
 */
class AuditAction
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (Auth::check()) {
            $user = Auth::user();

            Log::channel('audit')->info('Ação sensível executada', [
                'user_id' => $user->id,
                'codpes' => $user->codpes ?? null,
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'route' => $request->route()->getName() ?? 'unnamed',
                'status_code' => $response->getStatusCode(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        return $response;
    }
}
