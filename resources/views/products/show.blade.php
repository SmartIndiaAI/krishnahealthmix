@extends('frontend.layout')

@section('content')
<section class="py-12 md:py-24">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-start">
            <!-- Product Image -->
            <div class="bg-white p-8 rounded-[40px] border border-gray-100 shadow-sm sticky top-24">
                <img src="{{ asset($product->image) }}" class="w-full h-auto object-contain rounded-2xl" alt="{{ $product->name }}">
            </div>
            
            <!-- Product Details -->
            <div class="px-2">
                <nav class="flex mb-8 text-sm font-medium text-gray-400">
                    <a href="{{ route('home') }}" class="hover:text-krishna-green">Home</a>
                    <span class="mx-3 text-gray-300">/</span>
                    <span class="text-krishna-green">Products</span>
                    <span class="mx-3 text-gray-300">/</span>
                    <span class="text-gray-600 truncate">{{ $product->name }}</span>
                </nav>
                
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
                
                <div class="flex items-center space-x-4 mb-8">
                    <span class="text-3xl font-black text-krishna-green">₹{{ $product->price }}</span>
                    @if($product->old_price)
                    <span class="text-xl text-gray-400 line-through">₹{{ $product->old_price }}</span>
                    <span class="bg-red-50 text-red-600 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest">
                        Save {{ round((($product->old_price - $product->price)/$product->old_price)*100) }}%
                    </span>
                    @endif
                </div>
                
                <div class="prose prose-green max-w-none mb-12">
                    <p class="text-gray-600 text-lg leading-relaxed">
                        {{ $product->description }}
                    </p>
                    <ul class="mt-6 space-y-3">
                        <li class="flex items-center text-gray-600">
                            <span class="w-2 h-2 bg-krishna-green rounded-full mr-3"></span>
                            100% Organic & Natural Ingredients
                        </li>
                        <li class="flex items-center text-gray-600">
                            <span class="w-2 h-2 bg-krishna-green rounded-full mr-3"></span>
                            Rich in Vitamins & Minerals
                        </li>
                        <li class="flex items-center text-gray-600">
                            <span class="w-2 h-2 bg-krishna-green rounded-full mr-3"></span>
                            No Added Preservatives or Sugars
                        </li>
                    </ul>
                </div>
                
                <div class="bg-krishna-light p-8 rounded-3xl mb-12 border border-green-100/50">
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                            <div class="flex items-center bg-white border border-gray-200 rounded-xl overflow-hidden p-1 shadow-sm">
                                <button type="button" id="decrement" class="px-5 py-3 hover:bg-gray-50 text-gray-500 transition font-black text-xl">-</button>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" class="w-16 border-none text-center bg-transparent focus:ring-0 font-black text-gray-700 text-lg">
                                <button type="button" id="increment" class="px-5 py-3 hover:bg-gray-50 text-gray-500 transition font-black text-xl">+</button>
                            </div>
                            <button type="submit" class="flex-1 bg-krishna-green text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-green-800 transition shadow-xl shadow-green-900/10 flex justify-center items-center">
                                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                Add to Cart
                            </button>
                        </div>
                    </form>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const quantityInput = document.getElementById('quantity');
                        const incrementBtn = document.getElementById('increment');
                        const decrementBtn = document.getElementById('decrement');

                        incrementBtn.addEventListener('click', () => {
                            quantityInput.value = parseInt(quantityInput.value) + 1;
                        });

                        decrementBtn.addEventListener('click', () => {
                            if (parseInt(quantityInput.value) > 1) {
                                quantityInput.value = parseInt(quantityInput.value) - 1;
                            }
                        });
                    });
                </script>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center p-4 bg-gray-50 rounded-2xl">
                        <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center mr-4 text-xl">🚚</div>
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Free Shipping Over ₹999</span>
                    </div>
                    <div class="flex items-center p-4 bg-gray-50 rounded-2xl">
                        <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center mr-4 text-xl">✨</div>
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Premium Quality Assured</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
