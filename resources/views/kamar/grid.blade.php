<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    @forelse($kamars as $kamar)
        <div class="group relative rounded-lg border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark overflow-hidden hover:shadow-lg transition-all duration-300">
            <!-- Image Area -->
            <div class="relative h-60 bg-gray-200 dark:bg-meta-4 flex items-center justify-center overflow-hidden">
                @if($kamar->tipeKamar->foto)
                    <img src="{{ asset('storage/' . $kamar->tipeKamar->foto) }}" alt="{{ $kamar->tipeKamar->nama_tipe }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                @else
                    <span class="text-6xl text-gray-400 group-hover:scale-110 transition-transform duration-500">🏨</span>
                @endif
                
                <!-- Overlay Gradient -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                <!-- Type Badge & Status -->
                <div class="absolute top-4 right-4 z-10 flex flex-col items-end gap-2">
                    <span class="bg-primary text-white text-xs font-bold px-3 py-1 rounded-full shadow-md uppercase tracking-wide">
                        {{ $kamar->tipeKamar->nama_tipe }}
                    </span>
                    @if(in_array($kamar->status_hk, ['DIRTY', 'CLEANING']))
                    <span class="bg-warning text-white text-xs font-bold px-3 py-1 rounded-full shadow-md uppercase tracking-wide">
                        Sedang Dalam Pembersihan
                    </span>
                    @endif
                </div>
            </div>

            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h4 class="text-xl font-bold text-black dark:text-white group-hover:text-primary transition-colors">
                            Kamar {{ $kamar->nomor_kamar }}
                        </h4>
                        <div class="flex items-center gap-2 mt-1 text-sm text-body dark:text-bodydark">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            Lantai {{ $kamar->lantai }}
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-lg font-bold text-primary">
                            Rp {{ number_format($kamar->tipeKamar->harga_dasar, 0, ',', '.') }}
                        </div>
                        <div class="text-xs text-body dark:text-bodydark">/ malam</div>
                    </div>
                </div>

                <div class="flex items-center gap-1 text-sm font-medium text-black dark:text-white bg-gray-100 dark:bg-meta-4 px-2 py-1 rounded w-fit mb-4">
                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    {{ $kamar->tipeKamar->kapasitas }} Orang
                </div>

                <p class="mb-5 text-sm text-body dark:text-bodydark line-clamp-2">
                    {{ $kamar->tipeKamar->deskripsi ?: 'Nikmati kenyamanan menginap dengan fasilitas lengkap dan pelayanan terbaik.' }}
                </p>
                
                <!-- Facilities -->
                <div class="mb-6">
                    <div class="flex flex-wrap gap-2">
                        @foreach($kamar->tipeKamar->fasilitas->take(3) as $fasilitas)
                            <span class="inline-flex items-center gap-1 rounded bg-gray-50 border border-gray-100 py-1 px-2.5 text-xs font-medium text-bodydark1 dark:bg-meta-4 dark:border-strokedark dark:text-white">
                                <span>✨</span> {{ $fasilitas->nama_fasilitas }}
                            </span>
                        @endforeach
                        @if($kamar->tipeKamar->fasilitas->count() > 3)
                            <span class="inline-flex items-center rounded bg-gray-50 border border-gray-100 py-1 px-2.5 text-xs font-medium text-primary dark:bg-meta-4 dark:border-strokedark">
                                +{{ $kamar->tipeKamar->fasilitas->count() - 3 }}
                            </span>
                        @endif
                    </div>
                </div>

                <a href="{{ route('kamar.show', $kamar->id) }}" class="flex w-full items-center justify-center gap-2 rounded-md bg-primary py-3 px-4 text-center font-medium text-white hover:bg-opacity-90 transition-all shadow-md hover:shadow-lg transform active:scale-95">
                    Lihat Detail & Pesan
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full flex flex-col items-center justify-center py-20 bg-white dark:bg-boxdark rounded-lg border border-stroke dark:border-strokedark">
            <div class="w-20 h-20 bg-gray-100 dark:bg-meta-4 rounded-full flex items-center justify-center mb-4">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-black dark:text-white mb-2">Kamar Tidak Ditemukan</h3>
            <p class="text-body dark:text-bodydark text-center max-w-md">Maaf, tidak ada kamar yang sesuai dengan kriteria pencarian Anda. Coba ubah filter atau kata kunci pencarian.</p>
        </div>
    @endforelse
</div>

<div class="mt-8">
    {{ $kamars->withQueryString()->links() }}
</div>
