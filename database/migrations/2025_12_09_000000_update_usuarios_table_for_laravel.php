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
            if (! Schema::hasColumn('usuarios', 'codpes')) {
                $table->string('codpes')->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('usuarios', 'password')) {
                $table->string('password')->nullable()->after('senha_crip');
            }
            if (! Schema::hasColumn('usuarios', 'remember_token')) {
                $table->rememberToken();
            }
            if (! Schema::hasColumn('usuarios', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable();
            }
            if (! Schema::hasColumn('usuarios', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn(['codpes', 'password', 'remember_token', 'email_verified_at', 'created_at', 'updated_at']);
        });
    }
};
