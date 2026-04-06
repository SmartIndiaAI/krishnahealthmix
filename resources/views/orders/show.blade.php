@extends('frontend.layout')

@section('content')
<section class="py-12 md:py-24 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4">
        <div class="mb-12 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-black text-gray-900 mb-2">Order Transaction Details</h1>
                <p class="text-gray-400 font-bold tracking-widest text-xs uppercase underline underline-offset-4 decoration-krishna-green">#{{ $order->id }} / {{ $order->created_at->format('d M, Y') }}</p>
            </div>
            <div class="flex flex-col md:flex-row space-y-3 md:space-y-0 md:space-x-4">
                <!-- Shipment -->
                @if($order->status == 'pending')
                    <span class="bg-gray-100 text-gray-500 px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest border border-gray-100 uppercase">Queue</span>
                @elseif($order->status == 'paid')
                    <span class="bg-blue-500 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-blue-900/10 italic">Confirmed</span>
                @elseif($order->status == 'processing')
                    <span class="bg-purple-500 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-purple-900/10 animate-pulse">Processing</span>
                @elseif($order->status == 'shipping')
                    <span class="bg-orange-500 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-orange-900/10 uppercase">In Transit</span>
                @elseif($order->status == 'delivered')
                    <span class="bg-krishna-green text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-green-900/10">Delivered</span>
                @else
                    <span class="bg-red-500 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-red-900/10">Failed</span>
                @endif

                <!-- Payment -->
                @if($order->payment_status == 'paid')
                    <span class="bg-krishna-light text-krishna-green border border-green-100 px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest">💰 Payment Cleared</span>
                @elseif($order->payment_status == 'failed')
                    <span class="bg-red-50 text-red-600 border border-red-100 px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest">💳 Payment Refused</span>
                @else
                    <span class="bg-orange-50 text-orange-600 border border-orange-100 px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest">⏳ Payment Pending</span>
                @endif
            </div>
        </div>
        
        <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm overflow-hidden p-12 mb-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-16 border-b border-gray-50 pb-16">
                 <div>
                    <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-4">Wellness Recipient</h3>
                    <p class="font-black text-2xl text-gray-900 mb-2">{{ $order->name }}</p>
                    <p class="text-gray-500 font-medium">{{ $order->email }}</p>
                    <p class="text-gray-500 font-medium">{{ $order->phone }}</p>
                 </div>
                 <div>
                    <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-4">Delivery Node</h3>
                    <p class="text-gray-600 font-medium leading-relaxed">
                        {{ $order->address }}<br>
                        {{ $order->city }}, {{ $order->state }} - {{ $order->pincode }}
                    </p>
                 </div>
            </div>
            
            <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-8 px-1">Selected Assets</h3>
            <div class="space-y-6 mb-16 px-1">
                @foreach($order->items as $item)
                <div class="flex items-center justify-between group">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-krishna-light rounded-2xl p-2 mr-6 border border-gray-50 group-hover:scale-105 transition">
                            <img src="{{ asset($item->product->image) }}" class="w-full h-full object-contain" alt="{{ $item->product->name }}">
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-lg mb-1 leading-none">{{ $item->product->name }}</p>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Qty: {{ $item->quantity }} × ₹{{ $item->price }}</p>
                        </div>
                    </div>
                    <span class="font-black text-xl text-gray-900 group-hover:text-krishna-green transition">₹{{ $item->price * $item->quantity }}</span>
                </div>
                @endforeach
            </div>
            
            <div class="bg-krishna-light/50 p-10 rounded-[32px] border border-green-100 flex flex-col md:flex-row justify-between items-center text-center md:text-left">
                <div class="mb-4 md:mb-0">
                    <span class="text-xs font-black text-gray-400 uppercase tracking-widest block mb-1">Payment Strategy</span>
                    <p class="font-black text-lg text-krishna-green">Razorpay Secure Gateway</p>
                    @if($order->razorpay_payment_id)
                    <p class="text-[10px] text-gray-400 font-bold tracking-widest mt-1">REF: {{ $order->razorpay_payment_id }}</p>
                    @endif
                </div>
                <div>
                     <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Total Transaction Value</span>
                     <p class="text-4xl font-black text-krishna-green">₹{{ $order->total }}</p>
                </div>
            </div>
        </div>
        
        <div class="text-center">
            <a href="{{ route('home') }}" class="text-sm font-bold text-gray-400 hover:text-krishna-green transition inline-flex items-center uppercase tracking-widest">
               <span class="mr-2">←</span> Return to Wellness Store
            </a>
        </div>
    </div>
</section>
@endsection
