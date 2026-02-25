<div class="flex flex-col">
    <div class="grid grid-cols-3 rounded-sm bg-gray-2 dark:bg-meta-4 sm:grid-cols-6">
        <div class="p-2.5 xl:p-5">
            <h5 class="text-sm font-medium uppercase xsm:text-base">Nomor Kamar</h5>
        </div>
        <div class="p-2.5 text-center xl:p-5">
            <h5 class="text-sm font-medium uppercase xsm:text-base">Tipe</h5>
        </div>
        <div class="p-2.5 text-center xl:p-5">
            <h5 class="text-sm font-medium uppercase xsm:text-base">Lantai</h5>
        </div>
        <div class="p-2.5 text-center xl:p-5">
            <h5 class="text-sm font-medium uppercase xsm:text-base">Status Hunian</h5>
        </div>
        <div class="p-2.5 text-center xl:p-5">
            <h5 class="text-sm font-medium uppercase xsm:text-base">Kebersihan</h5>
        </div>
        <div class="hidden p-2.5 text-center sm:block xl:p-5">
            <h5 class="text-sm font-medium uppercase xsm:text-base">Aksi</h5>
        </div>
    </div>

    @foreach($rooms as $room)
    <div class="grid grid-cols-3 border-b border-stroke dark:border-strokedark sm:grid-cols-6 hover:bg-gray-50 dark:hover:bg-meta-4/20 transition-colors">
        <div class="flex items-center gap-3 p-2.5 xl:p-5">
            <p class="font-bold text-black dark:text-white">{{ $room->nomor_kamar }}</p>
        </div>

        <div class="flex items-center justify-center p-2.5 xl:p-5">
            <p class="text-black dark:text-white text-sm">{{ $room->tipeKamar->nama_tipe ?? '-' }}</p>
        </div>

        <div class="flex items-center justify-center p-2.5 xl:p-5">
            <p class="text-black dark:text-white">{{ $room->lantai }}</p>
        </div>

        <div class="flex items-center justify-center p-2.5 xl:p-5">
            @php
                $statusColor = match($room->status) {
                    'TERSEDIA' => 'bg-success text-success',
                    'DIBOOKING' => 'bg-warning text-warning',
                    'DITEMPATI' => 'bg-danger text-danger',
                    'PERAWATAN' => 'bg-black text-black dark:bg-white dark:text-white',
                    default => 'bg-primary text-primary'
                };
            @endphp
            <span class="inline-flex rounded-full bg-opacity-10 py-1 px-3 text-xs font-medium {{ $statusColor }}">
                {{ $room->status }}
            </span>
        </div>

        <div class="flex items-center justify-center p-2.5 xl:p-5">
            @php
                $cleanColor = match($room->status_kebersihan) {
                    'BERSIH' => 'bg-success text-success',
                    'KOTOR' => 'bg-danger text-danger',
                    'PERBAIKAN' => 'bg-warning text-warning',
                    default => 'bg-primary text-primary'
                };
            @endphp
            <span class="inline-flex rounded-full bg-opacity-10 py-1 px-3 text-xs font-medium {{ $cleanColor }}">
                {{ $room->status_kebersihan }}
            </span>
        </div>

        <div class="hidden items-center justify-center gap-2 p-2.5 sm:flex xl:p-5">
            @if($room->status_kebersihan === 'KOTOR')
            <form action="{{ route('housekeeping.status.update', $room->id) }}" method="POST"> 
                @csrf
                @method('PATCH')
                <input type="hidden" name="status_kebersihan" value="BERSIH">
                <button type="submit" class="hover:text-success text-sm font-medium" title="Tandai Bersih">
                    Set Bersih
                </button>
            </form>
            @elseif($room->status_kebersihan === 'BERSIH')
            <form action="{{ route('housekeeping.status.update', $room->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status_kebersihan" value="KOTOR">
                <button type="submit" class="hover:text-danger text-sm font-medium text-gray-500" title="Tandai Kotor">
                    Set Kotor
                </button>
            </form>
            @endif
        </div>
    </div>
    @endforeach
</div>