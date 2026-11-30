<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-2xl mb-3">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>
        <h2 class="text-xl font-bold text-gray-900">Portal Login Administrator</h2>
        <p class="text-xs text-gray-500 mt-1">Akses khusus untuk Kepala Admin, Admin Biasa, & Staff pengelola SewApart.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-3.5 py-2.5 rounded-xl text-xs mb-4">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email Admin" />
            <x-text-input id="email" class="block mt-1 w-full text-sm rounded-xl" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="admin@sewaapart.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1 w-full text-sm rounded-xl"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between text-xs">
            <label for="remember_me" class="inline-flex items-center text-gray-600 cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                <span class="ms-2">Ingat sesi saya</span>
            </label>
            <a href="{{ route('password.request') }}" class="text-blue-600 hover:text-blue-700 hover:underline">
                Lupa password?
            </a>
        </div>

        <div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-4 rounded-xl text-sm transition-colors shadow-sm">
                Masuk ke Panel Admin
            </button>
        </div>

        <div class="pt-3 border-t border-gray-100 text-center">
            <a href="{{ route('home') }}" class="text-xs text-gray-500 hover:text-blue-600">
                ← Kembali ke Halaman Utama
            </a>
        </div>
    </form>
</x-guest-layout>
