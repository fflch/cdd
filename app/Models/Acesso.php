<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\AcessoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Acesso extends Model
{
    /** @use HasFactory<AcessoFactory> */
    use HasFactory;

    protected $table = 'acessos';

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nome',
        'chave',
        'grupo',
        'pagina',
    ];

    /**
     * Grupo de acesso ao qual este acesso pertence.
     */
    public function grupoAcesso(): BelongsTo
    {
        return $this->belongsTo(GrupoAcesso::class, 'grupo');
    }
}
