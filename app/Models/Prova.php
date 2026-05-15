<?php

namespace App\Models;

use Database\Factories\ProvaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prova extends Model
{
    /** @use HasFactory<ProvaFactory> */
    use HasFactory;

    protected $fillable = [
        'aluno_id',
        'data',
        'nota_adicional',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data' => 'date',
            'nota_adicional' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Aluno, $this>
     */
    public function aluno(): BelongsTo
    {
        return $this->belongsTo(Aluno::class);
    }
}
