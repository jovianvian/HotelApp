<x-guest-layout>
    <div class="mb-10">
        <h2 class="text-2xl font-bold text-black dark:text-white sm:text-title-xl2">
            Atur Ulang Kata Sandi
        </h2>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
            Buat kata sandi baru untuk akun Anda.
        </p>
    </div>

    @if(session('error'))
        <div class="mb-4 p-4 rounded-lg bg-red-500/10 border border-red-500/20 text-red-600 dark:text-red-400 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ request('email') }}">

        <!-- Email (Readonly for confirmation context) -->
        <div class="mb-4">
            <label class="mb-2.5 block font-medium text-black dark:text-white">Alamat Email</label>
            <div class="relative">
                <input 
                    type="email" 
                    name="email_display"
                    value="{{ request('email') }}"
                    disabled
                    class="w-full rounded-lg border border-stroke bg-gray-100 py-4 pl-6 pr-10 outline-none dark:border-form-strokedark dark:bg-form-input dark:text-gray-400 cursor-not-allowed"
                />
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
            Simpan Kata Sandi
        </button>
    </form>
</x-guest-layout>
