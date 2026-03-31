<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'cliente_id',
    'nome',
    'descricao',
    'endereco',
    'data_inicio',
    'data_fim',
    'status',
])]
class Obra extends Model
{
    use HasFactory;

    protected $table = 'obras';

    /**
     * Get the casts for the model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data_inicio' => 'date',
            'data_fim' => 'date',
        ];
    }

    /**
     * Get the client that owns the worksite.
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Get the budgets linked to the worksite.
     */
    public function orcamentos(): HasMany
    {
        return $this->hasMany(Orcamento::class);
    }

    /**
     * Get the transactions linked to the worksite.
     */
    public function transacoes(): HasMany
    {
        return $this->hasMany(Transacao::class);
    }

    /**
     * Get the financial entries linked to the worksite.
     */
    public function lancamentosFinanceiros(): HasMany
    {
        return $this->hasMany(LancamentoFinanceiro::class);
    }
}
