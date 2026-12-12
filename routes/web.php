<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\OAuthFallbackController;
use App\Http\Controllers\CddController;
use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// ─── Rotas de Autenticação ──────────────────────────────────────
// Registradas manualmente para adicionar middleware de rate limiting no callback.
$senhaunica = '\Uspdev\SenhaunicaSocialite\Http\Controllers\SenhaunicaController';

// O login é disparado DIRETAMENTE pelo botão "Entrar" da tarja superior do
// laravel-usp-theme (login_url abaixo) e por redirects internos do middleware
// 'auth'. Não há card/tela de login própria — tudo vai para o OAuth da USP.
Route::get('login', [$senhaunica, 'redirectToProvider'])->name('login');
Route::get('login/senhaunica', [$senhaunica, 'redirectToProvider'])->name('senhaunica.login');
Route::get('callback', [$senhaunica, 'handleProviderCallback'])
    ->middleware('oauth-ratelimit')
    ->name('senhaunica.callback');

// Rotas de "Login As" do pacote senhaunica-socialite
$userController = '\Uspdev\SenhaunicaSocialite\Http\Controllers\UserController';
Route::get('loginas', [$userController, 'loginAsForm'])->name('SenhaunicaLoginAsForm');
Route::post('loginas', [$userController, 'loginAs'])->name('SenhaunicaLoginAs');
Route::get('undologinas', [$userController, 'undoLoginAs'])->name('SenhaunicaUndoLoginAs');

// Rotas de gerenciamento de usuários (se habilitado no config)
if (config('senhaunica.userRoutes')) {
    $prefix = config('senhaunica.userRoutes');
    Route::middleware(['auth', 'admin'])->prefix($prefix)->group(function () use ($userController, $prefix): void {
        Route::get('/', [$userController, 'index'])->name($prefix.'.index');
        Route::post('/', [$userController, 'store'])->name($prefix.'.store');
        Route::get('find', [$userController, 'find'])->name('SenhaunicaFindUsers');
        Route::get('{id}', [$userController, 'show'])->name($prefix.'.show');
        Route::put('{id}', [$userController, 'update'])->name($prefix.'.update');
        Route::delete('{id}', [$userController, 'destroy'])->name($prefix.'.destroy');
        Route::get('{id}/jsonModalContent', [$userController, 'getJsonModalContent'])->name('SenhaunicaGetJsonModalContent');
    });
}

$loginController = '\App\Http\Controllers\Auth\LoginController';
Route::post('logout', [$loginController, 'logout'])->name('logout');

// ─── Health Check ───────────────────────────────────────────────
Route::get('health', HealthCheckController::class)->name('health');

// ─── OAuth Fallback (quando USP está indisponível) ──────────────
Route::get('oauth/health', [OAuthFallbackController::class, 'healthCheck'])->name('oauth.health');
Route::post('login/local', [OAuthFallbackController::class, 'localLogin'])
    ->middleware('throttle:5,15')
    ->name('oauth.local-login');

// ─── Públicas ────────────────────────────────────────────────────
// Dashboard pública (mostra estatísticas agregadas sem login)
Route::get('/', [HomeController::class, 'index'])->name('home');

// ─── Autenticadas ───────────────────────────────────────────────
Route::middleware('auth')->group(function (): void {

    // Busca CDD (usuário logado)
    Route::get('busca-cdd', [CddController::class, 'buscar'])->name('cdd.buscar');

    // ─── Admin Routes (com auditoria) ───────────────────────────
    // Ações explícitas: o CRUD é feito por modais no index, sem GET create/edit.
    // Rotas específicas vêm antes da dinâmica cdd/{termo} (plano §4, regra 5).
    Route::middleware(['admin', 'audit'])->group(function (): void {
        Route::get('cdd', [CddController::class, 'index'])->name('cdd.index');
        Route::post('cdd', [CddController::class, 'store'])->name('cdd.store');
        Route::put('cdd/{termo}', [CddController::class, 'update'])->name('cdd.update');
        Route::delete('cdd/{termo}', [CddController::class, 'destroy'])->name('cdd.destroy');
    });

    // Leitura de um termo (autenticado, sem exigir admin)
    Route::get('cdd/{termo}', [CddController::class, 'show'])
        ->whereNumber('termo')
        ->name('cdd.show');

    // ─── Relatórios (qualquer autenticado) ──────────────────────
    Route::prefix('relatorios')->name('relatorios.')->group(function (): void {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/termos-categoria', [ReportController::class, 'termosPorCategoria'])->name('termos-categoria');
        Route::get('/evolucao-temporal', [ReportController::class, 'evolucaoTemporal'])->name('evolucao-temporal');
        Route::get('/status-normalizacao', [ReportController::class, 'statusNormalizacao'])->name('status-normalizacao');
        Route::get('/produtividade-usuarios', [ReportController::class, 'produtividadeUsuarios'])->name('produtividade-usuarios');
        Route::get('/analise-cdd', [ReportController::class, 'analiseClassificacaoCdd'])->name('analise-cdd');
        Route::get('/remissivas', [ReportController::class, 'relatorioRemissivas'])->name('remissivas');
        Route::get('/consolidado', [ReportController::class, 'relatorioConsolidado'])->name('consolidado');
        Route::get('/export-pdf/{tipo}', [ReportController::class, 'exportPdf'])->name('export-pdf');
    });
});
