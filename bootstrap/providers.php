<?php

use App\Providers\AppServiceProvider;
use App\Providers\AuthServiceProvider;
use Uspdev\SenhaunicaSocialite\SenhaunicaServiceProvider;

return [
    AppServiceProvider::class,
    AuthServiceProvider::class,
    // Provider oficial do pacote uspdev/senhaunica-socialite
    SenhaunicaServiceProvider::class,
];
