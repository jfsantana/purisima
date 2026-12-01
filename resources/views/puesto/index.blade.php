<x-layouts.app titulo="Despacho">
    <section class="rounded-2xl bg-marca p-5 text-marca-contraste shadow-sm">
        <p class="text-sm font-bold">Despacho</p>
        <h1 class="text-2xl font-extrabold wrap-break-word">{{ $puesto?->nombre ?? 'Sin puesto asignado' }}</h1>
        @if ($puesto?->ubicacion)
            <p class="font-semibold">{{ $puesto->ubicacion }}</p>
        @endif
    </section>

    <x-tarjeta-evento :evento="$evento" />

    @unless ($puesto)
        <section class="panel border-2 border-amber-500 bg-amber-100 font-bold text-amber-950">
            @if ($usuario->rol === 'puesto')
                No tienes un puesto asignado en el evento activo. Avisa al administrador.
            @else
                Tu usuario no tiene un puesto asignado. Los voluntarios verán aquí el nombre de su puesto.
            @endif
        </section>
    @endunless

    <section class="panel flex flex-col items-center py-10 text-center">
        <span class="flex size-16 items-center justify-center rounded-2xl bg-stone-100 text-stone-700">
            <x-icono nombre="qr" class="size-8" />
        </span>
        <h2 class="mt-4 text-xl font-extrabold">El escáner está en preparación</h2>
        <p class="mt-1 max-w-sm font-semibold text-stone-600">Pronto podrás leer tarjetas y registrar entregas desde esta pantalla.</p>
    </section>
</x-layouts.app>
