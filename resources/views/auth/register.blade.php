<x-guest-layout>
    <div class="mb-10 text-center">
        <h2 class="text-3xl font-black text-gray-900 mb-2">Buat Akun</h2>
        <p class="text-gray-500 font-medium">Bergabunglah dengan komunitas UMKM Lokal</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2 ml-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50/50 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 transition-all duration-300 font-bold text-gray-900 placeholder-gray-300"
                placeholder="Nama Anda">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2 ml-1">Email</label>
            <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50/50 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 transition-all duration-300 font-bold text-gray-900 placeholder-gray-300"
                placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2 ml-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50/50 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 transition-all duration-300 font-bold text-gray-900 placeholder-gray-300"
                placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2 ml-1">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="w-full px-6 py-4 rounded-2xl border-gray-100 bg-gray-50/50 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 transition-all duration-300 font-bold text-gray-900 placeholder-gray-300"
                placeholder="••••••••">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-black text-lg hover:bg-indigo-700 transition-all duration-300 shadow-xl shadow-indigo-100 hover:shadow-indigo-200 transform hover:-translate-y-1">
                Daftar Sekarang
            </button>
        </div>

        <div class="text-center pt-6">
            <p class="text-sm text-gray-500 font-medium">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline">Masuk di sini</a>
            </p>
        </div>
    </form>
</x-guest-layout>
