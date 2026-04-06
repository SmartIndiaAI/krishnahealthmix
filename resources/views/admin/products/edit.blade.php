<x-admin-layout>
    @section('title', 'Asset Revision')

    <div class="mb-12">
        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Inventory Maintenance</p>
        <h2 class="text-4xl font-black text-gray-900">Modify Identity: {{ $product->name }}</h2>
    </div>

    @if($errors->any())
    <div class="mb-8 bg-red-50 border border-red-100 text-red-700 px-6 py-4 rounded-2xl font-bold">
        <ul>@foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
    </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <!-- Asset Details -->
            <div class="md:col-span-2 space-y-8">
                <div class="bg-white p-10 rounded-[40px] border border-gray-100 shadow-sm">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">Asset Identity</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green transition border font-bold text-lg">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">Detailed Narrative</label>
                            <textarea name="description" rows="6" class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green transition border font-medium text-gray-600 leading-relaxed">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-10 rounded-[40px] border border-gray-100 shadow-sm grid grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">Current Investment Val (INR)</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green transition border font-black text-xl">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">Comparative Market Val (INR)</label>
                        <input type="number" step="0.01" name="old_price" value="{{ old('old_price', $product->old_price) }}" class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green transition border font-bold text-gray-400 line-through">
                    </div>
                </div>
            </div>

            <!-- Asset Options & Image -->
            <div class="space-y-8">
                <div class="bg-white p-10 rounded-[40px] border border-gray-100 shadow-sm">
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-6">Visual Identity Update</label>
                    <div class="mb-6 flex justify-center">
                        <img src="{{ asset($product->image) }}" class="w-24 h-24 object-cover rounded-2xl border border-gray-100 shadow-sm" alt="">
                    </div>
                    <div class="relative bg-gray-50 border-2 border-dashed border-gray-200 rounded-3xl p-8 text-center hover:border-krishna-green transition cursor-pointer group">
                        <input type="file" name="image" class="absolute inset-0 opacity-0 cursor-pointer">
                        <div class="text-4xl mb-4 group-hover:scale-110 transition duration-500">📸</div>
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Replace Asset Portrait</p>
                    </div>
                </div>

                <div class="bg-white p-10 rounded-[40px] border border-gray-100 shadow-sm">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">Stock Availability</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green transition border font-black">
                        </div>
                        <label class="flex items-center space-x-4 p-4 bg-krishna-light rounded-2xl border border-green-100 cursor-pointer">
                            <input type="checkbox" name="featured" value="1" {{ $product->featured ? 'checked' : '' }} class="rounded-lg text-krishna-green focus:ring-0 w-6 h-6">
                            <span class="text-xs font-black text-krishna-green uppercase tracking-widest">Mark as Featured Asset</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gray-900 text-white py-6 rounded-[32px] font-black text-xl hover:bg-black transition shadow-2xl flex items-center justify-center">
                    <span class="mr-3 leading-none">⚙️</span> Update Record
                </button>
                <a href="{{ route('admin.products.index') }}" class="block text-center text-[10px] font-black text-gray-400 uppercase tracking-widest hover:text-gray-600 transition">Discard Modifications</a>
            </div>
        </div>
    </form>
</x-admin-layout>
