<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnaliseIa extends Model
{
    protected $table = 'analises_ia';

    protected $fillable = [
        'duvida_id',
        'categoria_id',
        'prioridade',
        'resumo',
        'justificativa',
        'confianca',
        'modelo_ia',
        'estado_analise',
        'resposta_bruta',
    ];

    protected function casts(): array
    {
        return [
            'confianca' => 'decimal:2',
            'resposta_bruta' => 'array',
        ];
    }

    public function duvida(): BelongsTo
    {
        return $this->belongsTo(Duvida::class, 'duvida_id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}
