<x-guest-layout>
    <div class="mb-10 text-center">
        <h2 class="text-3xl font-black text-gray-900 mb-2">Create Identity</h2>
        <p class="text-gray-400 font-bold tracking-widest text-[10px] uppercase">Join the Krishna wellness collective</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-6">
            <label for="name" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">Full Name</label>
            <input id="name" class="block mt-1 w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green transition border font-bold" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-xs" />
        </div>

        <!-- Email Address -->
        <div class="mb-6">
            <label for="email" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">Email Identity</label>
            <input id="email" class="block mt-1 w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green transition border font-bold" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="john@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
        </div>

        <!-- Password -->
        <div class="mb-6">
            <label for="password" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">Secret Key</label>
            <input id="password" class="block mt-1 w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green transition border font-bold"
                            type="password"
                            name="password"
                            required autocomplete="new-password" 
                            placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-10">
            <label for="password_confirmation" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1 mb-2">Confirm Secret Key</label>
            <input id="password_confirmation" class="block mt-1 w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green transition border font-bold"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" 
                            placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-xs" />
        </div>

        <div class="space-y-6">
            <button type="submit" class="w-full bg-krishna-green text-white py-5 rounded-2xl font-black text-xl hover:bg-green-800 transition shadow-2xl shadow-green-900/10 flex items-center justify-center group">
                <span class="mr-3">Create Account</span>
                <svg class="w-6 h-6 group-hover:translate-x-2 transition duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>
            <div class="text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest italic opacity-50 mb-4">— OR —</p>
                <a href="{{ route('login') }}" class="text-xs font-black text-gray-900 uppercase tracking-widest hover:text-krishna-green transition">Already Have an Identity?</a>
            </div>
        </div>
    </form>
</x-guest-layout>
