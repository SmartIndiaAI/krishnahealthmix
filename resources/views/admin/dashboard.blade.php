<x-admin-layout>
    @section('title', 'Intelligence Hub')

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
        <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm hover:shadow-xl hover:shadow-green-900/5 transition duration-500">
            <div class="w-12 h-12 bg-green-50 text-krishna-green rounded-2xl flex items-center justify-center mb-6 text-xl">💰</div>
            <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Gross Yield</p>
            <h3 class="text-3xl font-black text-gray-900">₹{{ number_format($stats['total_revenue'], 2) }}</h3>
        </div>
        
        <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm hover:shadow-xl hover:shadow-green-900/5 transition duration-500">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6 text-xl">🛒</div>
            <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Total Logs</p>
            <h3 class="text-3xl font-black text-gray-900">{{ $stats['total_orders'] }}</h3>
        </div>

        <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm hover:shadow-xl hover:shadow-green-900/5 transition duration-500">
            <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center mb-6 text-xl">⏳</div>
            <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Active Queue</p>
            <h3 class="text-3xl font-black text-gray-900">{{ $stats['pending_orders'] }}</h3>
        </div>

        <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm hover:shadow-xl hover:shadow-green-900/5 transition duration-500">
            <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mb-6 text-xl">🌱</div>
            <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Asset Units</p>
            <h3 class="text-3xl font-black text-gray-900">{{ $stats['total_products'] }}</h3>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex justify-between items-center">
            <h3 class="text-lg font-black text-gray-900 uppercase tracking-widest">Recent Transactions</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-black text-krishna-green uppercase tracking-widest hover:underline">Stream All →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-100/50">
                        <th class="px-8 py-5 text-xs font-black text-gray-500 uppercase tracking-widest">ID</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-500 uppercase tracking-widest">Recipient</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-500 uppercase tracking-widest">Status</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-500 uppercase tracking-widest">Investment</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-500 uppercase tracking-widest">Timestamp</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($recent_orders as $order)
                    <tr class="hover:bg-gray-50/30 transition">
                        <td class="px-8 py-6 font-bold text-gray-400">#{{ $order->id }}</td>
                        <td class="px-8 py-6">
                            <p class="font-bold text-gray-900">{{ $order->name }}</p>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $order->email }}</p>
                        </td>
                        <td class="px-8 py-6">
                            @if($order->status == 'paid')
                                <span class="bg-green-50 text-green-700 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest">Secured</span>
                            @else
                                <span class="bg-orange-50 text-orange-700 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest">Pending</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 font-black text-gray-900">₹{{ $order->total }}</td>
                        <td class="px-8 py-6 text-sm text-gray-500 font-medium">{{ $order->created_at->format('d M, H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
