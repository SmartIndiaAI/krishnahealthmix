<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Krishna Health Mix') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body { font-family: 'Outfit', sans-serif; }
            .bg-krishna-green { background-color: #154c2a; }
            .text-krishna-green { color: #154c2a; }
            .bg-krishna-light { background-color: #fbf9f4; }
        </style>
    </head>
    <body class="antialiased bg-krishna-light text-gray-900">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div>
                <a href="/" class="flex flex-col items-center">
                    <span class="text-krishna-green font-black text-4xl tracking-tighter">KRISHNA</span>
                    <span class="text-gray-400 text-[10px] font-black uppercase tracking-[0.3em] mt-1">Health Mix</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-10 px-10 py-12 bg-white shadow-2xl shadow-green-900/10 overflow-hidden sm:rounded-[40px] border border-gray-100">
                {{ $slot }}
            </div>
            
            <div class="mt-8 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest opacity-50">
                &copy; 2026 Krishna Health Mix Wellness Systems
            </div>
        </div>
    </body>
</html>
