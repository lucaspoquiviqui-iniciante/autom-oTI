<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MensagemChamado extends Model
{
    use HasFactory;

    protected $fillable = [
        'chamado_id',
        'autor_tipo',
        'autor_nome',
        'mensagem',
    ];

    public function chamado(): BelongsTo
    {
        return $this->belongsTo(Chamado::class);
    }
}
