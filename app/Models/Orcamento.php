<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'servico_id',
    'material_id',
])]
class Orcamento extends Model
{
    use HasFactory;

    /**
     * Get the material linked to the budget entry.
     */
    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    /**
     * Get the service linked to the budget entry.
     */
    public function servico(): BelongsTo
    {
        return $this->belongsTo(Servico::class);
    }
}
