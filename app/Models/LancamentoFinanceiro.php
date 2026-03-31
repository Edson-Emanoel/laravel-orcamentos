<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'transacao_id',
    'tipo',
    'descricao',
    'valor',
    'data_lancamento',
    'categoria_financeira_id',
    'cliente_id',
    'obra_id',
    'orcamento_id',
])]
class LancamentoFinanceiro extends Model
{
    use HasFactory;

    protected $table = 'lancamentos_financeiros';

    /**
     * Get the casts for the model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'valor' => 'decimal:2',
            'data_lancamento' => 'date',
        ];
    }

    /**
     * Get the source transaction.
     */
    public function transacao(): BelongsTo
    {
        return $this->belongsTo(Transacao::class);
    }

    /**
     * Get the financial category.
     */
    public function categoriaFinanceira(): BelongsTo
    {
        return $this->belongsTo(CategoriaFinanceira::class, 'categoria_financeira_id');
    }

    /**
     * Get the linked client.
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Get the linked worksite.
     */
    public function obra(): BelongsTo
    {
        return $this->belongsTo(Obra::class);
    }

    /**
     * Get the linked budget.
     */
    public function orcamento(): BelongsTo
    {
        return $this->belongsTo(Orcamento::class);
    }
}
