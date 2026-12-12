<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Você precisa estar autenticado.');
        }

        $user = Auth::user();

        // Verifica via Spatie (permissão atribuída pela Senha Unica).
        // A permissão 'admin' pode não existir no banco (instalação nova ou sem seed);
        // nesse caso hasPermissionTo() lança PermissionDoesNotExist e derrubava a requisição
        // com 500, tornando o fallback por 'nivel' inalcançável (D-009).
        try {
            if ($user->hasPermissionTo('admin')) {
                return $next($request);
            }
        } catch (PermissionDoesNotExist $e) {
            // Permissão não cadastrada: segue para o fallback legado.
        }

        // Fallback para sistema legado (campo nivel)
        // Remover após migração completa para Spatie
        if ($user->nivel === 'admin') {
            return $next($request);
        }

        abort(403, 'Acesso negado. Apenas administradores podem acessar esta área.');
    }
}
