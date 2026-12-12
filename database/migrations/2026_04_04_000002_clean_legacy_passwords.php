<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Limpa senhas legadas inseguras e campos obsoletos.
 *
 * - Remove senhas em plain text (campo 'senha')
 * - Remove hashes SHA1 fracos (hash de string vazia)
 * - Remove campo 'pix' sem propósito funcional
 * - Força todos os usuários a usarem OAuth USP para login
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1. Limpar senhas em plain text (qualquer valor que não comece com $2y$, $2a$, $2b$)
        DB::table('usuarios')
            ->whereNotLike('senha_crip', '$2y$%')
            ->whereNotLike('senha_crip', '$2a$%')
            ->whereNotLike('senha_crip', '$2b$%')
            ->whereNotNull('senha_crip')
            ->update(['senha_crip' => null]);

        // 2. Limpar campo 'senha' (plain text legado)
        DB::table('usuarios')
            ->whereNotNull('senha')
            ->update(['senha' => null]);

        // 3. Limpar campo 'password' com hash fraco (SHA1 de string vazia)
        $weakHashes = [
            'da39a3ee5e6b4b0d3255bfef95601890afd80709', // SHA1 de ''
            '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', // SHA1 de 'password'
        ];

        DB::table('usuarios')
            ->whereIn('password', $weakHashes)
            ->update(['password' => null]);

        // 4. Limpar campo 'pix' (sem propósito funcional)
        DB::table('usuarios')
            ->whereNotNull('pix')
            ->update(['pix' => null]);

        // 5. Limpar campo 'token' (tokens legados inválidos)
        DB::table('usuarios')
            ->whereNotNull('token')
            ->update(['token' => null]);
    }

    public function down(): void
    {
        // Não há como recuperar senhas em plain text que foram limpas
        // Esta migration é irreversível por design (segurança)
    }
};
