<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('usuarios')) {
            return;
        }

        // 1. Drop FK da tabela termos que referencia usuarios
        Schema::table('termos', function (Blueprint $table): void {
            if ($this->hasForeignKey('termos', 'termos_id_usuario_foreign')) {
                $table->dropForeign(['id_usuario']);
            }
        });

        // 2. Remove tabela users padrão do Laravel se existir para liberar o nome
        if (Schema::hasTable('users')) {
            Schema::dropIfExists('users');
        }

        // 3. Renomeia usuarios → users
        Schema::rename('usuarios', 'users');

        // 4. Renomeia coluna nome → name
        Schema::table('users', function (Blueprint $table): void {
            $table->renameColumn('nome', 'name');
        });

        // 5. Copia senha_crip → password
        DB::statement('UPDATE users SET password = senha_crip WHERE password IS NULL AND senha_crip IS NOT NULL');

        // 6. Remove colunas legadas
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'senha',
                'senha_crip',
                'ativo',
                'telefone',
                'endereco',
                'foto',
                'data',
                'token',
                'pix',
            ]);
        });

        // 7. Re-adiciona FK em termos
        Schema::table('termos', function (Blueprint $table): void {
            $table->foreign('id_usuario')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('termos', function (Blueprint $table): void {
            if ($this->hasForeignKey('termos', 'termos_id_usuario_foreign')) {
                $table->dropForeign(['id_usuario']);
            }
        });

        Schema::rename('users', 'usuarios');

        Schema::table('usuarios', function (Blueprint $table): void {
            $table->renameColumn('name', 'nome');
        });

        // Restaura as colunas legadas removidas no up() (senhas em texto não são
        // recuperáveis: voltam nulas). Sem isso o esquema não volta ao estado anterior.
        Schema::table('usuarios', function (Blueprint $table): void {
            $table->string('senha')->nullable();
            $table->string('senha_crip')->nullable();
            $table->string('ativo')->default('Sim');
            $table->string('telefone')->nullable();
            $table->string('endereco')->nullable();
            $table->string('foto')->nullable();
            $table->date('data')->nullable();
            $table->string('token')->nullable();
            $table->string('pix')->nullable();
        });

        Schema::table('termos', function (Blueprint $table): void {
            $table->foreign('id_usuario')->references('id')->on('usuarios')->onDelete('set null');
        });
    }

    private function hasForeignKey(string $table, string $name): bool
    {
        try {
            $result = DB::select("
                SELECT CONSTRAINT_NAME
                FROM information_schema.TABLE_CONSTRAINTS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = ?
                  AND CONSTRAINT_NAME = ?
                  AND CONSTRAINT_TYPE = 'FOREIGN KEY'
            ", [$table, $name]);

            return ! empty($result);
        } catch (Throwable) {
            return false;
        }
    }
};
