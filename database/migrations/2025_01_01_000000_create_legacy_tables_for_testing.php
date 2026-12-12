<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates all legacy tables for testing.
 * In production these tables exist from the SQL dump.
 * For tests we need to create them from scratch.
 *
 * This migration is idempotent — skips tables that already exist.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('usuarios')) {
            Schema::create('usuarios', function (Blueprint $table): void {
                $table->id();
                $table->string('nome');
                $table->string('email')->unique();
                $table->string('senha')->nullable();
                $table->string('senha_crip')->nullable();
                $table->string('password')->nullable();
                $table->string('nivel')->default('usuario');
                $table->string('ativo')->default('Sim');
                $table->string('telefone')->nullable();
                $table->string('endereco')->nullable();
                $table->string('foto')->nullable();
                $table->date('data')->nullable();
                $table->string('token')->nullable();
                $table->integer('codpes')->nullable();
                $table->string('pix')->nullable();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('remember_token')->nullable();
                $table->timestamp('last_login_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('termos')) {
            Schema::create('termos', function (Blueprint $table): void {
                $table->id();
                $table->string('assunto');
                $table->string('categoria');
                $table->string('enviado_sibi')->default('0');
                $table->string('normalizado')->default('0');
                $table->text('observacao')->nullable();
                $table->timestamp('open_date')->nullable();
                $table->timestamp('update_date')->nullable();
                $table->foreignId('id_usuario')->nullable()->constrained('usuarios')->onDelete('set null');
            });
        }

        if (! Schema::hasTable('cdds')) {
            Schema::create('cdds', function (Blueprint $table): void {
                $table->id();
                $table->string('ncdd');
                $table->foreignId('termo_id')->constrained('termos')->onDelete('cascade');
            });
        }

        if (! Schema::hasTable('remissivas')) {
            Schema::create('remissivas', function (Blueprint $table): void {
                $table->id();
                $table->string('titulo_remissiva');
                $table->foreignId('termo_id')->constrained('termos')->onDelete('cascade');
            });
        }

        if (! Schema::hasTable('grupo_acessos')) {
            Schema::create('grupo_acessos', function (Blueprint $table): void {
                $table->id();
                $table->string('nome')->unique();
            });
        }

        if (! Schema::hasTable('acessos')) {
            Schema::create('acessos', function (Blueprint $table): void {
                $table->id();
                $table->string('nome');
                $table->string('chave');
                $table->unsignedBigInteger('grupo')->default(0);
                $table->string('pagina');
            });
        }

        if (! Schema::hasTable('usuarios_permissoes')) {
            Schema::create('usuarios_permissoes', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('usuario');
                $table->unsignedBigInteger('permissao');
            });
        }
    }

    public function down(): void
    {
        // Reversível apenas em ambiente de teste
        if (app()->environment('testing')) {
            Schema::dropIfExists('usuarios_permissoes');
            Schema::dropIfExists('acessos');
            Schema::dropIfExists('grupo_acessos');
            Schema::dropIfExists('remissivas');
            Schema::dropIfExists('cdds');
            Schema::dropIfExists('termos');
            Schema::dropIfExists('usuarios');
        }
    }
};
