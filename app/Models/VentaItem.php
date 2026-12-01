<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VentaItem extends Model
{
    protected $attributes = [
        'cantidad_retirada' => 0,
    ];

    protected $fillable = [
        'tarjeta_codigo',
        'producto_id',
        'cantidad_comprada',
        'cantidad_retirada',
        'precio_unitario',
    ];

    protected $casts = [
        'producto_id' => 'integer',
        'cantidad_comprada' => 'integer',
        'cantidad_retirada' => 'integer',
        'precio_unitario' => 'decimal:2',
    ];

    public function tarjeta(): BelongsTo
    {
        return $this->belongsTo(Tarjeta::class, 'tarjeta_codigo', 'codigo');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function entregas(): HasMany
    {
        return $this->hasMany(EntregaLog::class);
    }
}
