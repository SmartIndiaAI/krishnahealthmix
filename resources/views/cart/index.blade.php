@extends('frontend.layout')

@section('content')
<section class="py-12 md:py-24">
    <div class="max-w-4xl mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Shopping Cart</h1>
        
        @if(count($cart) > 0)
        <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden mb-10 shadow-sm">
            <div class="divide-y divide-gray-50">
                @foreach($cart as $id => $details)
                <div class="p-6 flex flex-col sm:flex-row items-center">
                    <img src="{{ asset($details['image']) }}" class="w-20 h-20 object-contain rounded-xl bg-krishna-light p-2 mb-4 sm:mb-0 mr-0 sm:mr-6" alt="{{ $details['name'] }}">
                    <div class="flex-1 text-center sm:text-left">
                        <h3 class="text-lg font-bold text-gray-800">{{ $details['name'] }}</h3>
                        <p class="text-gray-500 text-sm">₹{{ $details['price'] }} × {{ $details['quantity'] }}</p>
                    </div>
                    <div class="font-bold text-lg text-gray-900 mx-6">
                        ₹{{ $details['price'] * $details['quantity'] }}
                    </div>
                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                        @csrf
                        <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
            <div class="bg-gray-50 p-6 flex flex-col sm:flex-row justify-between items-center">
                <div class="mb-4 sm:mb-0">
                    <span class="text-gray-500 mr-2">Total Amount:</span>
                    <span class="text-2xl font-black text-krishna-green">₹{{ $total }}</span>
                </div>
                <a href="{{ route('checkout.index') }}" class="bg-krishna-green text-white px-10 py-4 rounded-xl font-bold hover:bg-green-800 transition shadow-xl shadow-green-900/10">Continue to Checkout</a>
            </div>
        </div>
        @else
        <div class="bg-white rounded-3xl p-16 text-center border border-gray-100 shadow-sm">
            <div class="text-6xl mb-6 opacity-30">🛒</div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Cart is Empty</h3>
            <p class="text-gray-500 mb-8">Add some healthy blends to your cart more health!</p>
            <a href="{{ route('home') }}" class="bg-krishna-green text-white px-8 py-3 rounded-xl font-bold hover:bg-green-800 transition">Start Shopping</a>
        </div>
        @endif
    </div>
</section>
@endsection
