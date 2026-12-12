<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Rate limiting específico para o callback OAuth da USP.
 *
 * Previne abuso do endpoint de callback que poderia ser usado
 * para sobrecarregar o sistema ou tentar brute force no OAuth.
 */
class OAuthCallbackRateLimit
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = 'oauth-callback:'.$request->ip();
        $maxAttempts = 20;
        $decaySeconds = 60;

        $current = cache()->get($key, 0);

        if ($current >= $maxAttempts) {
            return response()->json([
                'message' => 'Muitas tentativas de autenticação. Aguarde um momento.',
            ], 429);
        }

        cache()->put($key, $current + 1, $decaySeconds);

        return $next($request);
    }
}
