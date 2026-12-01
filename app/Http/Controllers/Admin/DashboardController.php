<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\EmpresaDeTrabajo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $empresa = EmpresaDeTrabajo::para($request);
        $evento = $empresa?->eventoActivo;

        return view('admin.dashboard', [
            'empresa' => $empresa,
            'evento' => $evento,
            'totales' => [
                'eventos' => $empresa?->eventos()->count() ?? 0,
                'puestos' => $evento?->puestos()->count() ?? 0,
                'productos' => $evento?->productos()->count() ?? 0,
                'usuarios' => $empresa?->usuarios()->count() ?? 0,
            ],
        ]);
    }
}
