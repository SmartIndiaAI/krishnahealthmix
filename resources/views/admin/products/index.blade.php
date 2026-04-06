<x-admin-layout>
    @section('title', 'Asset Inventory')

    <div class="flex justify-between items-end mb-12">
        <div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Product Management</p>
            <h2 class="text-4xl font-black text-gray-900">Manage Your Assets</h2>
        </div>
        <a href="{{ route('admin.products.create') }}" class="bg-krishna-green text-white px-8 py-4 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-green-800 transition shadow-xl shadow-green-900/10 flex items-center">
            <span class="mr-3 text-xl leading-none">+</span> Add New Asset
        </a>
    </div>

    @if(session('success'))
    <div class="mb-8 bg-green-50 border border-green-100 text-green-700 px-6 py-4 rounded-2xl font-bold flex items-center">
        <span class="mr-3">✨</span> {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50/50">
                        <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">Visual</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">Asset Name</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">Price Point</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">Inventory</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($products as $product)
                    <tr class="hover:bg-gray-50/30 transition">
                        <td class="px-8 py-6">
                            <img src="{{ asset($product->image) }}" class="w-16 h-16 object-cover rounded-xl border border-gray-100" alt="">
                        </td>
                        <td class="px-8 py-6">
                            <p class="font-bold text-gray-900">{{ $product->name }}</p>
                            @if($product->featured)
                            <span class="text-[10px] font-black text-krishna-green uppercase tracking-widest">Featured</span>
                            @endif
                        </td>
                        <td class="px-8 py-6">
                            <p class="font-black text-gray-900">₹{{ $product->price }}</p>
                            @if($product->old_price)
                            <p class="text-xs text-gray-400 line-through">₹{{ $product->old_price }}</p>
                            @endif
                        </td>
                        <td class="px-8 py-6">
                            <span class="bg-gray-100 px-3 py-1.5 rounded-lg text-xs font-bold text-gray-600">Stock: {{ $product->stock }}</span>
                        </td>
                        <td class="px-8 py-6 text-right space-x-3">
                            <a href="{{ route('admin.products.edit', $product) }}" class="inline-block p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Modify Asset">📝</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline-block" onsubmit="return confirm('Secure Delete: Are you absolutely sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition" title="Secure Delete">🗑️</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
