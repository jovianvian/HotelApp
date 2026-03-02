<x-guest-layout>
    <div class="mb-10">
        <h2 class="page-title mb-2">Verifikasi Pendaftaran</h2>
        <p class="text-muted">
            @if($method === 'whatsapp')
                Kode OTP telah dikirim ke WhatsApp Anda. Silakan masukkan kode tersebut untuk mengaktifkan akun Anda.
            @else
                Tautan verifikasi telah dikirim ke Email Anda. Silakan klik tautan tersebut untuk mengaktifkan akun.
            @endif
        </p>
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

    @if($method === 'whatsapp')
    <form method="POST" action="{{ route('verification.verify_otp') }}">
        @csrf

        <div class="form-group">
            <label class="form-label">Kode OTP</label>
            <input 
                type="text" 
                name="otp"
                placeholder="Masukkan 6 digit kode OTP" 
                class="form-input text-center text-2xl tracking-widest dark:bg-gray-800 dark:border-gray-700 dark:text-white"
                required
                autofocus
                maxlength="6"
            />
            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
        </div>

        <button type="submit" class="btn-primary w-full justify-center">
            Verifikasi Akun
        </button>
    </form>
    @else
        <div class="text-center mb-6">
            <svg class="mx-auto h-12 w-12 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <p class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                Silakan periksa kotak masuk (atau folder spam) Email Anda dan klik tautan verifikasi. Tautan berlaku selama 15 menit.
            </p>
        </div>
    @endif

    <div class="mt-6 text-center">
        <form method="POST" action="{{ route('verification.resend') }}">
            @csrf
            <p class="text-sm text-muted dark:text-gray-400">
                Tidak menerima {{ $method === 'whatsapp' ? 'kode' : 'tautan' }}? 
                <button type="submit" class="text-primary hover:underline bg-transparent border-0 p-0 cursor-pointer">
                    Kirim Ulang
                </button>
            </p>
        </form>
    </div>
    
    <div class="mt-4 text-center">
        <a href="{{ route('login') }}" class="text-sm text-gray-500 hover:text-gray-700 underline bg-transparent border-0 cursor-pointer">
            Kembali ke Bukaan / Login
        </a>
    </div>
</x-guest-layout>
