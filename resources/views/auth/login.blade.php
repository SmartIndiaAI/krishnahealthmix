<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-10 text-center">
        <h2 class="text-3xl font-black text-gray-900 mb-2">Welcome Back</h2>
        <p class="text-gray-400 font-bold tracking-widest text-[10px] uppercase">Sign in to your wellness account</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-6">
            <label for="email" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">Email Identity</label>
            <input id="email" class="block mt-1 w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green transition border font-bold" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="name@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
        </div>

        <!-- Password -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-2 px-1">
                <label for="password" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest">Secret Key</label>
                @if (Route::has('password.request'))
                    <a class="text-[10px] font-black text-krishna-green uppercase tracking-widest hover:underline" href="{{ route('password.request') }}">
                        Recovery?
                    </a>
                @endif
            </div>
            <input id="password" class="block mt-1 w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green transition border font-bold"
                            type="password"
                            name="password"
                            required autocomplete="current-password" 
                            placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
        </div>

        <!-- Remember Me -->
        <div class="block mb-10">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded-lg border-gray-100 text-krishna-green shadow-sm focus:ring-krishna-green focus:ring-offset-0 w-5 h-5 transition" name="remember">
                <span class="ms-3 text-[10px] font-black text-gray-400 uppercase tracking-widest">Stay Logged In</span>
            </label>
        </div>

        <div class="space-y-6">
            <button type="submit" class="w-full bg-krishna-green text-white py-5 rounded-2xl font-black text-xl hover:bg-green-800 transition shadow-2xl shadow-green-900/10 flex items-center justify-center group">
                <span class="mr-3">Sign In</span>
                <svg class="w-6 h-6 group-hover:translate-x-2 transition duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>
            <div class="text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest italic opacity-50 mb-4">— OR —</p>
                <a href="{{ route('register') }}" class="text-xs font-black text-gray-900 uppercase tracking-widest hover:text-krishna-green transition">Create New Identity</a>
            </div>
        </div>
    </form>
</x-guest-layout>
