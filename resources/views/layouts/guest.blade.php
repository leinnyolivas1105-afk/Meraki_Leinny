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
    <body class="min-h-screen bg-gradient-to-br from-fuchsia-800 via-fuchsia-600 to-pink-500 text-white">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-10">
            <div class="w-full max-w-md">
                <div class="mb-8 text-center">
                    <a href="/" class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white/10 px-5 py-3 text-xl font-semibold text-white shadow-lg shadow-fuchsia-900/30 backdrop-blur-md">
                        {{ config('app.name', 'Laravel') }}
                    </a>
                </div>

                <div class="rounded-[2rem] bg-white/95 text-slate-900 shadow-2xl shadow-fuchsia-900/20 p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
