<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\TermoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Termo extends Model
{
    /** @use HasFactory<TermoFactory> */
    use HasFactory, LogsActivity;

    /** @property string $assunto
     * @property string $categoria
     * @property bool $enviado_sibi
     * @property bool $normalizado
     * @property string|null $observacao
     * @property Carbon|null $open_date
     * @property Carbon|null $update_date
     * @property int $id_usuario
     */
    protected $table = 'termos';

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'assunto',
        'categoria',
        'enviado_sibi',
        'normalizado',
        'observacao',
        'open_date',
        'update_date',
        'id_usuario',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'enviado_sibi' => 'boolean',
            'normalizado' => 'boolean',
            'open_date' => 'datetime',
            'update_date' => 'datetime',
        ];
    }

    /**
     * Configura o logging de atividades para este model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['assunto', 'categoria', 'enviado_sibi', 'normalizado', 'observacao'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            /** @phpstan-ignore property.notFound */
            ->setDescriptionForEvent(fn (string $eventName): string => "Termo {$eventName}: {$this->assunto}");
    }

    /**
     * CDDs vinculados a este termo.
     */
    public function cdds(): HasMany
    {
        // Ordena numericamente via CAST — valores puramente numéricos ficam na ordem certa.
        // Para strings compostas como "342 342.05 (*)", o CAST pega o prefixo numérico (342),
        // mas a ordenação fina entre termos é feita em PHP no TermoService::search().
        return $this->hasMany(Cdd::class, 'termo_id')
            ->orderByRaw('CAST(ncdd AS DECIMAL(20,4)) ASC')
            ->orderBy('ncdd', 'asc');
    }

    /**
     * Remissivas vinculadas a este termo.
     */
    public function remissivas(): HasMany
    {
        return $this->hasMany(Remissiva::class, 'termo_id');
    }

    /**
     * Usuário que criou este termo.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }
}
