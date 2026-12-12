<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->string('senha_crip', 130)->nullable()->change();
            $table->string('nivel', 25)->default('usuario')->change();
            $table->string('ativo', 5)->default('Sim')->change();
            $table->date('data')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            // Reverting to previous state (approximate, as we don't know exact original state beyond "NOT NULL")
            // Ideally we wouldn't revert to strictly NOT NULL without data, but for completeness:
            // $table->string('senha_crip', 130)->nullable(false)->change();
            // We leave them as is in down because it's hard to guarantee data integrity on revert
        });
    }
};
