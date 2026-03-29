<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nome',
    'descricao',
    'categoria',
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
}
