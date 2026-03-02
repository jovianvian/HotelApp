<x-app-layout>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6 xl:grid-cols-4 2xl:gap-7.5">
        <!-- Welcome Card -->
        <div class="col-span-12 card">
            <h2 class="text-2xl font-bold text-black dark:text-white">Selamat Datang di HotelApp!</h2>
            <p class="mt-2 text-sm text-muted">Nikmati pengalaman menginap terbaik bersama kami.</p>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-12 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5">
        <div class="col-span-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-xl font-bold text-black dark:text-white">Reservasi Saya</h4>
                    <a href="{{ route('login') }}" class="btn-primary">
                        Buat Reservasi Baru
                    </a>
                </div>
                
                <div class="py-12 text-center text-muted">
                    <p class="mb-4">Silakan login untuk melihat riwayat reservasi Anda atau membuat reservasi baru.</p>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary hover:bg-opacity-90">
                        Masuk Akun
                    </a>
                    <a href="{{ route('register') }}" class="ml-4 inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 dark:bg-boxdark dark:text-white dark:border-gray-600 dark:hover:bg-gray-700">
                        Daftar Baru
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
