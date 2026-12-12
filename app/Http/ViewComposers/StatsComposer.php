<?php

namespace App\Http\ViewComposers;

use App\Models\Acesso;
use App\Models\GrupoAcesso;
use App\Models\Termo;
use App\Models\User;
use Illuminate\View\View;

class StatsComposer
{
    public function compose(View $view): void
    {
        $stats = [
            'total_termos' => Termo::count(),
            'total_users' => User::count(),
            'total_grupos' => GrupoAcesso::count(),
            'total_acessos' => Acesso::count(),
        ];

        $view->with('stats', $stats);
    }
}
