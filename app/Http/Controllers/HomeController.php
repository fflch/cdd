<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Acesso;
use App\Models\GrupoAcesso;
use App\Models\Termo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        if ($request->has('busca_sibi')) {
            // Busca de termos enviados ao SIBI — reutiliza a view pública de busca.
            $termos = Termo::with(['cdds', 'remissivas'])
                ->where('enviado_sibi', true)
                ->orderBy('assunto')
                ->paginate(20);

            return view('cdd.busca', compact('termos'));
        }

        $stats = [
            'total_termos' => Termo::count(),
            'total_users' => User::count(),
            'total_grupos' => GrupoAcesso::count(),
            'total_acessos' => Acesso::count(),
        ];

        $termosByCategory = Termo::selectRaw('categoria, COUNT(*) as total')
            ->groupBy('categoria')
            ->get();

        $termosByStatus = [
            'sibi' => Termo::where('enviado_sibi', true)->count(),
            'normalizado' => Termo::where('normalizado', true)->count(),
            'pendente' => Termo::where('enviado_sibi', false)->where('normalizado', false)->count(),
        ];

        $recentTermos = Termo::selectRaw('DATE(open_date) as date, COUNT(*) as total')
            ->where('open_date', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('dashboard', compact('stats', 'termosByCategory', 'termosByStatus', 'recentTermos'));
    }
}
