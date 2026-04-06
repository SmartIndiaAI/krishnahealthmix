@extends('frontend.layout')

@section('content')
<section class="py-12 md:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
            <div>
                <nav class="flex mb-4 text-xs font-black text-gray-400 uppercase tracking-widest px-1">
                    <a href="{{ route('home') }}" class="hover:text-krishna-green">Home</a>
                    <span class="mx-3 text-gray-200">/</span>
                    <span class="text-krishna-green">Storefront</span>
                </nav>
                <h1 class="text-4xl md:text-5xl font-black text-gray-900 leading-none">Our Wellness Catalog</h1>
            </div>
            <div class="flex bg-white p-2 rounded-2xl border border-gray-100 shadow-sm">
                <button class="px-6 py-2 bg-krishna-green text-white rounded-xl font-bold text-sm">All Blends</button>
                <button class="px-6 py-2 text-gray-400 hover:text-krishna-green font-bold text-sm">Best Sellers</button>
                <button class="px-6 py-2 text-gray-400 hover:text-krishna-green font-bold text-sm">New Arrivals</button>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($products as $product)
            <div class="group bg-white rounded-[32px] p-5 border border-gray-100 hover:shadow-2xl hover:shadow-green-900/5 transition duration-500 flex flex-col h-full">
                <a href="{{ route('products.show', $product->slug) }}" class="relative aspect-square rounded-[24px] bg-krishna-light mb-6 overflow-hidden block">
                    <img src="{{ asset($product->image) }}" class="w-full h-full object-contain group-hover:scale-105 transition duration-700" alt="{{ $product->name }}">
                </a>
                <div class="flex-1 px-1">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-lg font-bold text-gray-800 leading-tight group-hover:text-krishna-green transition"><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
                    </div>
                    <p class="text-gray-400 text-xs line-clamp-2 mb-4 font-medium">{{ $product->description }}</p>
                </div>
                <div class="flex justify-between items-center bg-krishna-light/50 p-4 rounded-2xl mt-4 border border-green-50">
                    <div>
                        <span class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Price</span>
                        <span class="text-lg font-black text-krishna-green">₹{{ $product->price }}</span>
                    </div>
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-krishna-green text-white w-10 h-10 rounded-xl flex items-center justify-center hover:bg-green-800 transition shadow-lg shadow-green-900/10">
                            +
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        
        @if(count($products) == 0)
        <div class="py-24 text-center">
            <p class="text-gray-400 font-bold uppercase tracking-widest">No blends found in this category.</p>
        </div>
        @endif
    </div>
</section>
@endsection
