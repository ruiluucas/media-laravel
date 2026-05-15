<?php

namespace App\Models;

use Database\Factories\ProvaFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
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
        'nota_recuperacao',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'date',
            'nota_adicional' => 'decimal:2',
            'nota_recuperacao' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Aluno, $this>
     */
    public function aluno(): BelongsTo
    {
        return $this->belongsTo(Aluno::class);
    }

    public function precisaRecuperacao(): bool
    {
        return in_array($this->conceito, ['C', 'D'], true);
    }

    protected function conceito(): Attribute
    {
        return Attribute::get(function (): string {
            $nota = (float) $this->nota_adicional;

            return match (true) {
                $nota > 9 => 'A',
                $nota > 7 => 'B',
                $nota > 4 => 'C',
                default => 'D',
            };
        });
    }

    protected function descricao(): Attribute
    {
        return Attribute::get(function (): string {
            return match ($this->conceito) {
                'A' => 'Aprovado com Louvor',
                'B' => 'Aluno Aprovado',
                'C' => 'Recuperação, sua chance de passar',
                default => 'Poxa vida, vamos tentar novamente ano que vem',
            };
        });
    }

    protected function totalComRecuperacao(): Attribute
    {
        return Attribute::get(function (): ?float {
            if ($this->nota_recuperacao === null) {
                return null;
            }

            return (float) $this->nota_adicional + (float) $this->nota_recuperacao;
        });
    }

    protected function aprovadoNaRecuperacao(): Attribute
    {
        return Attribute::get(function (): ?bool {
            if ($this->total_com_recuperacao === null) {
                return null;
            }

            return $this->total_com_recuperacao >= 10;
        });
    }
}
