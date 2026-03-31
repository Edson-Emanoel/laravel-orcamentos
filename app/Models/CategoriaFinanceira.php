<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nome',
    'descricao',
])]
class CategoriaFinanceira extends Model
{
    use HasFactory;

    protected $table = 'categorias_financeiras';

    /**
     * Get the transactions linked to the financial category.
     */
    public function transacoes(): HasMany
    {
        return $this->hasMany(Transacao::class, 'categoria_financeira_id');
    }

    /**
     * Get the financial entries linked to the category.
     */
    public function lancamentosFinanceiros(): HasMany
    {
        return $this->hasMany(LancamentoFinanceiro::class, 'categoria_financeira_id');
    }
}
