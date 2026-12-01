<x-layouts.app titulo="Panel">
    <section class="rounded-2xl bg-marca p-5 text-marca-contraste shadow-sm">
        <h1 class="text-2xl font-extrabold">Panel de administración</h1>
        <p class="font-semibold">Aquí organizas tu evento y revisarás el cierre.</p>
    </section>

    @if (! $empresa)
        <x-vacio icono="iglesia" titulo="Elige una iglesia">
            <p>Selecciona cuál vas a administrar para ver sus eventos y su equipo.</p>
            <a href="{{ route('admin.empresas.index') }}" class="btn btn-primario">Ver iglesias</a>
        </x-vacio>
    @else
        <x-tarjeta-evento :evento="$evento" />

        <ul class="grid gap-3 sm:grid-cols-2">
            @foreach ([
                ['iglesia', 'Mi iglesia', 'Nombre, logo, colores y frase de las tarjetas.', route('admin.empresas.edit', $empresa), null],
                ['evento', 'Eventos', 'Crea actividades y marca la activa.', route('admin.eventos.index'), $totales['eventos']],
                ['puesto', 'Puestos', 'Puntos de entrega del evento activo.', route('admin.puestos.index'), $totales['puestos']],
                ['producto', 'Productos', 'Precios y puesto donde se retiran.', route('admin.productos.index'), $totales['productos']],
                ['equipo', 'Equipo', 'Voluntarios, roles y claves de acceso.', route('admin.usuarios.index'), $totales['usuarios']],
                ['qr', 'Tarjetas QR', 'Genera e imprime lotes de tarjetas.', null, null],
                ['panel', 'Cierre de caja', 'Ventas, pagos y entregas del día.', null, null],
            ] as [$icono, $modulo, $detalle, $enlace, $total])
                <li class="flex">
                    <{{ $enlace ? 'a' : 'div' }} @if ($enlace) href="{{ $enlace }}" @endif @class(['panel flex w-full items-start gap-4', 'transition hover:border-stone-400 active:scale-[.99]' => $enlace])>
                        <span @class(['flex size-12 shrink-0 items-center justify-center rounded-2xl', 'bg-acento text-acento-contraste' => $enlace, 'bg-stone-100 text-stone-600' => ! $enlace])>
                            <x-icono :nombre="$icono" class="size-6" />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block font-extrabold">{{ $modulo }}</span>
                            <span class="block text-sm font-semibold text-stone-600">{{ $detalle }}</span>
                            @unless ($enlace)
                                <span class="mt-2 inline-block rounded-full bg-amber-100 px-3 py-1 text-xs font-extrabold text-amber-950">Próximamente</span>
                            @endunless
                        </span>
                        @if ($total !== null)
                            <span class="text-2xl font-extrabold">{{ $total }}</span>
                        @endif
                    </{{ $enlace ? 'a' : 'div' }}>
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.app>
