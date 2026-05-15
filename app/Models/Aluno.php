<?php

namespace App\Models;

use Database\Factories\AlunoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aluno extends Model
{
    /** @use HasFactory<AlunoFactory> */
    use HasFactory;

    protected $fillable = [
        'turma_id',
        'nome',
    ];

    /**
     * @return BelongsTo<Turma, $this>
     */
    public function turma(): BelongsTo
    {
        return $this->belongsTo(Turma::class);
    }

    /**
     * @return HasMany<Prova, $this>
     */
    public function provas(): HasMany
    {
        return $this->hasMany(Prova::class);
    }
}
