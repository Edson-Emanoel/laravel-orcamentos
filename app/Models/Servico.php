<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nome',
    'descricao',
    'categoria_servico_id',
    'unidade_cobranca',
    'preco_sugerido',
    'ativo',
])]
class Servico extends Model
{
    use HasFactory;

    protected $table = 'servicos';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'preco_sugerido' => 'decimal:2',
            'ativo' => 'boolean',
        ];
    }

    /**
     * Get the category for the service.
     */
    public function categoriaServico(): BelongsTo
    {
        return $this->belongsTo(CategoriaServico::class, 'categoria_servico_id');
    }

    /**
     * Get the budgets linked to the service.
     */
    public function orcamentos(): HasMany
    {
        return $this->hasMany(Orcamento::class);
    }
}
