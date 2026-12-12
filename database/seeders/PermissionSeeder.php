<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $guardName = 'senhaunica';

        foreach (['admin', 'boss', 'manager', 'poweruser', 'user'] as $perm) {
            Permission::findOrCreate($perm, $guardName);
        }
    }
}
