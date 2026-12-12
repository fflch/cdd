<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class LoginController extends Controller
{
    /**
     * Redireciona para a autenticação via Senha Única USP.
     *
     * Preserva a URL pretendida (intended) para redirect pós-login,
     * replicando a lógica do pacote senhaunica-socialite.
     */
    public function showLoginForm(Request $request): RedirectResponse
    {
        $redirect = $request->session()->get('url.intended') ?? '/';
        $request->session()->push(config('senhaunica.session_key').'.redirect', $redirect);

        /** @phpstan-ignore return.type */
        return Socialite::driver('senhaunica')->redirect();
    }

    /**
     * Encerra a sessão do usuário.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
