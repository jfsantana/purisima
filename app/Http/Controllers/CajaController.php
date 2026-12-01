<?php

namespace App\Http\Controllers;

use App\Support\Marca;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CajaController extends Controller
{
    public function index(Request $request): View
    {
        return view('caja.index', [
            'usuario' => $request->user(),
            'evento' => Marca::actual($request)->evento,
        ]);
    }
}
