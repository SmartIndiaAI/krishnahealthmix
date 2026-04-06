<x-admin-layout>
    @section('title', 'Communication Hub')

    <div class="mb-12">
        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Consumer Inquiries</p>
        <h2 class="text-4xl font-black text-gray-900">Trace Your Prospective Leads</h2>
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
                        <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">Subscriber Identity</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">Narrative</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">Timestamp</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($contacts as $contact)
                    <tr class="hover:bg-gray-50/30 transition">
                        <td class="px-8 py-6">
                            <p class="font-bold text-gray-900">{{ $contact->name }}</p>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $contact->email }}</p>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $contact->phone }}</p>
                        </td>
                        <td class="px-8 py-6 max-w-sm">
                            <p class="text-xs font-black text-krishna-green uppercase tracking-widest mb-1">{{ $contact->subject ?? 'General Inquiry' }}</p>
                            <p class="text-gray-600 font-medium leading-relaxed line-clamp-2">{{ $contact->message }}</p>
                        </td>
                        <td class="px-8 py-6 text-sm text-gray-500 font-medium">
                            {{ $contact->created_at->format('d M Y, H:i') }}
                        </td>
                        <td class="px-8 py-6 text-right">
                             <a href="{{ route('admin.contacts.show', $contact) }}" class="inline-block p-2 text-krishna-green hover:bg-green-50 rounded-lg transition font-black text-[10px] uppercase tracking-widest mr-4" title="Trace Narrative">📖 View Narrative</a>
                             <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="inline-block" onsubmit="return confirm('Secure Delete: Do you wish to remove this lead?')">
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
