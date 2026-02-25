<x-guest-layout>
    <div class="mb-10">
        <h2 class="text-2xl font-bold text-black dark:text-white sm:text-title-xl2">
            Verifikasi OTP
        </h2>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
            Masukkan kode OTP yang dikirim ke {{ request('email') ?? 'email/no hp' }} Anda
        </p>
    </div>

    @if(session('error'))
        <div class="mb-4 p-4 rounded-lg bg-red-500/10 border border-red-500/20 text-red-600 dark:text-red-400 text-sm">
            {{ session('error') }}
        </div>
    @endif
    @if(session('success'))
        <div class="mb-4 p-4 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('warning'))
        <div class="mb-4 p-4 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-600 dark:text-amber-400 text-sm">
            {{ session('warning') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.verify_otp') }}">
        @csrf
        <input type="hidden" name="email" value="{{ request('email') }}">

        <!-- OTP Input -->
        <div class="mb-4">
            <label class="mb-2.5 block font-medium text-black dark:text-white">Kode OTP</label>
            <div class="relative">
                <input 
                    type="text" 
                    name="otp"
                    placeholder="Masukkan 6 digit OTP" 
                    class="w-full rounded-lg border border-stroke bg-transparent py-4 pl-6 pr-10 outline-none focus:border-primary focus-visible:shadow-none dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                    required
                />
                <span class="absolute right-4 top-4">
                    <svg class="h-6 w-6 text-body dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </span>
            </div>
        </div>

        <!-- New Password -->
        <div class="mb-4">
            <label class="mb-2.5 block font-medium text-black dark:text-white">Kata Sandi Baru</label>
            <div class="relative">
                <input 
                    type="password" 
                    name="password"
                    placeholder="Buat kata sandi baru" 
                    class="w-full rounded-lg border border-stroke bg-transparent py-4 pl-6 pr-10 outline-none focus:border-primary focus-visible:shadow-none dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                    required
                />
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label class="mb-2.5 block font-medium text-black dark:text-white">Konfirmasi Kata Sandi</label>
            <div class="relative">
                <input 
                    type="password" 
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi baru" 
                    class="w-full rounded-lg border border-stroke bg-transparent py-4 pl-6 pr-10 outline-none focus:border-primary focus-visible:shadow-none dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                    required
                />
            </div>
        </div>

        <button type="submit" class="w-full cursor-pointer rounded-lg border border-primary bg-primary p-4 text-white transition hover:bg-opacity-90">
            Atur Ulang Kata Sandi
        </button>
    </form>
</x-guest-layout>
