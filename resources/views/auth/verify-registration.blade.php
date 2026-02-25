<x-guest-layout>
    <div class="mb-10">
        <h2 class="page-title mb-2">Verifikasi Pendaftaran</h2>
        <p class="text-muted">
            Kode OTP telah dikirim ke 
            @if(session('method') == 'whatsapp')
                WhatsApp Anda.
            @else
                Email Anda.
            @endif
            Silakan masukkan kode tersebut untuk mengaktifkan akun Anda.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-sm">
            {{ session('success') }}
        </div>
    @endif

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

    <div class="mt-6 text-center">
        <form method="POST" action="{{ route('verification.resend') }}">
            @csrf
            <p class="text-sm text-muted dark:text-gray-400">
                Tidak menerima kode? 
                <button type="submit" class="text-primary hover:underline bg-transparent border-0 p-0 cursor-pointer">
                    Kirim Ulang
                </button>
            </p>
        </form>
    </div>
    
    <div class="mt-4 text-center">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-gray-500 hover:text-gray-700 underline bg-transparent border-0 cursor-pointer">
                Keluar / Ganti Akun
            </button>
        </form>
    </div>
</x-guest-layout>
