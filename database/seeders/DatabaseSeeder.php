<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Semeia apenas o necessário para operação: as permissões do Spatie.
     * Dados de demonstração e usuários padrão não fazem parte deste pacote.
     */
    public function run(): void
    {
        $this->call(PermissionSeeder::class);
    }
}
