<x-layouts.app titulo="Productos">
    <x-admin.encabezado titulo="Productos" :subtitulo="$evento?->nombre">
        @if ($hayPuestos)
            <x-boton-nuevo :href="route('admin.productos.create')">Nuevo producto</x-boton-nuevo>
        @endif
    </x-admin.encabezado>

    @if (! $evento)
        <x-sin-evento />
    @elseif (! $hayPuestos)
        <x-vacio icono="puesto" titulo="Primero crea un puesto">
            <p>Cada producto se retira en un puesto.</p>
            <a href="{{ route('admin.puestos.create') }}" class="btn btn-primario">Crear puesto</a>
        </x-vacio>
    @elseif ($productos->isEmpty())
        <x-vacio icono="producto" titulo="Este evento no tiene productos">
            <p>Agrega lo que se venderá en la caja.</p>
        </x-vacio>
    @else
        <table class="tabla">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Se retira en</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productos as $producto)
                    <tr>
                        <td class="tabla-titulo">{{ $producto->nombre }}</td>
                        <td data-label="Se retira en"><span>{{ $producto->puesto->nombre }}</span></td>
                        <td data-label="Precio"><span class="text-lg font-extrabold whitespace-nowrap">$ {{ number_format((float) $producto->precio, 2, ',', '.') }}</span></td>
                        <td data-label="Estado"><x-estado :activo="$producto->activo" /></td>
                        <td class="tabla-acciones">
                            <div class="acciones">
                                <x-boton-editar :href="route('admin.productos.edit', $producto)" :nombre="$producto->nombre" />
                                <x-boton-eliminar :accion="route('admin.productos.destroy', $producto)" :nombre="$producto->nombre" />
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</x-layouts.app>
