<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Acesso;
use App\Models\GrupoAcesso;
use App\Models\Termo;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class HealthCheckController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $checks = [];
        $healthy = true;

        // Database
        $checks['database'] = $this->checkDatabase();
        if (! $checks['database']['status']) {
            $healthy = false;
        }

        // Cache
        $checks['cache'] = $this->checkCache();
        if (! $checks['cache']['status']) {
            $healthy = false;
        }

        // OAuth USP
        $checks['oauth_usp'] = $this->checkOAuthUsp();

        // Storage
        $checks['storage'] = $this->checkStorage();
        if (! $checks['storage']['status']) {
            $healthy = false;
        }

        // Stats
        $checks['stats'] = [
            'total_termos' => Termo::count(),
            'total_usuarios' => User::count(),
            'total_grupos' => GrupoAcesso::count(),
            'total_acessos' => Acesso::count(),
        ];

        return response()->json([
            'status' => $healthy ? 'healthy' : 'degraded',
            'timestamp' => now()->toIso8601String(),
            'checks' => $checks,
        ], $healthy ? 200 : 503);
    }

    private function checkDatabase(): array
    {
        try {
            DB::connection()->getPdo();
            DB::select('SELECT 1');

            return ['status' => true, 'message' => 'Database connected'];
        } catch (\Exception $e) {
            return ['status' => false, 'message' => 'Database error: '.$e->getMessage()];
        }
    }

    private function checkCache(): array
    {
        try {
            $key = 'health_check_'.time();
            Cache::put($key, 'ok', 10);
            $value = Cache::get($key);
            Cache::forget($key);

            return ['status' => $value === 'ok', 'message' => 'Cache working'];
        } catch (\Exception $e) {
            return ['status' => false, 'message' => 'Cache error: '.$e->getMessage()];
        }
    }

    private function checkOAuthUsp(): array
    {
        $isAvailable = Cache::remember('oauth_usp_health', 300, function (): bool {
            try {
                $response = Http::timeout(5)
                    ->get(config('senhaunica.oauth_url', 'https://senhaunica.usp.br'));

                return $response->successful();
            } catch (\Exception) {
                return false;
            }
        });

        return [
            'status' => true,
            'available' => $isAvailable,
            'message' => $isAvailable ? 'OAuth USP online' : 'OAuth USP indisponível',
        ];
    }

    private function checkStorage(): array
    {
        try {
            $path = storage_path('logs');

            return [
                'status' => is_writable($path),
                'message' => is_writable($path) ? 'Storage writable' : 'Storage not writable',
            ];
        } catch (\Exception $e) {
            return ['status' => false, 'message' => 'Storage error: '.$e->getMessage()];
        }
    }
}
