<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoricoChamado extends Model
{
    use HasFactory;

    protected $fillable = [
        'chamado_id',
        'acao',
        'descricao',
        'tecnico',
        'departamento_origem',
        'departamento_destino',
        'status_origem',
        'status_destino',
    ];

    public function chamado(): BelongsTo
    {
        return $this->belongsTo(Chamado::class);
    }
}
