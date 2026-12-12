<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Custom CSRF middleware that bypasses checks in testing environment.
 * This replaces Laravel's default ValidateCsrfToken middleware.
 */
class VerifyCsrfToken
{
    public function handle(Request $request, Closure $next): Response
    {
        // Always bypass in testing
        if (app()->environment('testing')) {
            return $next($request);
        }

        // Use Laravel's default CSRF validation in other environments
        /** @phpstan-ignore arguments.count */
        return (new ValidateCsrfToken)
            ->handle($request, $next);
    }
}
