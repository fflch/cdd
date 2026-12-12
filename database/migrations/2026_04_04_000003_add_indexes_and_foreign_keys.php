<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Adiciona índices de performance e foreign keys às tabelas legadas.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Índices na tabela termos
        Schema::table('termos', function (Blueprint $table): void {
            $table->index('assunto', 'idx_termos_assunto');
            $table->index('categoria', 'idx_termos_categoria');
            $table->index('enviado_sibi', 'idx_termos_enviado_sibi');
            $table->index('normalizado', 'idx_termos_normalizado');
            $table->index('id_usuario', 'idx_termos_id_usuario');
            $table->index('open_date', 'idx_termos_open_date');
        });

        // Índices na tabela cdds
        Schema::table('cdds', function (Blueprint $table): void {
            $table->index('termo_id', 'idx_cdds_termo_id');
            $table->index('ncdd', 'idx_cdds_ncdd');
        });

        // Índices na tabela remissivas
        Schema::table('remissivas', function (Blueprint $table): void {
            $table->index('termo_id', 'idx_remissivas_termo_id');
        });

        // Índices na tabela usuarios_permissoes
        Schema::table('usuarios_permissoes', function (Blueprint $table): void {
            $table->index('usuario', 'idx_usuarios_permissoes_usuario');
            $table->index('permissao', 'idx_usuarios_permissoes_permissao');
            $table->unique(['usuario', 'permissao'], 'uk_usuario_permissao');
        });

        // Índices na tabela acessos
        Schema::table('acessos', function (Blueprint $table): void {
            $table->index('grupo', 'idx_acessos_grupo');
            $table->index('chave', 'idx_acessos_chave');
        });
    }

    public function down(): void
    {
        Schema::table('termos', function (Blueprint $table): void {
            // FK constraint prevents dropping idx_termos_id_usuario
            try {
                DB::statement('ALTER TABLE termos DROP FOREIGN KEY termos_id_usuario_foreign');
            } catch (Throwable) {
                // FK may not exist
            }
            $table->dropIndex('idx_termos_assunto');
            $table->dropIndex('idx_termos_categoria');
            $table->dropIndex('idx_termos_enviado_sibi');
            $table->dropIndex('idx_termos_normalizado');
            $table->dropIndex('idx_termos_id_usuario');
            $table->dropIndex('idx_termos_open_date');
        });

        Schema::table('cdds', function (Blueprint $table): void {
            try {
                DB::statement('ALTER TABLE cdds DROP FOREIGN KEY cdds_termo_id_foreign');
            } catch (Throwable) {
                // FK may not exist
            }
            $table->dropIndex('idx_cdds_termo_id');
            $table->dropIndex('idx_cdds_ncdd');
        });

        Schema::table('remissivas', function (Blueprint $table): void {
            try {
                DB::statement('ALTER TABLE remissivas DROP FOREIGN KEY remissivas_termo_id_foreign');
            } catch (Throwable) {
                // FK may not exist
            }
            $table->dropIndex('idx_remissivas_termo_id');
        });

        Schema::table('usuarios_permissoes', function (Blueprint $table): void {
            $table->dropIndex('idx_usuarios_permissoes_usuario');
            $table->dropIndex('idx_usuarios_permissoes_permissao');
            $table->dropUnique('uk_usuario_permissao');
        });

        Schema::table('acessos', function (Blueprint $table): void {
            $table->dropIndex('idx_acessos_grupo');
            $table->dropIndex('idx_acessos_chave');
        });
    }
};
