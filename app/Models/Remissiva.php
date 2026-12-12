<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\RemissivaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Remissiva extends Model
{
    /** @use HasFactory<RemissivaFactory> */
    use HasFactory;

    /** @property string $titulo_remissiva
     * @property int $termo_id
     */
    protected $table = 'remissivas';

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'titulo_remissiva',
        'termo_id',
    ];

    /**
     * Appends para incluir o accessor termo na serialização JSON.
     *
     * @var list<string>
     */
    protected $appends = [
        'termo',
    ];

    /**
     * Alias para compatibilidade com views legadas.
     * Retorna o título da remissiva como string.
     */
    public function getTermoAttribute(): string
    {
        /** @phpstan-ignore property.notFound */
        return $this->titulo_remissiva;
    }

    /**
     * Termo ao qual esta remissiva está vinculada.
     */
    public function termoRelacionado(): BelongsTo
    {
        return $this->belongsTo(Termo::class, 'termo_id');
    }
}
