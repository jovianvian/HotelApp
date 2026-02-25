<x-app-layout>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6 xl:grid-cols-4 2xl:gap-7.5">
        <!-- Welcome Card -->
        <div class="col-span-12 rounded-sm border border-stroke bg-white py-6 px-7.5 shadow-default dark:border-strokedark dark:bg-boxdark">
            <h2 class="text-2xl font-bold text-black dark:text-white">Selamat Datang, {{ Auth::user()->nama_lengkap }}!</h2>
            <p class="mt-2 text-sm">Kelola reservasi Anda dengan mudah di sini.</p>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-12 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5">
        <div class="col-span-12">
            <div class="rounded-sm border border-stroke bg-white px-5 pt-6 pb-2.5 shadow-default dark:border-strokedark dark:bg-boxdark sm:px-7.5 xl:pb-1">
                <div class="mb-6 flex justify-between items-center">
                    <div>
                        <h4 class="text-xl font-bold text-black dark:text-white">Reservasi Saya</h4>
                    </div>
                    <a href="{{ route('kamar.index') }}" class="inline-flex items-center justify-center rounded-md bg-primary py-2 px-6 text-center font-medium text-white hover:bg-opacity-90 lg:px-8 xl:px-10">
                        Buat Reservasi Baru
                    </a>
                </div>
                
                @if($activeReservations->count() > 0)
                <div class="flex flex-col">
                    <div class="grid grid-cols-3 rounded-sm bg-gray-2 dark:bg-meta-4 sm:grid-cols-5">
                        <div class="p-2.5 xl:p-5">
                            <h5 class="text-sm font-medium uppercase xsm:text-base">Kamar</h5>
                        </div>
                        <div class="p-2.5 text-center xl:p-5">
                            <h5 class="text-sm font-medium uppercase xsm:text-base">Check-In</h5>
                        </div>
                        <div class="p-2.5 text-center xl:p-5">
                            <h5 class="text-sm font-medium uppercase xsm:text-base">Check-Out</h5>
                        </div>
                        <div class="hidden p-2.5 text-center sm:block xl:p-5">
                            <h5 class="text-sm font-medium uppercase xsm:text-base">Status</h5>
                        </div>
                        <div class="hidden p-2.5 text-center sm:block xl:p-5">
                            <h5 class="text-sm font-medium uppercase xsm:text-base">Aksi</h5>
                        </div>
                    </div>

                    @foreach($activeReservations as $booking)
                    <div class="grid grid-cols-3 border-b border-stroke dark:border-strokedark sm:grid-cols-5">
                        <div class="flex items-center gap-3 p-2.5 xl:p-5">
                            <p class="text-black dark:text-white">{{ $booking->kamar->tipeKamar->nama_tipe ?? 'Kamar Standar' }}</p>
                        </div>

                        <div class="flex items-center justify-center p-2.5 xl:p-5">
                            <p class="text-black dark:text-white">{{ $booking->tanggal_checkin }}</p>
                        </div>

                        <div class="flex items-center justify-center p-2.5 xl:p-5">
                            <p class="text-black dark:text-white">{{ $booking->tanggal_checkout }}</p>
                        </div>

                        <div class="hidden items-center justify-center p-2.5 sm:flex xl:p-5">
                            <p class="inline-flex rounded-full bg-opacity-10 py-1 px-3 text-sm font-medium {{ $booking->status_reservasi == 'DISETUJUI' ? 'bg-success text-success' : ($booking->status_reservasi == 'PENDING' ? 'bg-warning text-warning' : 'bg-danger text-danger') }}">
                                {{ $booking->status_reservasi }}
                            </p>
                        </div>

                        <div class="hidden items-center justify-center p-2.5 sm:flex xl:p-5">
                            <a href="{{ route('reservasi.show', $booking->id) }}" class="text-primary hover:underline">Detail</a>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="py-6 text-center text-gray-500">
                    Belum ada reservasi aktif.
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
