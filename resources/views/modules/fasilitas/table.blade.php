<div class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th class="text-center w-16" style="text-align: center;">No</th>
                <th class="text-center" style="text-align: center;">Nama Fasilitas</th>
                <th class="text-center w-32" style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($fasilitas as $index => $item)
            <tr>
                <td class="text-center">{{ $fasilitas->firstItem() + $index }}</td>
                <td class="text-center font-medium">{{ $item->nama_fasilitas }}</td>
                <td class="text-center">
                    <div class="flex items-center justify-center gap-2">
                        @can('facility.edit')
                        <!-- Edit -->
                        <button @click="
                            editData = {
                                id: {{ $item->id }},
                                nama_fasilitas: '{{ $item->nama_fasilitas }}'
                            };
                            showEditModal = true;
                        " class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 text-primary transition-colors" title="Edit Fasilitas">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>
                        @endcan

                        @can('facility.delete')
                        <!-- Delete -->
                        <form action="{{ route('admin.fasilitas.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus fasilitas ini?');" class="flex">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 text-red-600 hover:text-red-800 transition-colors" title="Hapus Fasilitas">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                        @endcan
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center py-4">Tidak ada data fasilitas.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $fasilitas->links() }}
</div>
