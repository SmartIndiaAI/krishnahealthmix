<x-admin-layout>
    @section('title', 'Communication Deep Dive')

    <div class="mb-12 flex justify-between items-end">
        <div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Consumer Narrative Inspection</p>
            <h2 class="text-4xl font-black text-gray-900">Inquiry Origin: {{ $contact->name }}</h2>
        </div>
        <a href="{{ route('admin.contacts.index') }}" class="text-xs font-black text-gray-400 uppercase tracking-widest hover:text-gray-600 transition underline underline-offset-8">← Return to Inquiries</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Message Content -->
        <div class="lg:col-span-2">
            <div class="bg-white p-12 rounded-[40px] border border-gray-100 shadow-sm">
                <div class="mb-10 flex justify-between items-start border-b border-gray-50 pb-8">
                    <div>
                        <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Subject Context</h3>
                        <p class="text-2xl font-black text-krishna-green">{{ $contact->subject ?? 'General Inquiry' }}</p>
                    </div>
                    @if(!$contact->viewed)
                        <span class="bg-blue-50 text-blue-600 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest border border-blue-100">Newly Discovered</span>
                    @else
                        <span class="bg-gray-50 text-gray-400 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest border border-gray-100">Archived Audit</span>
                    @endif
                </div>

                <div class="space-y-6">
                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest px-1">Detailed Narrative</h3>
                    <div class="bg-gray-50/50 p-10 rounded-[32px] border border-gray-50 text-gray-700 font-medium leading-relaxed italic text-lg shadow-inner">
                        "{{ $contact->message }}"
                    </div>
                </div>
            </div>
        </div>

        <!-- Sender Profile -->
        <div class="space-y-8">
            <div class="bg-white p-10 rounded-[40px] border border-gray-100 shadow-sm">
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-8">Sender Identity Profile</h3>
                <div class="space-y-8">
                    <div class="flex items-center space-x-6">
                        <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center text-2xl border border-blue-100 shadow-sm shadow-blue-900/5">👤</div>
                        <div>
                            <p class="font-black text-xl text-gray-900 leading-none mb-1">{{ $contact->name }}</p>
                            <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Subscriber Role</p>
                        </div>
                    </div>
                    
                    <div class="pt-8 border-t border-gray-50 space-y-6">
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Email Identity</p>
                            <p class="font-bold text-gray-900">{{ $contact->email }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Contact Protocol</p>
                            <p class="font-bold text-gray-900">{{ $contact->phone ?? 'Unlisted' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gray-900 p-10 rounded-[40px] shadow-2xl text-white">
                <div class="text-center">
                    <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest mb-2">Discovery Timestamp</p>
                    <p class="font-bold text-gray-300 mb-8">{{ $contact->created_at->format('d M Y, H:i:s') }}</p>
                    
                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Secure Delete: Do you wish to remove this record from the grid?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600/20 border border-red-900/50 text-red-500 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-red-600 hover:text-white transition group flex items-center justify-center">
                             <span class="mr-3 group-hover:scale-125 transition duration-500">🗑️</span> Secure Delete Record
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
