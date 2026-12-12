<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OAuthFallbackController extends Controller
{
    /**
     * Verifica se o servidor OAuth da USP está disponível.
     */
    public function healthCheck(): JsonResponse
    {
        $isAvailable = $this->isSenhaunicaAvailable();

        return response()->json([
            'oauth_usp' => $isAvailable ? 'online' : 'offline',
            'fallback_available' => true,
        ]);
    }

    /**
     * Verifica disponibilidade do servidor OAuth da USP.
     *
     * Resultado cacheado por 5 minutos para evitar chamadas excessivas.
     */
    public function isSenhaunicaAvailable(): bool
    {
        return Cache::remember('oauth_usp_health', 300, function (): bool {
            try {
                $response = Http::timeout(5)
                    ->get(config('senhaunica.oauth_url', 'https://senhaunica.usp.br'));

                return $response->successful();
            } catch (\Exception $exception) {
                Log::warning('Servidor OAuth USP indisponível: '.$exception->getMessage());

                return false;
            }
        });
    }

    /**
     * Login local de emergência (apenas se OAuth USP estiver indisponível).
     *
     * ATENÇÃO: Este endpoint só funciona quando:
     * 1. O servidor OAuth da USP está indisponível
     * 2. O usuário tem password (bcrypt) no banco
     * 3. O usuário é admin (segurança extra)
     */
    public function localLogin(Request $request): RedirectResponse
    {
        // Só permite login local se OAuth estiver indisponível
        if ($this->isSenhaunicaAvailable()) {
            return redirect()->route('login')
                ->with('error', 'Use o login com Senha Única USP.');
        }

        $validated = $request->validate([
            'email' => 'required|email',
            'senha' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if ($user === null || $user->password === null) {
            Log::warning('Tentativa de login local com usuário inexistente ou sem senha.', [
                'email' => $validated['email'],
                'ip' => $request->ip(),
            ]);

            return back()->withErrors([
                'email' => 'Credenciais inválidas.',
            ])->onlyInput('email');
        }

        // Apenas admins podem usar login local (segurança extra)
        if (! $user->isAdmin()) {
            Log::warning('Usuário não-admin tentou login local.', [
                'email' => $validated['email'],
                'ip' => $request->ip(),
            ]);

            return back()->withErrors([
                'email' => 'Acesso local restrito a administradores.',
            ])->onlyInput('email');
        }

        if (! password_verify($validated['senha'], $user->password)) {
            Log::warning('Falha no login local.', [
                'email' => $validated['email'],
                'ip' => $request->ip(),
            ]);

            return back()->withErrors([
                'email' => 'Credenciais inválidas.',
            ])->onlyInput('email');
        }

        Auth::login($user);

        Log::info('Login local de emergência realizado.', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => $request->ip(),
        ]);

        return redirect()->route('home')
            ->with('warning', 'Você está usando login local de emergência (OAuth USP indisponível).');
    }
}
