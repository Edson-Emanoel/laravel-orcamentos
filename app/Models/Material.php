<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nome',
    'categoria',
    'unidade',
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
}
