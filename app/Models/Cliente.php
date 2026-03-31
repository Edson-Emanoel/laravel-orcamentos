<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nome',
    'telefone',
    'descricao',
])]
class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    /**
     * Get the budgets for the client.
     */
    public function orcamentos(): HasMany
    {
        return $this->hasMany(Orcamento::class);
    }

    /**
     * Get the worksites for the client.
     */
    public function obras(): HasMany
    {
        return $this->hasMany(Obra::class);
    }

    /**
     * Get the transactions for the client.
     */
    public function transacoes(): HasMany
    {
        return $this->hasMany(Transacao::class);
    }

    /**
     * Get the financial entries for the client.
     */
    public function lancamentosFinanceiros(): HasMany
    {
        return $this->hasMany(LancamentoFinanceiro::class);
    }
}
