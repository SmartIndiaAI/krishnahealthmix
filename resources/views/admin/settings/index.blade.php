<x-admin-layout>
    @section('title', 'Gateway & Mail Control')

    <div class="mb-12">
        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">System Modification</p>
        <h2 class="text-4xl font-black text-gray-900">Override System Secrets</h2>
    </div>

    @if(session('success'))
    <div class="mb-8 bg-green-50 border border-green-100 text-green-700 px-6 py-4 rounded-2xl font-bold flex items-center">
        <span class="mr-3">✨</span> {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Razorpay Config -->
            <div class="bg-white p-10 rounded-[40px] border border-gray-100 shadow-sm border-t-4 border-t-krishna-green">
                <div class="inline-flex items-center space-x-3 mb-8 bg-green-50 px-4 py-2 rounded-full border border-green-100">
                    <span class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-black text-green-600 uppercase tracking-widest leading-none mt-0.5">Razorpay Live Gateway</span>
                </div>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">API PUBLIC KEY</label>
                        <input type="text" name="razorpay_key" value="{{ $settings['razorpay_key'] ?? '' }}" class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green transition border font-mono text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">API SECRET KEY</label>
                        <input type="password" name="razorpay_secret" value="{{ $settings['razorpay_secret'] ?? '' }}" class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green transition border font-mono text-xs">
                    </div>
                </div>
            </div>

            <!-- SMTP Config -->
            <div class="bg-white p-10 rounded-[40px] border border-gray-100 shadow-sm border-t-4 border-t-blue-600">
                <div class="inline-flex items-center space-x-3 mb-8 bg-blue-50 px-4 py-2 rounded-full border border-blue-100">
                    <span class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest leading-none mt-0.5">SMTP Post-Office Bridge</span>
                </div>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">SMTP HOSTIDENTITY</label>
                        <input type="text" name="smtp_host" value="{{ $settings['smtp_host'] ?? '' }}" class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-blue-600 transition border font-mono text-xs">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">PORT</label>
                            <input type="text" name="smtp_port" value="{{ $settings['smtp_port'] ?? '' }}" class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-blue-600 transition border font-mono text-xs">
                        </div>
                        <div>
                             <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">ENCRYPTION</label>
                             <input type="text" name="smtp_encryption" value="{{ $settings['smtp_encryption'] ?? 'tls' }}" class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-blue-600 transition border font-mono text-xs">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">SMTP USERNAME</label>
                        <input type="text" name="smtp_user" value="{{ $settings['smtp_user'] ?? '' }}" class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-blue-600 transition border font-mono text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">SMTP SECRETPASS</label>
                        <input type="password" name="smtp_pass" value="{{ $settings['smtp_pass'] ?? '' }}" class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-blue-600 transition border font-mono text-xs">
                    </div>
                </div>
            </div>

            <!-- Admin Email -->
            <div class="bg-gray-900 p-10 rounded-[40px] border border-gray-100 shadow-sm col-span-1 md:col-span-2 shadow-2xl">
                 <div class="flex justify-between items-center">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">Master Administrator Email Identity</label>
                        <input type="email" name="admin_email" value="{{ $settings['admin_email'] ?? '' }}" class="w-96 bg-white/5 border-white/10 rounded-2xl p-4 focus:ring-2 focus:ring-white/20 transition border text-white font-bold text-sm">
                        <p class="mt-4 text-[10px] font-black text-gray-500 uppercase tracking-widest">This identity is used for all system-wide confirmation notifications.</p>
                    </div>
                    <button type="submit" class="bg-white text-gray-900 px-10 py-5 rounded-3xl font-black text-xl hover:bg-gray-100 transition shadow-2xl flex items-center">
                        <span class="mr-3 leading-none">💾</span> Commit Changes
                    </button>
                 </div>
            </div>
        </div>
    </form>
</x-admin-layout>
