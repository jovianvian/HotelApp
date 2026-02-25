<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="page-title mb-2">Buat Akun Baru</h2>
        <p class="text-muted">Pilih metode pendaftaran yang Anda inginkan.</p>
    </div>

    <div x-data="{ method: 'email' }">
        <!-- Button Selection -->
        <div class="flex w-full gap-4 mb-6">
            <button 
                @click="method = 'email'" 
                :class="method === 'email' ? 'bg-primary text-white border-primary shadow-md' : 'bg-transparent text-gray-500 border-gray-300 hover:border-primary hover:text-primary hover:bg-blue-50 dark:text-gray-400 dark:border-gray-600 dark:hover:bg-gray-800'"
                class="flex-1 flex items-center justify-center gap-2 px-6 py-3 rounded-lg border-2 font-medium text-sm transition-all duration-200"
            >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                </svg>
                Email
            </button>
            <button 
                @click="method = 'whatsapp'" 
                :class="method === 'whatsapp' ? 'bg-green-600 text-white border-green-600 shadow-md' : 'bg-transparent text-gray-500 border-gray-300 hover:border-green-600 hover:text-green-600 hover:bg-green-50 dark:text-gray-400 dark:border-gray-600 dark:hover:bg-gray-800'"
                class="flex-1 flex items-center justify-center gap-2 px-6 py-3 rounded-lg border-2 font-medium text-sm transition-all duration-200"
            >
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-5 h-5">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                </svg>
                WhatsApp
            </button>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <!-- Hidden Verification Method Input -->
            <input type="hidden" name="verification_method" :value="method">

            <!-- Common Fields -->
            <div class="form-group mb-4">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Nama Lengkap Anda" class="form-input dark:bg-gray-800 dark:border-gray-700 dark:text-white" required />
                <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-2" />
            </div>

            <div class="form-group mb-4">
                <label class="form-label">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" placeholder="Username unik" class="form-input dark:bg-gray-800 dark:border-gray-700 dark:text-white" required />
                <x-input-error :messages="$errors->get('username')" class="mt-2" />
            </div>

            <!-- Email Field (Only show if method is email) -->
            <div x-show="method === 'email'" class="form-group mb-4">
                <label class="form-label">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="form-input dark:bg-gray-800 dark:border-gray-700 dark:text-white" :required="method === 'email'" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- WhatsApp Field (Only show if method is whatsapp) -->
            <div x-show="method === 'whatsapp'" class="form-group mb-4" style="display: none;">
                <label class="form-label">Nomor WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" class="form-input dark:bg-gray-800 dark:border-gray-700 dark:text-white" :required="method === 'whatsapp'" />
                <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
            </div>

            <!-- Password Fields -->
            <div class="form-group mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" placeholder="Minimal 8 karakter" class="form-input dark:bg-gray-800 dark:border-gray-700 dark:text-white" required />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="form-group mb-6">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password" class="form-input dark:bg-gray-800 dark:border-gray-700 dark:text-white" required />
            </div>

            <!-- CAPTCHA -->
            <div class="form-group mb-6">
                <div class="flex justify-center">
                    {!! NoCaptcha::display() !!}
                </div>
                <x-input-error :messages="$errors->get('g-recaptcha-response')" class="mt-2 text-center" />
            </div>

            <button type="submit" class="btn-primary w-full justify-center mb-4">
                Daftar Sekarang
            </button>

            <div class="text-center">
                <p class="text-sm text-muted dark:text-gray-400">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-primary hover:underline font-medium">Masuk disini</a>
                </p>
            </div>
        </form>
    </div>
    
    {!! NoCaptcha::renderJs() !!}
</x-guest-layout>
