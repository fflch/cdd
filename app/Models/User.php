<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;
use Uspdev\SenhaunicaSocialite\Traits\HasSenhaunica;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    use HasRoles;
    use HasSenhaunica;

    protected $guard_name = 'senhaunica';

    public $timestamps = true;

    protected $fillable = [
        'name',
        'email',
        'password',
        'nivel',
        'codpes',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    public function getAuthIdentifierName(): string
    {
        return 'codpes';
    }

    /**
     * O pacote grava o JSON da Senha Única apenas quando `senhaunica.debug`
     * está ativo, mas o partial da listagem de usuários consulta o disco
     * padrão em toda renderização. Se FILESYSTEM_DISK apontar para "s3" sem
     * o adaptador league/flysystem-aws-s3-v3 instalado, isso gera erro 500.
     * Sem debug não há JSON para exibir, então nem tocamos no Storage.
     */
    public function hasSenhaunicaJson(): bool
    {
        if (! config('senhaunica.debug')) {
            return false;
        }

        return Storage::exists('debug/oauth/'.$this->codpes.'.json');
    }

    public function isAdmin(): bool
    {
        return $this->hasPermissionTo('admin') || $this->nivel === 'admin';
    }

    public function permissoes(): HasMany
    {
        return $this->hasMany(UsuarioPermissao::class, 'usuario');
    }
}
