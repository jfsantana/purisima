<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    protected $fillable = [
        'tarjeta_codigo',
        'usuario_id',
        'monto',
        'metodo_pago',
        'referencia',
    ];

    protected $casts = [
        'usuario_id' => 'integer',
        'monto' => 'decimal:2',
    ];

    public function tarjeta(): BelongsTo
    {
        return $this->belongsTo(Tarjeta::class, 'tarjeta_codigo', 'codigo');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
