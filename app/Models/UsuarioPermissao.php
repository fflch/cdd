<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\UsuarioPermissaoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UsuarioPermissao extends Model
{
    /** @use HasFactory<UsuarioPermissaoFactory> */
    use HasFactory;

    protected $table = 'usuarios_permissoes';

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'usuario',
        'permissao',
    ];

    /**
     * Usuário dono desta permissão.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario');
    }

    /**
     * Acesso concedido por esta permissão.
     */
    public function acesso(): BelongsTo
    {
        return $this->belongsTo(Acesso::class, 'permissao');
    }
}
