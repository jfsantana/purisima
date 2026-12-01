<?php

namespace App\Support;

use App\Models\Empresa;
use App\Models\Evento;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Builder;

/** Lo que la caja puede vender ahora mismo en una empresa. */
final class CatalogoCaja
{
    /** Productos activos, de puestos activos, del evento indicado. */
    public static function vendibles(Evento $evento): Builder
    {
        return Producto::query()
            ->where('evento_id', $evento->id)
            ->where('activo', true)
            ->whereHas('puesto', fn (Builder $puesto) => $puesto->where('activo', true));
    }

    /**
     * `bloqueo` es `sin_evento`, `vencido` o null (se puede vender).
     *
     * @return array{bloqueo: ?string, evento: ?array, productos: list<array>}
     */
    public static function para(Empresa $empresa): array
    {
        $evento = $empresa->eventoActivo()->first();
        $bloqueo = match (true) {
            ! $evento => 'sin_evento',
            $evento->estaVencido() => 'vencido',
            default => null,
        };

        return [
            'bloqueo' => $bloqueo,
            'evento' => $evento ? ['id' => $evento->id, 'nombre' => $evento->nombre, 'tasa' => $evento->tasa_cambio] : null,
            'productos' => $bloqueo ? [] : self::vendibles($evento)->with('puesto')->get()
                ->sortBy([['puesto.nombre', 'asc'], ['nombre', 'asc']])
                ->map(fn (Producto $producto) => [
                    'id' => $producto->id,
                    'nombre' => $producto->nombre,
                    'puesto' => $producto->puesto->nombre,
                    'precio' => $producto->precio,
                ])
                ->values()
                ->all(),
        ];
    }
}
