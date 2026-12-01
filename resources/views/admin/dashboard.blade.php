<x-layouts.app titulo="Panel">
    <section class="rounded-2xl bg-marca p-5 text-marca-contraste shadow-sm">
        <h1 class="text-2xl font-extrabold">Panel de administración</h1>
        <p class="font-semibold">Aquí organizarás tu evento y revisarás el cierre.</p>
    </section>

    <x-tarjeta-evento :evento="$evento" />

    <ul class="grid gap-3 sm:grid-cols-2">
        @foreach ([
            ['evento', 'Eventos y puestos', 'Crea actividades y organiza los puntos de entrega.'],
            ['equipo', 'Productos y equipo', 'Precios, voluntarios y sus accesos.'],
            ['qr', 'Tarjetas QR', 'Genera e imprime lotes de tarjetas.'],
            ['panel', 'Cierre de caja', 'Ventas, pagos y entregas del día.'],
        ] as [$icono, $modulo, $detalle])
            <li class="panel flex items-start gap-4">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-stone-100 text-stone-700">
                    <x-icono :nombre="$icono" class="size-6" />
                </span>
                <div>
                    <h2 class="font-extrabold">{{ $modulo }}</h2>
                    <p class="text-sm font-semibold text-stone-600">{{ $detalle }}</p>
                    <p class="mt-2 inline-block rounded-full bg-amber-100 px-3 py-1 text-xs font-extrabold text-amber-950">Próximamente</p>
                </div>
            </li>
        @endforeach
    </ul>
</x-layouts.app>
