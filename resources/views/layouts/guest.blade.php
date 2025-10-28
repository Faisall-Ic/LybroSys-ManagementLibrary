<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LibroSys') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-[url(/public/storage/img/bg.jpg)] bg-blend-darken bg-cover">
        <!-- Redesigned guest layout with minimalist white-mode aesthetic -->
        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-5">
            

            <!-- Auth Card -->
            <div class="max-w-10xl">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
