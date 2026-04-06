@extends('frontend.layout')

@section('content')
<!-- Hero Section -->
<section class="py-12 md:py-16 bg-krishna-green text-white relative overflow-hidden">
    <div class="absolute inset-0 z-0 opacity-10">
        <div class="absolute top-0 left-1/2 w-[800px] h-[800px] bg-white rounded-full blur-[200px] -translate-x-1/2 -translate-y-1/2"></div>
    </div>
    
    <div class="max-w-4xl mx-auto px-6 relative z-10 text-center">
        <h1 class="text-3xl md:text-5xl font-black mb-4 tracking-tight">The Story of Krishna</h1>
        <p class="text-base md:text-lg font-light opacity-80 max-w-xl mx-auto italic">"Pure ingredients, traditional sprouting, and modern nutrition."</p>
    </div>
</section>

<div class="max-w-5xl mx-auto px-6 py-12 space-y-20">
    <!-- Values Section -->
    <section class="bg-white">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div class="relative order-2 md:order-1 flex justify-center">
                <div class="absolute -top-4 left-1/2 -translate-x-32 w-16 h-16 bg-krishna-light rounded-full z-0 opacity-40"></div>
                <!-- Compact Image Container -->
                <div class="relative z-10 bg-white p-3 rounded-[32px] border border-gray-100 shadow-xl shadow-green-900/5 w-full max-w-[220px]">
                    <div class="overflow-hidden rounded-[20px] aspect-square">
                        <img src="{{ asset('design/WhatsApp Image 2026-04-06 at 2.01.32 PM.jpeg') }}" class="w-full h-full object-cover" alt="Our Traditional Process">
                    </div>
                    <div class="absolute -bottom-3 -right-3 bg-krishna-green text-white p-3 rounded-xl shadow-lg scale-90">
                        <span class="block text-[8px] font-black uppercase tracking-widest opacity-60 leading-none mb-1 text-center">Pure</span>
                        <span class="font-black text-[10px] uppercase tracking-widest leading-none">Crafted</span>
                    </div>
                </div>
            </div>
            
            <div class="order-1 md:order-2 text-center md:text-left">
                <div class="inline-flex items-center space-x-2 mb-4 bg-krishna-light px-4 py-1.5 rounded-full border border-green-100">
                    <span class="w-1.5 h-1.5 bg-krishna-green rounded-full animate-pulse"></span>
                    <span class="text-[9px] font-black text-krishna-green uppercase tracking-widest mt-0.5">Philosophy</span>
                </div>
                <h2 class="text-2xl md:text-3xl font-black text-gray-900 mb-6 leading-tight">Fueling Lives Since 2018</h2>
                <div class="space-y-4 text-gray-600 font-medium leading-relaxed text-sm">
                    <p>At Krishna Health Mix, we believe true wellness starts with the soil. Our journey began with a mission to bring traditional sprouting back to modern breakfast tables.</p>
                </div>
                <div class="mt-8 grid grid-cols-2 gap-6 max-w-xs mx-auto md:mx-0">
                    <div class="border-l-3 border-krishna-green pl-4 text-left">
                        <p class="text-2xl font-black text-gray-900 mb-0">100%</p>
                        <p class="text-[8px] font-black text-gray-400 uppercase tracking-widest">Natural</p>
                    </div>
                    <div class="border-l-3 border-krishna-green pl-4 text-left">
                        <p class="text-2xl font-black text-gray-900 mb-0">41+</p>
                        <p class="text-[8px] font-black text-gray-400 uppercase tracking-widest">Nutrients</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Combined Documentary & Vision Section -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center py-12">
        <!-- Documentary (Left) -->
        <div class="flex justify-center md:justify-start">
            <div class="relative group w-full max-w-[550px]">
                <div class="absolute -inset-6 bg-krishna-green/5 rounded-[48px] blur-[40px] group-hover:scale-105 transition duration-1000"></div>
                <!-- 550x550 Square Video Frame -->
                <div class="relative bg-black rounded-[40px] border border-gray-100 overflow-hidden aspect-square shadow-2xl shadow-green-900/10">
                    <video autoplay loop muted playsinline controls class="w-full h-full object-cover">
                        <source src="{{ asset('design/WhatsApp Video 2026-04-06 at 2.01.30 PM.mp4') }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="mt-8 text-center md:text-left px-4">
                    <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.3em] mb-2 leading-none">Trace Our Legacy</h3>
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest leading-relaxed">72-Hour Traditional Wellness Process</p>
                </div>
            </div>
        </div>

        <!-- Vision (Right) -->
        <div class="space-y-8 h-full flex flex-col justify-center">
            <div class="mb-10 text-center md:text-left">
                <div class="inline-flex items-center space-x-2 mb-6 bg-krishna-light px-4 py-2 rounded-full border border-green-100">
                    <span class="w-2 h-2 bg-krishna-green rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-black text-krishna-green uppercase tracking-widest mt-0.5">Foundational Values</span>
                </div>
                <h2 class="text-3xl md:text-4xl font-black text-gray-900 mb-4 leading-tight">Vision for the Future</h2>
                <p class="text-sm text-gray-500 font-bold leading-relaxed max-w-sm">Global benchmark for plant-based nutritional integrity and ancestral wisdom.</p>
            </div>
            
            <div class="grid grid-cols-1 gap-6">
                <!-- Ethical Sourcing Card -->
                <div class="bg-white p-6 rounded-[32px] border border-gray-100 shadow-sm hover:border-krishna-green/20 transition duration-500">
                    <div class="flex items-center space-x-6">
                         <div class="w-14 h-14 bg-green-50 text-2xl flex items-center justify-center rounded-2xl">🌿</div>
                         <div>
                            <h4 class="text-xs font-black text-gray-900 mb-1 uppercase tracking-widest">Ethical Sourcing</h4>
                            <p class="text-gray-500 text-[10px] leading-relaxed font-bold">Directly with local farmers, ensuring zero pesticide use.</p>
                         </div>
                    </div>
                </div>

                <!-- Sustainable Future Card -->
                <div class="bg-white p-6 rounded-[32px] border border-gray-100 shadow-sm hover:border-krishna-green/20 transition duration-500">
                    <div class="flex items-center space-x-6">
                         <div class="w-14 h-14 bg-blue-50 text-2xl flex items-center justify-center rounded-2xl">♻️</div>
                         <div>
                            <h4 class="text-xs font-black text-gray-900 mb-1 uppercase tracking-widest">Sustainable Future</h4>
                            <p class="text-gray-500 text-[10px] leading-relaxed font-bold">100% recyclable packaging, solar energy powered.</p>
                         </div>
                    </div>
                </div>

                <!-- Community First Card -->
                <div class="bg-white p-6 rounded-[32px] border border-gray-100 shadow-sm hover:border-krishna-green/20 transition duration-500">
                    <div class="flex items-center space-x-6">
                         <div class="w-14 h-14 bg-orange-50 text-2xl flex items-center justify-center rounded-2xl">🤝</div>
                         <div>
                            <h4 class="text-xs font-black text-gray-900 mb-1 uppercase tracking-widest">Community First</h4>
                            <p class="text-gray-500 text-[10px] leading-relaxed font-bold">Profits go toward rural nutrition programs in India.</p>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
