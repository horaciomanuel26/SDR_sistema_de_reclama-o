<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Atendimento extends Model
{
    protected $fillable = [
        'duvida_id',
        'admin_id',
        'resposta',
        'observacao',
        'estado',
    ];

    public function duvida(): BelongsTo
    {
        return $this->belongsTo(Duvida::class, 'duvida_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
