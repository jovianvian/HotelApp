<x-app-layout>
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-title-md2 font-bold text-black dark:text-white">
            Detail Kamar
        </h2>
        <nav>
            <ol class="flex items-center gap-2">
                <li><a class="font-medium" href="{{ route('dashboard') }}">Dashboard /</a></li>
                <li><a class="font-medium" href="{{ route('kamar.index') }}">Katalog /</a></li>
                <li class="font-medium text-primary">Kamar {{ $kamar->nomor_kamar }}</li>
            </ol>
        </nav>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Room Image/Visual -->
        <div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark overflow-hidden">
            <div class="h-80 bg-gray-200 dark:bg-meta-4 flex items-center justify-center relative">
                @if($kamar->tipeKamar->foto)
                    <img src="{{ asset('storage/' . $kamar->tipeKamar->foto) }}" alt="{{ $kamar->tipeKamar->nama_tipe }}" class="w-full h-full object-cover">
                @else
                    <span class="text-6xl text-gray-400">🏨</span>
                @endif
                <div class="absolute top-4 right-4 bg-primary text-white text-sm font-bold px-3 py-1 rounded">
                    {{ $kamar->tipeKamar->nama_tipe }}
                </div>
            </div>
        </div>

        <!-- Room Details -->
        <div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark p-6">
            <h3 class="mb-4 text-2xl font-bold text-black dark:text-white">
                Kamar {{ $kamar->nomor_kamar }}
            </h3>
            
            <div class="mb-6">
                <p class="text-3xl font-bold text-primary">
                    Rp {{ number_format($kamar->tipeKamar->harga_dasar, 0, ',', '.') }}
                    <span class="text-base font-normal text-body">/ malam</span>
                </p>
            </div>

            <div class="mb-6">
                <h4 class="mb-2 font-semibold text-black dark:text-white">Deskripsi</h4>
                <p class="text-body">{{ $kamar->tipeKamar->deskripsi ?: 'Tidak ada deskripsi tersedia.' }}</p>
            </div>

            <div class="mb-6">
                <h4 class="mb-2 font-semibold text-black dark:text-white">Fasilitas</h4>
                <div class="flex flex-wrap gap-2">
                    @forelse($kamar->tipeKamar->fasilitas as $fasilitas)
                        <span class="inline-block rounded bg-gray-2 py-1 px-3 text-sm font-medium dark:bg-meta-4 text-black dark:text-white">
                            ✨ {{ $fasilitas->nama_fasilitas }}
                        </span>
                    @empty
                        <span class="text-body italic">Tidak ada fasilitas khusus.</span>
                    @endforelse
                </div>
            </div>

            <div class="mb-6">
                <h4 class="mb-2 font-semibold text-black dark:text-white">Detail Lainnya</h4>
                <ul class="list-disc pl-5 text-body">
                    <li>Kapasitas: {{ $kamar->tipeKamar->kapasitas }} Orang</li>
                    <li>Lantai: {{ $kamar->lantai }}</li>
                </ul>
            </div>

            <div class="flex gap-4">
                <a href="{{ route('reservasi.index', ['action' => 'create', 'kamar_id' => $kamar->id]) }}" class="flex-1 text-center justify-center rounded bg-primary py-3 px-6 font-medium text-gray hover:bg-opacity-90">
                    Booking Sekarang
                </a>
                <a href="{{ route('kamar.index') }}" class="flex-1 text-center justify-center rounded border border-stroke py-3 px-6 font-medium text-black hover:shadow-1 dark:border-strokedark dark:text-white">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
