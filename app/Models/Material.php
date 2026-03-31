<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nome',
    'categoria_material_id',
    'unidade_medida',
    'quantidade',
    'preco_referencia',
    'ativo',
])]
class Material extends Model
{
    use HasFactory;

    protected $table = 'materiais';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantidade' => 'decimal:2',
            'preco_referencia' => 'decimal:2',
            'ativo' => 'boolean',
        ];
    }

    /**
     * Get the category for the material.
     */
    public function categoriaMaterial(): BelongsTo
    {
        return $this->belongsTo(CategoriaMaterial::class, 'categoria_material_id');
    }

    /**
     * Get the budgets linked to the material.
     */
    public function orcamentos(): HasMany
    {
        return $this->hasMany(Orcamento::class);
    }
}
