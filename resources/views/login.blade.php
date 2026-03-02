<x-guest-layout>
    <div class="mb-10">
        <h2 class="page-title mb-2">Masuk</h2>
        <p class="text-muted">Masukkan email dan kata sandi Anda untuk masuk!</p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 rounded-lg bg-red-500/10 border border-red-500/20 text-red-600 dark:text-red-400 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label class="form-label">Email / Nomor HP</label>
            <input 
                type="text" 
                name="login"
                value="{{ old('login') }}"
                placeholder="Masukkan email atau nomor HP Anda" 
                class="form-input dark:bg-gray-800 dark:border-gray-700 dark:text-white dark:placeholder-gray-400"
                required
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="form-group" x-data="{ showPassword: false }">
            <label class="form-label">Kata Sandi</label>
            <div class="relative">
                <input 
                    :type="showPassword ? 'text' : 'password'" 
                    name="password"
                    placeholder="Masukkan kata sandi Anda" 
                    class="form-input pr-10 dark:bg-gray-800 dark:border-gray-700 dark:text-white dark:placeholder-gray-400"
                    required
                />
                <span 
                    @click="showPassword = !showPassword" 
                    class="absolute right-4 top-1/2 -translate-y-1/2 cursor-pointer text-gray-500 hover:text-primary dark:text-gray-400 dark:hover:text-primary"
                >
                    <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </span>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mb-5 flex items-center justify-between">
            <label for="remember" class="flex cursor-pointer select-none items-center">
                <input type="checkbox" id="remember" name="remember" class="mr-2 rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:ring-offset-gray-800" />
                <span class="text-sm text-gray-700 dark:text-gray-300">Ingat saya</span>
            </label>

            <a href="{{ route('password.request') }}" class="text-sm text-primary hover:underline">
                Lupa kata sandi?
            </a>
        </div>

        <button type="submit" class="btn-primary w-full justify-center">
            Masuk
        </button>

        <div class="mt-6 text-center">
            <p class="text-sm text-muted dark:text-gray-400">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-primary hover:underline">Daftar</a>
            </p>
        </div>
    </form>
</x-guest-layout>
