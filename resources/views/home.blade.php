@extends('frontend.layout')

@section('content')
<!-- Hero Section -->
<section class="relative h-[600px] flex items-center justify-center overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('design/WhatsApp Image 2026-04-06 at 2.01.33 PM.jpeg') }}" class="w-full h-full object-cover filter brightness-[0.6] scale-110" alt="Hero Background">
        <div class="absolute inset-0 bg-gradient-to-t from-krishna-green/60 to-black/30"></div>
    </div>
    
    <!-- Hero Content -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 text-center text-white">
        <h1 class="text-5xl md:text-7xl font-bold mb-4 tracking-tight drop-shadow-lg">Krishna Health Mix</h1>
        <p class="text-xl md:text-2xl mb-10 font-light opacity-90 drop-shadow-md">Your Health, Your Future</p>
        <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
            <a href="{{ route('shop') }}" class="bg-krishna-green text-white px-10 py-4 rounded-xl font-semibold hover:bg-green-800 transition shadow-xl shadow-green-900/20">Shop Now →</a>
            <a href="{{ route('about') }}" class="bg-white/10 backdrop-blur-md border border-white/30 text-white px-10 py-4 rounded-xl font-semibold hover:bg-white/20 transition">Learn More</a>
        </div>
    </div>
</section>

<!-- Product Section -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-krishna-green mb-4">Best Selling Blends</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Each blend is crafted with organic ingredients and maximum nutrition for your daily health needs.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @foreach($products as $product)
            <div class="group bg-white rounded-3xl p-6 border border-gray-100 hover:shadow-2xl hover:shadow-green-900/5 transition duration-500">
                <a href="{{ route('products.show', $product->slug) }}" class="relative aspect-square rounded-2xl bg-krishna-light mb-6 overflow-hidden block">
                    <img src="{{ asset($product->image) }}" class="w-full h-full object-contain group-hover:scale-105 transition duration-700" alt="{{ $product->name }}">
                    <div class="absolute top-4 right-4 bg-white/80 backdrop-blur px-3 py-1 rounded-full text-[10px] font-bold text-krishna-green uppercase tracking-wider shadow-sm">Bestseller</div>
                </a>
                <div class="flex justify-between items-end">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-1 leading-tight group-hover:text-krishna-green transition"><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
                        <p class="text-krishna-green font-black text-lg">₹{{ $product->price }}</p>
                    </div>
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-krishna-green text-white p-3 rounded-xl hover:bg-green-800 transition flex items-center space-x-2 group/btn">
                           <span class="text-sm font-black pr-1">+ Cart</span>
                           <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-16">
            <a href="{{ route('shop') }}" class="inline-flex items-center space-x-3 text-krishna-green border-2 border-krishna-green px-8 py-3 rounded-full font-black hover:bg-krishna-green hover:text-white transition">
                <span>View All Products</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
            </a>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section class="py-24 bg-krishna-green text-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Benefits That Transform</h2>
            <p class="text-green-200 opacity-80 max-w-2xl mx-auto">Scientifically formulated blends to support your health daily.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- All-Day Energy -->
            <div class="bg-white/5 border border-white/10 p-8 rounded-3xl hover:bg-white/10 transition">
                <div class="w-12 h-12 bg-orange-400/20 text-orange-400 rounded-2xl flex items-center justify-center mb-6 text-2xl">⚡</div>
                <h4 class="text-xl font-bold mb-3">All-Day Energy</h4>
                <p class="text-green-100/70 leading-relaxed text-sm">Sustained energy without the crash. Perfect fuel for your busy mornings.</p>
            </div>
            
            <!-- Immune Support -->
            <div class="bg-white/5 border border-white/10 p-8 rounded-3xl hover:bg-white/10 transition">
                <div class="w-12 h-12 bg-blue-400/20 text-blue-400 rounded-2xl flex items-center justify-center mb-6 text-2xl">🛡️</div>
                <h4 class="text-xl font-bold mb-3">Immune Support</h4>
                <p class="text-green-100/70 leading-relaxed text-sm">Boost immunity naturally with essential nutrients and traditional ingredients.</p>
            </div>
            
            <!-- Mental Clarity -->
            <div class="bg-white/5 border border-white/10 p-8 rounded-3xl hover:bg-white/10 transition">
                <div class="w-12 h-12 bg-pink-400/20 text-pink-400 rounded-2xl flex items-center justify-center mb-6 text-2xl">🧠</div>
                <h4 class="text-xl font-bold mb-3">Mental Clarity</h4>
                <p class="text-green-100/70 leading-relaxed text-sm">Improve focus and productivity with brain-boosting superfoods and millets.</p>
            </div>
            
            <!-- Muscle Recovery -->
            <div class="bg-white/5 border border-white/10 p-8 rounded-3xl hover:bg-white/10 transition">
                <div class="w-12 h-12 bg-yellow-400/20 text-yellow-400 rounded-2xl flex items-center justify-center mb-6 text-2xl">💪</div>
                <h4 class="text-xl font-bold mb-3">Muscle Recovery</h4>
                <p class="text-green-100/70 leading-relaxed text-sm">Supports post-workout recovery with plant-based protein and minerals.</p>
            </div>
            
            <!-- Gut Health -->
            <div class="bg-white/5 border border-white/10 p-8 rounded-3xl hover:bg-white/10 transition">
                <div class="w-12 h-12 bg-green-400/20 text-green-400 rounded-2xl flex items-center justify-center mb-6 text-2xl">🌿</div>
                <h4 class="text-xl font-bold mb-3">Gut Health</h4>
                <p class="text-green-100/70 leading-relaxed text-sm">Promotes healthy digestion with fiber-rich grains and sprouted seeds.</p>
            </div>
            
            <!-- Skin Glow -->
            <div class="bg-white/5 border border-white/10 p-8 rounded-3xl hover:bg-white/10 transition">
                <div class="w-12 h-12 bg-yellow-300/20 text-yellow-300 rounded-2xl flex items-center justify-center mb-6 text-2xl">✨</div>
                <h4 class="text-xl font-bold mb-3">Skin Glow</h4>
                <p class="text-green-100/70 leading-relaxed text-sm">Radiant skin and strong hair from the inside out with antioxidants.</p>
            </div>
        </div>
    </div>
</section>
@endsection
