<?php

namespace App\Http\Controllers;

use App\Support\Marca;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PuestoController extends Controller
{
    public function index(Request $request): View
    {
        $usuario = $request->user();
        $evento = Marca::actual($request)->evento;

        // Solo cuenta el puesto si pertenece al evento activo de la empresa del usuario.
        $puesto = $evento && $usuario->puesto_id
            ? $evento->puestos()->whereKey($usuario->puesto_id)->where('activo', true)->first()
            : null;

        return view('puesto.index', compact('usuario', 'evento', 'puesto'));
    }
}
