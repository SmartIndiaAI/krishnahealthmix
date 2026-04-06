<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Admin Dashboard | Krishna Health Mix</title>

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
    <body class="antialiased bg-gray-50 text-gray-800">
        <div class="flex h-screen overflow-hidden">
            <!-- Sidebar -->
            <aside class="w-64 bg-gray-900 text-white flex flex-col hidden md:flex">
                <div class="p-8 border-b border-white/5">
                    <a href="/" class="flex flex-col">
                        <span class="text-white font-black text-2xl tracking-tighter">KRISHNA</span>
                        <span class="text-green-400 text-[10px] font-black uppercase tracking-[0.3em]">Health Control Hub</span>
                    </a>
                </div>
                
                <nav class="flex-1 p-6 space-y-4">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-krishna-green text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }} transition">
                        <span>📊</span> <span class="font-bold">Intelligence Hub</span>
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="flex items-center space-x-3 p-3 rounded-xl {{ request()->routeIs('admin.products.*') ? 'bg-krishna-green text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }} transition">
                        <span>📦</span> <span class="font-bold">Asset Inventory</span>
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center space-x-3 p-3 rounded-xl {{ request()->routeIs('admin.orders.*') ? 'bg-krishna-green text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }} transition">
                        <span>🛒</span> <span class="font-bold">Transaction Logs</span>
                    </a>
                    <a href="{{ route('admin.contacts.index') }}" class="flex items-center space-x-3 p-3 rounded-xl {{ request()->routeIs('admin.contacts.*') ? 'bg-krishna-green text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }} transition">
                        <span>📬</span> <span class="font-bold">Consumer Inquiries</span>
                    </a>
                    <a href="{{ route('admin.settings.index') }}" class="flex items-center space-x-3 p-3 rounded-xl {{ request()->routeIs('admin.settings.*') ? 'bg-krishna-green text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }} transition">
                        <span>⚙️</span> <span class="font-bold">Gateway & Mail</span>
                    </a>
                </nav>
                
                <div class="p-6 border-t border-white/5">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center space-x-3 p-3 rounded-xl text-red-400 hover:bg-red-500/10 transition">
                            <span>🔓</span> <span class="font-bold">Secure Exit</span>
                        </button>
                    </form>
                </div>
            </aside>
            
            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50">
                <header class="bg-white border-b border-gray-100 p-6 flex justify-between items-center sticky top-0 z-10">
                    <h1 class="text-xl font-black text-gray-900 uppercase tracking-widest">
                        @yield('title', 'Administrative Overview')
                    </h1>
                    <div class="flex items-center space-x-4">
                        <span class="text-xs font-black text-gray-400 uppercase tracking-widest">Operator:</span>
                        <span class="bg-krishna-light text-krishna-green px-4 py-1.5 rounded-full text-xs font-black border border-green-100">{{ Auth::guard('admin')->user()->name }}</span>
                    </div>
                </header>
                
                <div class="p-10">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
