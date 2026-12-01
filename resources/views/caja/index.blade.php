<x-layouts.app titulo="Caja">
    <section class="rounded-2xl bg-marca p-5 text-marca-contraste shadow-sm">
        <h1 class="text-2xl font-extrabold">Caja</h1>
        <p class="font-semibold">Venta, activación y recarga de tarjetas.</p>
    </section>

    <x-tarjeta-evento :evento="$evento" />

    <section class="panel flex flex-col items-center py-10 text-center">
        <span class="flex size-16 items-center justify-center rounded-2xl bg-stone-100 text-stone-700">
            <x-icono nombre="caja" class="size-8" />
        </span>
        <h2 class="mt-4 text-xl font-extrabold">El punto de venta está en preparación</h2>
        <p class="mt-1 max-w-sm font-semibold text-stone-600">Pronto podrás cobrar y activar tarjetas desde esta pantalla.</p>
    </section>
</x-layouts.app>
