@extends('frontend.layout')

@section('content')
<section class="py-12 md:py-24 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4">
        <div class="mb-12">
            <h1 class="text-3xl font-black text-gray-900 mb-2">My Order History</h1>
            <p class="text-gray-400 font-bold tracking-widest text-xs uppercase underline underline-offset-4 decoration-krishna-green">Track your past wellness purchases</p>
        </div>
        
        @if(count($orders) > 0)
        <div class="space-y-6">
            @foreach($orders as $order)
            <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm flex flex-col md:flex-row justify-between items-center group hover:border-krishna-green transition">
                <div class="mb-4 md:mb-0">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Order #{{ $order->id }}</span>
                    <h3 class="text-xl font-bold text-gray-800">{{ $order->created_at->format('d M, Y') }}</h3>
                </div>
                <div class="text-center md:text-left mb-4 md:mb-0">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Total Investment</span>
                    <p class="text-xl font-black text-krishna-green">₹{{ $order->total }}</p>
                </div>
                <div class="mb-4 md:mb-0 space-y-3 flex flex-col items-center md:items-start">
                    <!-- Shipment Status -->
                    <div>
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest block mb-1">Shipment Lifecycle</span>
                        @if($order->status == 'pending')
                        <span class="bg-gray-100 text-gray-500 px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest border border-gray-100 whitespace-nowrap inline-block">Queue</span>
                        @elseif($order->status == 'paid')
                        <span class="bg-blue-50 text-blue-600 px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest border border-blue-100 whitespace-nowrap inline-block">Confirmed</span>
                        @elseif($order->status == 'processing')
                        <span class="bg-purple-50 text-purple-600 px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest border border-purple-100 animate-pulse whitespace-nowrap inline-block">Processing</span>
                        @elseif($order->status == 'shipping')
                        <span class="bg-orange-50 text-orange-600 px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest border border-orange-100 whitespace-nowrap inline-block">In Transit</span>
                        @elseif($order->status == 'delivered')
                        <span class="bg-green-50 text-krishna-green px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest border border-green-100 whitespace-nowrap inline-block">Delivered</span>
                        @else
                        <span class="bg-red-50 text-red-600 px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest border border-red-100 whitespace-nowrap inline-block">Terminated</span>
                        @endif
                    </div>
                    
                    <!-- Payment Status -->
                    <div>
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest block mb-1 text-center md:text-left">Financial Security</span>
                        @if($order->payment_status == 'paid')
                        <span class="text-[10px] font-black text-krishna-green uppercase tracking-widest flex items-center">
                            <span class="w-1.5 h-1.5 bg-krishna-green rounded-full mr-2"></span> Cleared
                        </span>
                        @elseif($order->payment_status == 'failed')
                        <span class="text-[10px] font-black text-red-600 uppercase tracking-widest flex items-center">
                            <span class="w-1.5 h-1.5 bg-red-600 rounded-full mr-2"></span> Refused
                        </span>
                        @else
                        <span class="text-[10px] font-black text-orange-600 uppercase tracking-widest flex items-center">
                            <span class="w-1.5 h-1.5 bg-orange-600 rounded-full mr-2"></span> Waiting
                        </span>
                        @endif
                    </div>
                </div>
                <div>
                    <a href="{{ route('orders.show', $order->id) }}" class="bg-gray-50 group-hover:bg-krishna-green group-hover:text-white px-6 py-3 rounded-xl font-bold text-sm transition">View Invoice</a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="bg-white rounded-[40px] p-20 text-center border border-gray-100 shadow-sm">
            <div class="text-6xl mb-6 opacity-20">📭</div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">No Orders Found</h3>
            <p class="text-gray-500 mb-10">You haven't started your wellness journey yet.</p>
            <a href="{{ route('home') }}" class="bg-krishna-green text-white px-10 py-4 rounded-xl font-bold hover:bg-green-800 transition shadow-xl shadow-green-900/10">Explore Blends</a>
        </div>
        @endif
    </div>
</section>
@endsection
