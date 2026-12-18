<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Municipio extends Model
{
    protected $table = 'municipios';

    protected $fillable = ['estado_id', 'nombre', 'activo'];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class);
    }

    /**
     * El nombre se guarda sin espacios en las orillas.
     */
    protected function nombre(): Attribute
    {
        return Attribute::make(
            set: fn (?string $valor) => $valor === null ? null : trim($valor),
        );
    }
}
