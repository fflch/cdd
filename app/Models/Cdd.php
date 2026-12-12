<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\CddFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cdd extends Model
{
    /** @use HasFactory<CddFactory> */
    use HasFactory;

    /** @property string $ncdd
     * @property int $termo_id
     */
    protected $table = 'cdds';

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'ncdd',
        'termo_id',
    ];

    /**
     * Termo ao qual este CDD pertence.
     */
    public function termo(): BelongsTo
    {
        return $this->belongsTo(Termo::class, 'termo_id');
    }
}
