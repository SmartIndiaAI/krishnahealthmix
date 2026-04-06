<x-admin-layout>
    @section('title', 'Transaction Audit')

    <div class="mb-12 flex justify-between items-end">
        <div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Detailed Transaction Overview</p>
            <h2 class="text-4xl font-black text-gray-900">Trace Record: #{{ $order->id }}</h2>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-black text-gray-400 uppercase tracking-widest hover:text-gray-600 transition underline underline-offset-8">← Return to Logs</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Customer & Shipping -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white p-12 rounded-[40px] border border-gray-100 shadow-sm grid grid-cols-2 gap-12">
                 <div>
                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-6">Recipient Identity</h3>
                    <p class="font-black text-2xl text-gray-900 mb-2">{{ $order->name }}</p>
                    <p class="text-gray-500 font-medium mb-1">{{ $order->email }}</p>
                    <p class="text-gray-500 font-medium">{{ $order->phone }}</p>
                 </div>
                 <div>
                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-6">Delivery Hub</h3>
                    <p class="text-gray-600 font-medium leading-relaxed">
                        {{ $order->address }}<br>
                        {{ $order->city }}, {{ $order->state }} - {{ $order->pincode }}
                    </p>
                 </div>
            </div>

            <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-8 bg-gray-50/50 border-b border-gray-50">
                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Asset Manifest</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50/20">
                                <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Asset</th>
                                <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Price Unit</th>
                                <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Qty</th>
                                <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">Yield</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($order->items as $item)
                            <tr>
                                <td class="px-8 py-6 font-bold text-gray-900">{{ $item->product->name }}</td>
                                <td class="px-8 py-6 text-gray-500">₹{{ $item->price }}</td>
                                <td class="px-8 py-6 font-black text-gray-400">{{ $item->quantity }}</td>
                                <td class="px-8 py-6 text-right font-black text-gray-900">₹{{ $item->price * $item->quantity }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <div class="space-y-8">
            <!-- Order Status Deployment -->
            <div class="bg-white p-10 rounded-[40px] border border-gray-100 shadow-sm border-t-4 border-t-krishna-green">
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-8">Shipment Lifecycle Manager</h3>
                
                @if(session('success'))
                <div class="mb-6 bg-green-50 text-green-700 p-4 rounded-xl text-xs font-bold">{{ session('success') }}</div>
                @endif

                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">Current Deployment Phase</label>
                            <select name="status" class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green transition border font-bold text-sm">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ Queue / Waiting</option>
                                <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>✅ Payment Confirmed</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>📦 Processing Assets</option>
                                <option value="shipping" {{ $order->status == 'shipping' ? 'selected' : '' }}>🚚 In Transit Hub</option>
                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>🏡 Successfully Delivered</option>
                                <option value="failed" {{ $order->status == 'failed' ? 'selected' : '' }}>❌ Transaction Terminated</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-krishna-green text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-green-800 transition shadow-xl">
                            Commit Phase Change
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-gray-900 p-10 rounded-[40px] shadow-2xl text-white">
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-8">Financial Security State</h3>
                <div class="mb-10">
                    @if($order->payment_status == 'paid')
                        <div class="inline-flex items-center space-x-3 bg-green-500/10 text-green-400 border border-green-500/20 px-6 py-3 rounded-2xl">
                             <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                             <span class="font-black text-xs uppercase tracking-widest leading-none">Security Cleared</span>
                        </div>
                    @else
                        <div class="inline-flex items-center space-x-3 bg-red-500/10 text-red-400 border border-red-500/20 px-6 py-3 rounded-2xl">
                             <span class="w-2 h-2 bg-red-400 rounded-full"></span>
                             <span class="font-black text-xs uppercase tracking-widest leading-none">Awaiting Clearance</span>
                        </div>
                    @endif
                </div>

                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-8">Gateway Trace</h3>
                <div class="space-y-4">
                     <div>
                        <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest mb-1">Razorpay Order ID</p>
                        <p class="font-mono text-xs text-green-400">{{ $order->razorpay_order_id ?? 'No Trace' }}</p>
                     </div>
                     <div>
                        <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest mb-1">Razorpay Payment ID</p>
                        <p class="font-mono text-xs text-green-400">{{ $order->razorpay_payment_id ?? 'No Trace' }}</p>
                     </div>
                     <div class="pt-8 mt-8 border-t border-white/5">
                        <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest mb-2 text-center">Timestamp Identity</p>
                        <p class="text-center font-bold text-gray-300">{{ $order->created_at->format('d M Y, H:i:s') }}</p>
                     </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
