<?php

namespace App\Providers;

use App\Http\ViewComposers\StatsComposer;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Em produção o app é servido por HTTPS através de um proxy reverso.
        // Como garantia extra (caso o proxy não envie X-Forwarded-Proto),
        // gera sempre URLs https quando o APP_URL de produção é https.
        if (config('app.env') === 'production'
            && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.app', StatsComposer::class);
    }
}
