<div class="overflow-x-auto">
    <table class="w-full table-auto">
        <thead>
            <tr class="bg-gray-2 text-left dark:bg-meta-4">
                <th class="min-w-[150px] py-4 px-4 font-medium text-black dark:text-white xl:pl-11">
                    Tamu
                </th>
                <th class="min-w-[120px] py-4 px-4 font-medium text-black dark:text-white">
                    Kode Booking
                </th>
                <th class="py-4 px-4 font-medium text-black dark:text-white">
                    Tipe Kamar
                </th>
                <th class="py-4 px-4 font-medium text-black dark:text-white">
                    Aksi
                </th>
            </tr>
        </thead>
        <tbody>
            @forelse($arrivals as $arrival)
            <tr>
                <td class="border-b border-[#eee] py-5 px-4 pl-9 dark:border-strokedark xl:pl-11">
                    <h5 class="font-medium text-black dark:text-white">{{ $arrival->user->nama_lengkap ?? 'Guest' }}</h5>
                    <p class="text-xs text-body dark:text-bodydark">{{ $arrival->user->no_hp ?? '-' }}</p>
                </td>
                <td class="border-b border-[#eee] py-5 px-4 dark:border-strokedark">
                    <p class="text-black dark:text-white font-mono text-sm">{{ $arrival->kode_booking }}</p>
                </td>
                <td class="border-b border-[#eee] py-5 px-4 dark:border-strokedark">
                    <p class="text-black dark:text-white">
                        {{ $arrival->reservasiKamars->first()->kamar->tipeKamar->nama_tipe ?? '-' }}
                        <span class="text-xs text-gray-500 block">Kamar: {{ $arrival->reservasiKamars->first()->kamar->nomor_kamar ?? 'Unassigned' }}</span>
                    </p>
                </td>
                <td class="border-b border-[#eee] py-5 px-4 dark:border-strokedark">
                    <a href="{{ route('reservasi.show', $arrival->id) }}" class="text-primary hover:underline">
                        Proses Check-In
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="py-5 px-4 text-center text-gray-500">
                    Tidak ada tamu yang akan check-in hari ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>