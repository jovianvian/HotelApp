<div class="overflow-x-auto">
    <table class="table w-full">
        <thead>
            <tr>
                <th class="text-center" style="text-align: center;">Nomor Kamar</th>
                <th class="text-center" style="text-align: center;">Tipe Kamar</th>
                <th class="text-center" style="text-align: center;">Lantai</th>
                <th class="text-center" style="text-align: center;">Status</th>
                <th class="text-center" style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kamars as $kamar)
            <tr>
                <td class="text-center">
                    <h5 class="font-medium">{{ $kamar->nomor_kamar }}</h5>
                </td>
                <td class="text-center">
                    @php
                        $colors = ['badge-primary', 'badge-success', 'badge-warning', 'badge-danger', 'badge-info', 'badge-purple', 'badge-pink', 'badge-indigo'];
                        // Use the ID to pick a consistent color
                        $colorIndex = ($kamar->tipeKamar->id ?? 0) % count($colors);
                        $badgeColor = $colors[$colorIndex];
                    @endphp
                    <span class="badge {{ $badgeColor }}">
                        {{ $kamar->tipeKamar->nama_tipe ?? '-' }}
                    </span>
                </td>
                <td class="text-center">
                    <p>{{ $kamar->lantai }}</p>
                </td>
                <td class="text-center">
                    @php
                        $statusClass = 'badge-secondary';
                        if($kamar->status == 'TERSEDIA') $statusClass = 'badge-success';
                        elseif($kamar->status == 'DIBOOKING') $statusClass = 'badge-warning';
                        elseif($kamar->status == 'DITEMPATI') $statusClass = 'badge-danger';
                        elseif($kamar->status == 'PERAWATAN') $statusClass = 'bg-gray-500 text-white';
                    @endphp
                    <span class="badge {{ $statusClass }}">
                        {{ $kamar->status }}
                    </span>
                </td>
                <td class="text-center">
                    <div class="flex items-center justify-center gap-2">
                        <!-- Edit -->
                        <button @click="
                            editData = { 
                                id: {{ $kamar->id }}, 
                                nomor_kamar: '{{ $kamar->nomor_kamar }}', 
                                tipe_kamar_id: '{{ $kamar->tipe_kamar_id }}', 
                                lantai: '{{ $kamar->lantai }}', 
                                status: '{{ $kamar->status }}' 
                            }; 
                            showEditModal = true;
                        " class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 text-primary transition-colors" title="Edit Kamar">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>

                        <!-- Delete -->
                        <form action="{{ route('admin.kamar.destroy', $kamar->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kamar ini?');" class="flex">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 text-red-600 hover:text-red-800 transition-colors" title="Hapus Kamar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>

                        <!-- History -->
                        <a href="{{ route('admin.history', ['type' => 'kamar', 'id' => $kamar->id]) }}" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition-colors" title="Riwayat">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $kamars->appends(['q' => request('q')])->links() }}
</div>
