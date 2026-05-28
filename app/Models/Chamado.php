<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chamado extends Model
{
    use HasFactory;

    public const STATUS_AGUARDANDO = 'aguardando';
    public const STATUS_EM_ATENDIMENTO = 'em_atendimento';
    public const STATUS_FINALIZADO = 'finalizado';
    public const STATUS_ARQUIVADO = 'arquivado';

    public const DEPARTAMENTOS = [
        'Infraestrutura',
        'Suporte',
        'Desenvolvimento',
        'Superintendencia',
    ];

    protected $fillable = [
        'nome',
        'telefone',
        'setor_usuario',
        'departamento',
        'descricao',
        'status',
        'tecnico',
        'finalizado_em',
        'arquivado_em',
    ];

    protected function casts(): array
    {
        return [
            'finalizado_em' => 'datetime',
            'arquivado_em' => 'datetime',
        ];
    }

    public function historicos(): HasMany
    {
        return $this->hasMany(HistoricoChamado::class);
    }

    public function mensagens(): HasMany
    {
        return $this->hasMany(MensagemChamado::class);
    }

    public function scopeAtivos($query)
    {
        return $query->where('status', '!=', self::STATUS_ARQUIVADO);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_AGUARDANDO => 'Aguardando',
            self::STATUS_EM_ATENDIMENTO => 'Em atendimento',
            self::STATUS_FINALIZADO => 'Finalizado',
            self::STATUS_ARQUIVADO => 'Arquivado',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_AGUARDANDO => 'warning',
            self::STATUS_EM_ATENDIMENTO => 'primary',
            self::STATUS_FINALIZADO => 'success',
            self::STATUS_ARQUIVADO => 'secondary',
            default => 'light',
        };
    }
}
