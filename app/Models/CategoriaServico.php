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
class CategoriaServico extends Model
{
    use HasFactory;

    protected $table = 'categorias_servicos';

    /**
     * Get the services associated with the category.
     */
    public function servicos(): HasMany
    {
        return $this->hasMany(Servico::class, 'categoria_servico_id');
    }
}
