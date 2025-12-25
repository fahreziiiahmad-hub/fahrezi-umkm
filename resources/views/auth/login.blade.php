<x-guest-layout>
    <div class="mb-10 text-center">
        <h2 class="text-3xl font-black text-gray-900 mb-2">Selamat Datang</h2>
        <p class="text-gray-500 font-medium">Silakan masuk ke akun Anda</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2 ml-1">Email</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50/50 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 transition-all duration-300 font-bold text-gray-900 placeholder-gray-300"
                placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-2 ml-1">
                <label for="password" class="block text-xs font-black uppercase tracking-widest text-gray-400">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-bold text-indigo-600 hover:text-indigo-700 transition" href="{{ route('password.request') }}">
                        Lupa?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50/50 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 transition-all duration-300 font-bold text-gray-900 placeholder-gray-300"
                placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center ml-1">
            <input id="remember_me" type="checkbox" name="remember" 
                class="w-5 h-5 rounded-lg border-gray-200 text-indigo-600 shadow-sm focus:ring-indigo-500 transition-all duration-300">
            <span class="ms-3 text-sm text-gray-500 font-medium">{{ __('Ingat saya') }}</span>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-black text-lg hover:bg-indigo-700 transition-all duration-300 shadow-xl shadow-indigo-100 hover:shadow-indigo-200 transform hover:-translate-y-1">
                Masuk Sekarang
            </button>
        </div>

        <div class="text-center pt-6">
            <p class="text-sm text-gray-500 font-medium">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-indigo-600 font-bold hover:underline">Daftar Gratis</a>
            </p>
        </div>
    </form>
</x-guest-layout>
