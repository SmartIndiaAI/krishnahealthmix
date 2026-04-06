<x-guest-layout>
    <div class="mb-10 text-center">
        <div class="inline-flex items-center space-x-3 mb-6 bg-red-50 px-4 py-2 rounded-full border border-red-100">
            <span class="w-2 h-2 bg-red-600 rounded-full animate-pulse"></span>
            <span class="text-[10px] font-black text-red-600 uppercase tracking-widest leading-none mt-0.5">Secure Admin Portal</span>
        </div>
        <h2 class="text-3xl font-black text-gray-900 mb-2">Management Access</h2>
        <p class="text-gray-400 font-bold tracking-widest text-[10px] uppercase">Authorized personnel only</p>
    </div>

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-6">
            <label for="email" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">Admin Identity</label>
            <input id="email" class="block mt-1 w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-red-600 focus:border-red-600 transition border font-bold" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="admin@krishnahealth.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
        </div>

        <!-- Password -->
        <div class="mb-12">
            <label for="password" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">Security Key</label>
            <input id="password" class="block mt-1 w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-red-600 focus:border-red-600 transition border font-bold"
                            type="password"
                            name="password"
                            required autocomplete="current-password" 
                            placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
        </div>

        <div class="space-y-6">
            <button type="submit" class="w-full bg-gray-900 text-white py-5 rounded-2xl font-black text-xl hover:bg-black transition shadow-2xl flex items-center justify-center group">
                <span class="mr-3">Unlock Dashboard</span>
                <svg class="w-6 h-6 group-hover:translate-x-2 transition duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </button>
            <div class="text-center">
                 <a href="{{ route('home') }}" class="text-[10px] font-black text-gray-400 uppercase tracking-widest hover:text-krishna-green transition">Return to Storefront</a>
            </div>
        </div>
    </form>
</x-guest-layout>
