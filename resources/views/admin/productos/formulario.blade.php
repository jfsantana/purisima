@php $nuevo = ! $producto->exists; @endphp

<x-layouts.app :titulo="$nuevo ? 'Nuevo producto' : 'Editar producto'">
    <x-admin.encabezado :titulo="$nuevo ? 'Nuevo producto' : 'Editar producto'" :subtitulo="$evento->nombre" />

    <form method="POST" action="{{ $nuevo ? route('admin.productos.store') : route('admin.productos.update', $producto) }}" class="panel max-w-2xl space-y-5">
        @csrf
        @unless ($nuevo)
            @method('PUT')
        @endunless

        <x-entrada nombre="nombre" etiqueta="Nombre del producto" :valor="$producto->nombre" placeholder="Ej. Porción de torta" maxlength="255" required />

        <x-campo nombre="puesto_id" etiqueta="Se retira en">
            <select id="puesto_id" name="puesto_id" class="campo" required @error('puesto_id') aria-invalid="true" @enderror>
                <option value="">Elige un puesto…</option>
                @foreach ($puestos as $puesto)
                    <option value="{{ $puesto->id }}" @selected((string) old('puesto_id', $producto->puesto_id) === (string) $puesto->id)>
                        {{ $puesto->nombre }}{{ $puesto->activo ? '' : ' (inactivo)' }}
                    </option>
                @endforeach
            </select>
        </x-campo>

        <x-entrada nombre="precio" etiqueta="Precio ($)" :valor="$producto->precio" inputmode="decimal" placeholder="Ej. 2,50" required />

        <x-interruptor nombre="activo" etiqueta="Disponible para la venta" :marcado="$producto->activo" />

        <x-acciones-formulario :cancelar="route('admin.productos.index')" />
    </form>
</x-layouts.app>
