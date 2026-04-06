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
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body { font-family: 'Outfit', sans-serif; }
            .bg-krishna-green { background-color: #154c2a; }
            .text-krishna-green { color: #154c2a; }
            .border-krishna-green { border-color: #154c2a; }
            .bg-krishna-light { background-color: #fbf9f4; }
        </style>
    </head>
    <body class="antialiased bg-krishna-light text-gray-800">
        <!-- Navbar -->
        <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 py-4 border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('home') }}" class="flex items-center">
                            <span class="text-krishna-green font-bold text-2xl tracking-tighter">KRISHNA</span>
                            <span class="ml-1 text-gray-500 text-xs font-semibold uppercase tracking-widest block">Health Mix</span>
                        </a>
                    </div>

                    <!-- Navigation Links (Desktop) -->
                    <div class="hidden md:flex space-x-10 items-center">
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-krishna-green font-bold' : 'text-gray-600 font-medium' }} hover:text-green-700 transition">Home</a>
                        <a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') ? 'text-krishna-green font-bold' : 'text-gray-600 font-medium' }} hover:text-krishna-green transition">Shop</a>
                        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-krishna-green font-bold' : 'text-gray-600 font-medium' }} hover:text-krishna-green transition">About</a>
                        <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-krishna-green font-bold' : 'text-gray-600 font-medium' }} hover:text-krishna-green transition">Contact</a>
                    </div>

                    <!-- Icons / Auth -->
                    <div class="flex items-center space-x-5">
                        <a href="{{ route('cart.index') }}" class="relative group p-2 rounded-full hover:bg-gray-100 transition">
                            <svg class="w-6 h-6 text-gray-600 group-hover:text-krishna-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            <span class="absolute top-1 right-1 bg-krishna-green text-white text-[10px] w-4 h-4 flex items-center justify-center rounded-full">{{ count(session('cart', [])) }}</span>
                        </a>
                        @auth
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" @click.away="open = false" class="flex items-center text-gray-600 hover:text-krishna-green transition focus:outline-none">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </button>
                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute right-0 mt-2 w-48 pt-2 z-[100]">
                                    <div class="bg-white border border-gray-100 rounded-2xl shadow-2xl py-2 overflow-hidden ring-1 ring-black ring-opacity-5">
                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-green-50 hover:text-krishna-green font-bold transition">Admin Dashboard</a>
                                        @endif
                                        <a href="{{ route('orders.index') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-green-50 hover:text-krishna-green font-bold transition">Purchase History</a>
                                        <div class="border-t border-gray-50 my-1"></div>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="w-full text-left px-4 py-3 text-sm text-red-500 hover:bg-red-50 font-bold transition">Sign Out</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="bg-krishna-green text-white px-6 py-2 rounded-lg font-medium hover:bg-green-800 transition shadow-sm shadow-green-200">Login</a>
                        @endauth
                        
                        <!-- Mobile Menu Button -->
                        <div class="md:hidden">
                            <button class="p-2 text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <main>
            @if(session('success'))
                <div class="max-w-7xl mx-auto px-4 mt-6">
                    <div class="bg-green-50 border border-green-100 text-krishna-green p-4 rounded-2xl flex items-center shadow-sm">
                        <span class="mr-3">✅</span>
                        <span class="font-bold text-sm">{{ session('success') }}</span>
                    </div>
                </div>
            @endif
            
            @if(session('error'))
                <div class="max-w-7xl mx-auto px-4 mt-6">
                    <div class="bg-red-50 border border-red-100 text-red-600 p-4 rounded-2xl flex items-center shadow-sm">
                        <span class="mr-3">❌</span>
                        <span class="font-bold text-sm">{{ session('error') }}</span>
                    </div>
                </div>
            @endif
            
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-krishna-green text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                    <div class="col-span-1">
                        <div class="flex items-center mb-6">
                            <span class="text-white font-bold text-2xl tracking-tighter">KRISHNA</span>
                            <span class="ml-1 text-green-300 text-xs font-semibold uppercase tracking-widest block">Health Mix</span>
                        </div>
                        <p class="text-green-100 text-sm leading-relaxed opacity-80">
                            Premium plant-based nutrition crafted with care. Fueling healthier lives since 2018. We believe in the power of natural ingredients.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold mb-6">QUICK LINKS</h4>
                        <ul class="space-y-4 text-sm text-green-100 opacity-80">
                            <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                            <li><a href="{{ route('shop') }}" class="hover:text-white transition">Shop</a></li>
                            <li><a href="{{ route('about') }}" class="hover:text-white transition">About Us</a></li>
                            <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact</a></li>
                            <li><a href="{{ route('orders.index') }}" class="hover:text-white transition">My Orders</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold mb-6">PRODUCTS</h4>
                        <ul class="space-y-4 text-sm text-green-100 opacity-80">
                            <li><a href="{{ route('products.show', 'womens-wellness-support') }}" class="hover:text-white transition">Womens Immunity Mix</a></li>
                            <li><a href="{{ route('products.show', 'classic-krishna-health-mix') }}" class="hover:text-white transition">Roasted Health Mix</a></li>
                            <li><a href="{{ route('products.show', 'sprouted-millet-blend') }}" class="hover:text-white transition">Sprouted Health Mix</a></li>
                            <li><a href="{{ route('shop') }}" class="hover:text-white transition">Millet & Multigrain Mix</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold mb-6">SUPPORT</h4>
                        <ul class="space-y-4 text-sm text-green-100 opacity-80">
                            <li><a href="{{ route('support.faq') }}" class="hover:text-white transition">FAQ</a></li>
                            <li><a href="{{ route('support.shipping') }}" class="hover:text-white transition">Shipping Policy</a></li>
                            <li><a href="{{ route('support.return') }}" class="hover:text-white transition">Return Policy</a></li>
                            <li><a href="{{ route('support.privacy') }}" class="hover:text-white transition">Privacy Policy</a></li>
                            <li><a href="{{ route('support.terms') }}" class="hover:text-white transition">Terms of Service</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-16 pt-8 border-t border-green-800 flex flex-col md:flex-row justify-between items-center text-xs text-green-200 opacity-60">
                    <p>© 2026 Krishna Health Mix. All rights reserved.</p>
                    <div class="flex space-x-6 mt-4 md:mt-0">
                        <a href="#" class="hover:text-white">Facebook</a>
                        <a href="#" class="hover:text-white">Instagram</a>
                        <a href="#" class="hover:text-white">Twitter</a>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>
