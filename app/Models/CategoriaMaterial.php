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
class CategoriaMaterial extends Model
{
    use HasFactory;

    protected $table = 'categorias_materiais';

    /**
     * Get the materials associated with the category.
     */
    public function materiais(): HasMany
    {
        return $this->hasMany(Material::class, 'categoria_material_id');
    }
}
