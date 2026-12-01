<?php

namespace App\Support;

use App\Models\User;

/**
 * Opciones de navegación que ve cada rol. Es solo presentación:
 * el acceso real lo controla el middleware `rol` en routes/web.php.
 */
final class Menu
{
    /** @return list<array{texto: string, ruta: string, icono: string}> */
    public static function para(User $usuario): array
    {
        $panel = ['texto' => 'Panel', 'ruta' => 'admin.dashboard', 'icono' => 'panel'];
        $caja = ['texto' => 'Caja', 'ruta' => 'caja.index', 'icono' => 'caja'];
        $puesto = ['texto' => 'Despacho', 'ruta' => 'puesto.index', 'icono' => 'puesto'];

        return match ($usuario->rol) {
            'superadmin' => [$panel],
            'admin' => [$panel, $caja, $puesto],
            'caja' => [$caja],
            'puesto' => [$puesto],
        };
    }
}
