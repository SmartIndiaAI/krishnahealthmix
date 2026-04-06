@extends('frontend.layout')

@section('content')
<section class="py-12 md:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Shipping Info -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white p-10 rounded-[32px] border border-gray-100 shadow-sm">
                        <h2 class="text-2xl font-bold text-gray-900 mb-8 border-b border-gray-50 pb-6">Shipping Details</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">Full Name</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green border shadow-inner">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">Email Address</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green border shadow-inner">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">Phone Number</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green border shadow-inner">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">Pincode</label>
                                <input type="text" name="pincode" value="{{ old('pincode') }}" required class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green border shadow-inner">
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">Detailed Address</label>
                            <textarea name="address" required rows="3" class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green border shadow-inner">{{ old('address') }}</textarea>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">City</label>
                                <input type="text" name="city" value="{{ old('city') }}" required class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green border shadow-inner">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">State</label>
                                <select name="state" required class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green border shadow-inner appearance-none">
                                    <option value="">Select State</option>
                                    <option value="Tamil Nadu">Tamil Nadu</option>
                                    <option value="Kerala">Kerala</option>
                                    <option value="Karnataka">Karnataka</option>
                                    <option value="Andhra Pradesh">Andhra Pradesh</option>
                                    <option value="Maharashtra">Maharashtra</option>
                                    <option value="Delhi">Delhi</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-krishna-green text-white p-8 rounded-[32px] sticky top-24 shadow-2xl shadow-green-900/40">
                        <h3 class="text-xl font-bold mb-8 border-b border-white/10 pb-6">Your Order</h3>
                        <div class="space-y-6 mb-8 max-h-[300px] overflow-y-auto pr-2 scrollbar-thin scrollbar-thumb-white/20">
                            @foreach($cart as $id => $details)
                            <div class="flex justify-between items-center group">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-white/10 border border-white/10 rounded-lg flex items-center justify-center mr-4 group-hover:bg-white/20 transition">
                                        <span class="text-[10px] font-bold">{{ $details['quantity'] }}x</span>
                                    </div>
                                    <span class="text-sm text-green-50 font-medium line-clamp-1">{{ $details['name'] }}</span>
                                </div>
                                <span class="text-sm font-bold">₹{{ $details['price'] * $details['quantity'] }}</span>
                            </div>
                            @endforeach
                        </div>
                        
                        <div class="border-t border-white/10 pt-6 space-y-4 mb-8">
                            <div class="flex justify-between text-sm opacity-80">
                                <span>Subtotal</span>
                                <span>₹{{ $total }}</span>
                            </div>
                            <div class="flex justify-between text-sm opacity-80">
                                <span>Shipping</span>
                                <span class="bg-white/20 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-widest">Free</span>
                            </div>
                            <div class="flex justify-between text-xl font-black mt-2 pt-4 border-t border-white/10">
                                <span>Total</span>
                                <span>₹{{ $total }}</span>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-white text-krishna-green py-5 rounded-2xl font-black text-lg hover:bg-green-50 transition shadow-xl flex justify-center items-center">
                            Place Order
                        </button>
                        <p class="text-[10px] text-center mt-6 text-green-200/50 uppercase font-bold tracking-[0.2em]">Secure Checkout by Razorpay</p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
