<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-fuchsia-600 text-white">
        <div class="relative min-h-screen flex items-center justify-center px-4 py-10">
            <div class="w-full max-w-md rounded-[2rem] border border-white/10 bg-white/10 shadow-2xl shadow-slate-950/40 backdrop-blur-xl p-8 text-center">
                <div class="mb-8">
                    <h1 class="text-4xl font-semibold text-white">Meraki Lovers</h1>
                </div>

                <div class="flex flex-col gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center rounded-full bg-white px-7 py-3 text-sm font-semibold text-fuchsia-900 transition hover:bg-white/90">Ir al Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full bg-white px-7 py-3 text-sm font-semibold text-fuchsia-900 transition hover:bg-white/90">Iniciar sesión</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full border border-white/30 bg-white/10 px-7 py-3 text-sm font-semibold text-white transition hover:bg-white/20">Registrarse</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </body>
</html>
