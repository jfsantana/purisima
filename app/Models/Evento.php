<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Evento extends Model
{
    protected $fillable = [
        'empresa_id',
        'nombre',
        'fecha_evento',
        'tasa_cambio',
        'activo',
    ];

    protected $casts = [
        'empresa_id' => 'integer',
        'fecha_evento' => 'date',
        'tasa_cambio' => 'decimal:2',
        'activo' => 'boolean',
    ];

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }

    public function puestos(): HasMany
    {
        return $this->hasMany(Puesto::class);
    }

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class);
    }

    public function tarjetas(): HasMany
    {
        return $this->hasMany(Tarjeta::class);
    }

    public function ventaItems(): HasManyThrough
    {
        return $this->hasManyThrough(VentaItem::class, Tarjeta::class, 'evento_id', 'tarjeta_codigo', 'id', 'codigo');
    }

    public function pagos(): HasManyThrough
    {
        return $this->hasManyThrough(Pago::class, Tarjeta::class, 'evento_id', 'tarjeta_codigo', 'id', 'codigo');
    }
}
