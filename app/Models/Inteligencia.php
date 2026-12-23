<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inteligencia extends Model
{
    protected $fillable = [
        'nome',
        'provedor',
        'api_key',
        'senha_seguranca',
        'modelo',
        'prompt_inicial',
        'principal',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'api_key' => 'encrypted',
            'principal' => 'boolean',
            'estado' => 'boolean',
        ];
    }

    // Relação com as dúvidas processadas por esta IA
    public function duvidas(): HasMany
    {
        return $this->hasMany(Duvida::class, 'inteligencia_id');
    }
}