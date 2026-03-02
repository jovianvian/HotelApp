<div class="overflow-x-auto">
    <table class="w-full">
        <thead>
            <tr class="bg-gray-2 dark:bg-meta-4">
                <th class="p-2.5 xl:p-4 text-left text-sm font-medium uppercase">Nomor Kamar</th>
                <th class="p-2.5 xl:p-4 text-center text-sm font-medium uppercase">Tipe</th>
                <th class="p-2.5 xl:p-4 text-center text-sm font-medium uppercase">Lantai</th>
                <th class="p-2.5 xl:p-4 text-center text-sm font-medium uppercase">Status Hunian</th>
                <th class="p-2.5 xl:p-4 text-center text-sm font-medium uppercase">Kebersihan</th>
                <th class="p-2.5 xl:p-4 text-center text-sm font-medium uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rooms as $room)
            <tr class="border-b border-stroke dark:border-strokedark hover:bg-gray-50 dark:hover:bg-meta-4/20 transition-colors">
                <td class="p-2.5 xl:p-4">
                    <p class="font-bold text-black dark:text-white">{{ $room->nomor_kamar }}</p>
                </td>
                <td class="p-2.5 xl:p-4 text-center">
                    <p class="text-black dark:text-white text-sm">{{ $room->tipeKamar->nama_tipe ?? '-' }}</p>
                </td>
                <td class="p-2.5 xl:p-4 text-center">
                    <p class="text-black dark:text-white">{{ $room->lantai }}</p>
                </td>
                <td class="p-2.5 xl:p-4 text-center">
                    @php
                        $statusColor = match($room->status_ketersediaan) {
                            'AVAILABLE' => 'bg-success/10 text-success',
                            'OCCUPIED' => 'bg-danger/10 text-danger',
                            'OUT_OF_ORDER' => 'bg-warning/10 text-warning',
                            default => 'bg-primary/10 text-primary'
                        };
                    @endphp
                    <span class="inline-flex rounded-full py-1 px-3 text-xs font-medium {{ $statusColor }}">
                        {{ $room->status_ketersediaan }}
                    </span>
                </td>
                <td class="p-2.5 xl:p-4 text-center">
                    @php
                        $cleanColor = match($room->status_hk) {
                            'CLEAN', 'INSPECTED' => 'bg-success/10 text-success',
                            'DIRTY' => 'bg-danger/10 text-danger',
                            'CLEANING' => 'bg-warning/10 text-warning',
                            default => 'bg-primary/10 text-primary'
                        };
                    @endphp
                    <span class="inline-flex rounded-full py-1 px-3 text-xs font-medium {{ $cleanColor }}">
                        {{ $room->status_hk }}
                    </span>
                </td>
                <td class="p-2.5 xl:p-4 text-center">
                    @if($room->status_hk == 'DIRTY')
                        @if(Auth::user()->hasRole(['Housekeeping', 'Admin', 'Super Admin', 'Admin Operasional']))
                        <form action="{{ route('housekeeping.status.update', $room->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status_hk" value="CLEANING">
                            <button type="submit"
                                class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-warning/10 text-warning hover:bg-warning hover:text-white transition-colors border border-warning/30"
                                title="Mulai Bersihkan">
                                🧹 Mulai Bersihkan
                            </button>
                        </form>
                        @endif
                    @elseif($room->status_hk == 'CLEANING')
                        @if(Auth::user()->hasRole(['Housekeeping', 'Admin', 'Super Admin', 'Admin Operasional']))
                        <form action="{{ route('housekeeping.status.update', $room->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status_hk" value="CLEAN">
                            <button type="submit"
                                class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-success/10 text-success hover:bg-success hover:text-white transition-colors border border-success/30"
                                title="Tandai Bersih">
                                ✓ Selesai
                            </button>
                        </form>
                        @endif
                    @elseif($room->status_hk == 'CLEAN')
                        @if(Auth::user()->hasRole(['Manager', 'Admin', 'Super Admin', 'Admin Operasional']))
                        <form action="{{ route('housekeeping.status.update', $room->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status_hk" value="INSPECTED">
                            <button type="submit"
                                class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-primary/10 text-primary hover:bg-primary hover:text-white transition-colors border border-primary/30"
                                title="Verifikasi">
                                🔍 Verifikasi
                            </button>
                        </form>
                        @elseif(Auth::user()->hasRole('Housekeeping'))
                            <span class="inline-flex rounded-full bg-warning/10 py-1 px-3 text-xs font-medium text-warning">Menunggu Manager</span>
                        @endif
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>