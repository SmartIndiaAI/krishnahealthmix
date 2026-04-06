<x-admin-layout>
    @section('title', 'Transaction Logs')

    <div class="mb-12">
        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Order Management</p>
        <h2 class="text-4xl font-black text-gray-900">Trace Your Transactions</h2>
    </div>

    <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-100/50">
                        <th class="px-8 py-5 text-xs font-black text-gray-500 uppercase tracking-widest">ID</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-500 uppercase tracking-widest">Customer Details</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-500 uppercase tracking-widest">Total Bill</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-500 uppercase tracking-widest">Status</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-500 uppercase tracking-widest">Timestamp</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-500 uppercase tracking-widest text-right">Gateways</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($orders as $order)
                    <tr class="hover:bg-gray-50/30 transition">
                        <td class="px-8 py-6 font-bold text-gray-400">#{{ $order->id }}</td>
                        <td class="px-8 py-6">
                            <p class="font-bold text-gray-900">{{ $order->name }}</p>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $order->email }}</p>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $order->phone }}</p>
                        </td>
                        <td class="px-8 py-6 font-black text-gray-900">₹{{ number_format($order->total, 2) }}</td>
                        <td class="px-8 py-6">
                            @if($order->status == 'paid')
                                <span class="bg-green-50 text-green-700 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest">Secured</span>
                            @else
                                <span class="bg-orange-50 text-orange-700 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest">Queue</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-sm text-gray-500 font-medium">
                            <p>{{ $order->created_at->format('d M Y') }}</p>
                            <p class="text-[10px]">{{ $order->created_at->format('H:i:s') }}</p>
                        </td>
                        <td class="px-8 py-6 text-right">
                             <a href="{{ route('admin.orders.show', $order) }}" class="inline-block p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="View Full Metrics">📝 Trace Details</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
