<x-guest-layout>
    <div class="mb-10">
        <h2 class="text-2xl font-bold text-black dark:text-white sm:text-title-xl2">
            Lupa Kata Sandi
        </h2>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
            Masukkan email Anda untuk mengatur ulang kata sandi.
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

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        
        <!-- Tab Switcher (Email / WhatsApp) -->
        <div class="mb-6 flex gap-4 border-b border-stroke dark:border-strokedark pb-2" x-data="{ method: 'email' }">
            <label class="cursor-pointer">
                <input type="radio" name="method" value="email" class="peer sr-only" checked @click="method = 'email'">
                <span class="text-sm font-medium text-gray-500 hover:text-primary peer-checked:text-primary peer-checked:border-b-2 peer-checked:border-primary pb-2">Email</span>
            </label>
            <label class="cursor-pointer">
                <input type="radio" name="method" value="whatsapp" class="peer sr-only" @click="method = 'whatsapp'">
                <span class="text-sm font-medium text-gray-500 hover:text-primary peer-checked:text-primary peer-checked:border-b-2 peer-checked:border-primary pb-2">WhatsApp</span>
            </label>
        </div>
        
        <!-- Email Input -->
        <div class="mb-4" id="email-group">
            <label class="mb-2.5 block font-medium text-black dark:text-white">Alamat Email</label>
            <div class="relative">
                <input 
                    type="email" 
                    name="email"
                    placeholder="Masukkan email Anda" 
                    class="w-full rounded-lg border border-stroke bg-transparent py-4 pl-6 pr-10 outline-none focus:border-primary focus-visible:shadow-none dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                />
                <span class="absolute right-4 top-4">
                    <svg class="h-6 w-6 text-body dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </span>
            </div>
        </div>

        <!-- WA Input (Hidden by default, toggle with JS) -->
        <div class="mb-4 hidden" id="whatsapp-group">
            <label class="mb-2.5 block font-medium text-black dark:text-white">Nomor WhatsApp</label>
            <div class="relative">
                <input 
                    type="text" 
                    name="whatsapp"
                    placeholder="cth. 08123456789" 
                    class="w-full rounded-lg border border-stroke bg-transparent py-4 pl-6 pr-10 outline-none focus:border-primary focus-visible:shadow-none dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                />
                <span class="absolute right-4 top-4">
                    <svg class="h-6 w-6 text-body dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                </span>
            </div>
        </div>

        <script>
            // Simple vanilla JS to toggle fields
            document.addEventListener('DOMContentLoaded', () => {
                const radios = document.querySelectorAll('input[name="method"]');
                const emailGroup = document.getElementById('email-group');
                const waGroup = document.getElementById('whatsapp-group');
                
                radios.forEach(radio => {
                    radio.addEventListener('change', (e) => {
                        if (e.target.value === 'email') {
                            emailGroup.classList.remove('hidden');
                            waGroup.classList.add('hidden');
                        } else {
                            emailGroup.classList.add('hidden');
                            waGroup.classList.remove('hidden');
                        }
                    });
                });
            });
        </script>

        <button type="submit" class="w-full cursor-pointer rounded-lg border border-primary bg-primary p-4 text-white transition hover:bg-opacity-90">
            Kirim Link Reset
        </button>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Ingat kata sandi Anda? 
                <a href="{{ route('login') }}" class="text-primary hover:underline">Masuk</a>
            </p>
        </div>
    </form>
</x-guest-layout>
