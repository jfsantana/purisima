<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\ProductoRequest;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Productos del evento activo. */
class ProductoController extends AdminController
{
    public function index(): View
    {
        $evento = $this->empresa()->eventoActivo;

        return view('admin.productos.index', [
            'evento' => $evento,
            'hayPuestos' => (bool) $evento?->puestos()->exists(),
            'productos' => $evento?->productos()->with('puesto')->get()
                ->sortBy([['puesto.nombre', 'asc'], ['nombre', 'asc']]) ?? collect(),
        ]);
    }

    public function create(): View|RedirectResponse
    {
        if (! $this->eventoActivo()->puestos()->exists()) {
            return redirect()->route('admin.puestos.create')
                ->with('aviso', 'Crea primero un puesto: cada producto se retira en uno.');
        }

        return $this->formulario(new Producto(['activo' => true]));
    }

    public function store(ProductoRequest $request): RedirectResponse
    {
        $producto = $this->eventoActivo()->productos()->create($request->datos());

        return redirect()->route('admin.productos.index')->with('exito', "Se creó \"{$producto->nombre}\".");
    }

    public function edit(int $producto): View
    {
        return $this->formulario($this->buscar($producto));
    }

    public function update(ProductoRequest $request, int $producto): RedirectResponse
    {
        $this->buscar($producto)->update($request->datos());

        return redirect()->route('admin.productos.index')->with('exito', 'Cambios guardados.');
    }

    public function destroy(int $producto): RedirectResponse
    {
        $producto = $this->buscar($producto);

        if ($producto->ventaItems()->exists()) {
            return back()->with('aviso', "\"{$producto->nombre}\" ya tiene ventas y no se puede eliminar. Puedes desactivarlo.");
        }

        $producto->delete();

        return redirect()->route('admin.productos.index')->with('exito', 'Producto eliminado.');
    }

    private function formulario(Producto $producto): View
    {
        return view('admin.productos.formulario', [
            'evento' => $this->eventoActivo(),
            'puestos' => $this->eventoActivo()->puestos()->orderBy('nombre')->get(),
            'producto' => $producto,
        ]);
    }

    private function buscar(int $id): Producto
    {
        return $this->eventoActivo()->productos()->findOrFail($id);
    }
}
