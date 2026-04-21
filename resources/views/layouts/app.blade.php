<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            <div class="w-64 bg-fuchsia-600 text-white fixed h-full rounded-r-lg">
                <div class="p-4">
                    <h1 class="text-2xl font-bold">
                        @if(auth()->user()->role === 'employee')
                            Catálogo de Trabajador
                        @elseif(request()->routeIs('dashboard'))
                            Catálogo de Administración
                        @elseif(request()->routeIs('clients.*'))
                            Catálogo de Clientes
                        @elseif(request()->routeIs('promotions.*'))
                            Catálogo de Promociones
                        @elseif(request()->routeIs('users.*'))
                            Catálogo de Usuarios
                        @else
                            Catálogo General
                        @endif
                    </h1>
                </div>
                <nav class="mt-8">
                    <a href="{{ route('dashboard') }}" class="block py-2 px-4 rounded {{ request()->routeIs('dashboard') ? 'bg-fuchsia-700' : 'hover:bg-fuchsia-700' }}">Dashboard</a>
                    <a href="{{ route('clients.index') }}" class="block py-2 px-4 rounded {{ request()->routeIs('clients.*') ? 'bg-fuchsia-700' : 'hover:bg-fuchsia-700' }}">Clientes</a>
                    <a href="{{ route('promotions.index') }}" class="block py-2 px-4 rounded {{ request()->routeIs('promotions.*') ? 'bg-fuchsia-700' : 'hover:bg-fuchsia-700' }}">Promociones</a>
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('users.index') }}" class="block py-2 px-4 rounded {{ request()->routeIs('users.*') ? 'bg-fuchsia-700' : 'hover:bg-fuchsia-700' }}">Usuarios</a>
                        <a href="#" class="block py-2 px-4 rounded hover:bg-fuchsia-700"><i class="fas fa-cog"></i> Configuración</a>
                    @endif
                </nav>
                <div class="absolute bottom-0 w-full p-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left py-2 px-4 rounded hover:bg-fuchsia-700">Logout</button>
                    </form>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 ml-64">
                <!-- Top Bar with Search -->
                <div class="bg-white shadow p-4 rounded-b-lg">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-semibold">{{ $title ?? 'Dashboard' }}</h2>
                        <input type="text" placeholder="Buscar..." class="border rounded px-4 py-2 w-64">
                    </div>
                </div>

                <!-- Page Content -->
                <main class="p-6">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
