<x-app-layout>
    <x-slot name="title">Panel de Control</x-slot>

    <div class="grid gap-6 lg:grid-cols-1">
        <div class="bg-gradient-to-br from-fuchsia-600 via-fuchsia-500 to-pink-500 text-white rounded-[2rem] shadow-[0px_40px_80px_rgba(168,85,247,0.25)] overflow-hidden">
            <div class="p-8 sm:p-10">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm uppercase tracking-[0.25em] text-fuchsia-200">Bienvenido</p>
                        <h1 class="mt-4 text-4xl font-semibold">{{ auth()->user()->name }}</h1>
                    </div>
                    <div class="h-20 w-20 rounded-3xl bg-white/15 backdrop-blur flex items-center justify-center text-2xl font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>

                <p class="mt-6 text-fuchsia-100 max-w-xl leading-7">
                    Aquí puedes administrar clientes, promociones y usuarios.
                </p>

                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    <a href="{{ route('clients.index') }}" class="rounded-3xl bg-white/15 border border-white/20 px-5 py-4 hover:bg-white/25 transition">
                        <p class="text-sm uppercase tracking-[0.2em] text-fuchsia-100">Clientes</p>
                        <p class="mt-2 text-lg font-semibold">Gestiona clientes</p>
                    </a>
                    <a href="{{ route('promotions.index') }}" class="rounded-3xl bg-white/15 border border-white/20 px-5 py-4 hover:bg-white/25 transition">
                        <p class="text-sm uppercase tracking-[0.2em] text-fuchsia-100">Promociones</p>
                        <p class="mt-2 text-lg font-semibold">Ver ofertas</p>
                    </a>
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('users.index') }}" class="rounded-3xl bg-white/15 border border-white/20 px-5 py-4 hover:bg-white/25 transition sm:col-span-2">
                            <p class="text-sm uppercase tracking-[0.2em] text-fuchsia-100">Usuarios</p>
                            <p class="mt-2 text-lg font-semibold">Administración de empleados</p>
                        </a>
                    @endif
                </div>
            </div>
            <div class="relative h-36 bg-[radial-gradient(circle_at_top_right,_rgba(255,255,255,0.18),_transparent_45%)]"></div>
        </div>

        @if(auth()->user()->role !== 'admin')
        <div class="space-y-6">
            <div class="rounded-[2rem] bg-white shadow-[0px_24px_60px_rgba(15,23,42,0.06)] p-6">
                <p class="text-xs uppercase tracking-[0.3em] text-fuchsia-500">Resumen rápido</p>
                <h2 class="mt-4 text-2xl font-semibold text-slate-900">Acciones rápidas</h2>
                <p class="mt-3 text-slate-600">Accede rápidamente a los módulos que necesitas según tu rol actual y gestiona la información con facilidad.</p>
                <div class="mt-6 grid gap-3">
                    <a href="{{ route('clients.index') }}" class="block rounded-3xl border border-fuchsia-100 bg-fuchsia-50 px-4 py-3 text-fuchsia-700 hover:bg-fuchsia-100">Ver tabla de clientes</a>
                    <a href="{{ route('promotions.index') }}" class="block rounded-3xl border border-fuchsia-100 bg-fuchsia-50 px-4 py-3 text-fuchsia-700 hover:bg-fuchsia-100">Explorar promociones</a>
                </div>
            </div>
        </div>
        @endif

    </div>
</x-app-layout>
