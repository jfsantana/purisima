<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Tarjeta extends Model
{
    protected $primaryKey = 'codigo';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $attributes = [
        'estado' => 'virgen',
    ];

    protected $fillable = [
        'codigo',
        'evento_id',
        'estado',
        'nombre_cliente',
        'activado_por',
        'activado_en',
    ];

    protected $casts = [
        'evento_id' => 'integer',
        'activado_por' => 'integer',
        'activado_en' => 'datetime',
    ];

    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class);
    }

    /**
     * Usuario de caja que activó la tarjeta. No se llama `activadoPor` para que
     * al serializar no sobrescriba la columna `activado_por`.
     */
    public function activador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'activado_por');
    }

    public function ventaItems(): HasMany
    {
        return $this->hasMany(VentaItem::class, 'tarjeta_codigo', 'codigo');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'tarjeta_codigo', 'codigo');
    }

    public function entregas(): HasManyThrough
    {
        return $this->hasManyThrough(EntregaLog::class, VentaItem::class, 'tarjeta_codigo', 'venta_item_id', 'codigo', 'id');
    }
}
