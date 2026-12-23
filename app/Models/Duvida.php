<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Duvida extends Model
{
    protected $table = 'duvidas';

    protected $fillable = [
        'usuario_id',
        'categoria_id',
        'inteligencia_id',
        'texto',
        'prioridade',
        'resumo',
        'justificativa',
        'confianca',
        'modelo_ia',
        'estado_analise',
        'resposta_ia',
        'resposta_bruta',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'confianca' => 'decimal:2',
            'resposta_bruta' => 'array',
        ];
    }

    // Utilizador que enviou a dúvida
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    // Categoria identificada pela IA
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    // Inteligência artificial utilizada
    public function inteligencia(): BelongsTo
    {
        return $this->belongsTo(Inteligencia::class, 'inteligencia_id');
    }

    // Atendimentos realizados pelos administradores
    public function atendimentos(): HasMany
    {
        return $this->hasMany(Atendimento::class, 'duvida_id');
    }
}