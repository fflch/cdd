<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\GrupoAcessoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GrupoAcesso extends Model
{
    /** @use HasFactory<GrupoAcessoFactory> */
    use HasFactory;

    protected $table = 'grupo_acessos';

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nome',
    ];

    /**
     * Acessos vinculados a este grupo.
     */
    public function acessos(): HasMany
    {
        return $this->hasMany(Acesso::class, 'grupo');
    }
}
