<div class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th class="text-center" style="text-align: center;">Foto</th>
                <th class="text-center" style="text-align: center;">Tipe Kamar</th>
                <th class="text-center" style="text-align: center;">Kapasitas</th>
                <th class="text-center" style="text-align: center;">Harga</th>
                <th class="text-center" style="text-align: center;">Fasilitas</th>
                <th class="text-center" style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tipeKamars as $tipe)
            <tr>
                <td class="text-center">
                    @if($tipe->foto)
                        <img src="{{ asset('storage/' . $tipe->foto) }}" alt="Foto" class="h-12 w-16 object-cover rounded mx-auto border border-gray-200">
                    @else
                        <span class="text-xs text-gray-400">No Img</span>
                    @endif
                </td>
                <td class="text-center font-medium">{{ $tipe->nama_tipe }}</td>
                <td class="text-center">{{ $tipe->kapasitas }} Orang</td>
                <td class="text-center">Rp {{ number_format($tipe->harga_dasar, 0, ',', '.') }}</td>
                <td class="text-center">
                    <div class="flex flex-wrap justify-center gap-1">
                        @foreach($tipe->fasilitas as $f)
                            <span class="text-xs bg-gray-100 dark:bg-meta-4 dark:text-white dark:border-strokedark border border-transparent px-2 py-1 rounded">{{ $f->nama_fasilitas }}</span>
                        @endforeach
                    </div>
                </td>
                <td class="text-center">
                    <div class="flex items-center justify-center gap-2">
                        @can('room_type.edit')
                        <!-- Edit -->
                        <button @click="
                            editData = {
                                id: {{ $tipe->id }},
                                nama_tipe: '{{ $tipe->nama_tipe }}',
                                kapasitas: {{ $tipe->kapasitas }},
                                harga_dasar: {{ $tipe->harga_dasar }},
                                deskripsi: `{{ $tipe->deskripsi }}`,
                                fasilitas: {{ json_encode($tipe->fasilitas->pluck('id')) }}
                            };
                            showEditModal = true;
                        " class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 text-primary transition-colors" title="Edit Tipe Kamar">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>
                        @endcan

                        @can('room_type.delete')
                        <!-- Delete -->
                        <form action="{{ route('admin.tipe-kamar.destroy', $tipe->id) }}" method="POST" onsubmit="return confirm('Hapus tipe kamar ini?');" class="flex">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 text-red-600 hover:text-red-800 transition-colors" title="Hapus Tipe Kamar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                        @endcan
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-4">Tidak ada data tipe kamar.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $tipeKamars->links() }}
</div>
