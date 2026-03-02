@extends('layouts.app')

@section('content')
    <div x-data="{ 
        showCreateModal: {{ $errors->any() && !old('_method') ? 'true' : 'false' }}, 
        showEditModal: {{ $errors->any() && old('_method') === 'PUT' ? 'true' : 'false' }},
        editData: { id: null, nama_tipe: '', kapasitas: '', harga_dasar: '', deskripsi: '', fasilitas: [] },
        showHistory: false,
        showTrash: false,
        search: '{{ request('q') }}',
        performSearch() {
            let params = new URLSearchParams(window.location.search);
            params.set('q', this.search);
            params.delete('page');
            
            const url = `${window.location.pathname}?${params.toString()}`;
            
            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(html => {
                document.getElementById('tipe-kamar-table-container').innerHTML = html;
                window.history.pushState({}, '', url);
            });
        }
    }">
        <div class="card">
            <div class="card-header border-b-0 pb-0 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <h2 class="page-title text-lg whitespace-nowrap">
                    Master Tipe Kamar
                </h2>
                <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto items-center">
                    <div class="relative w-full md:w-auto">
                        <input type="text" x-model="search" @input.debounce.500ms="performSearch()" 
                            class="form-input !py-2 !pl-10 text-sm w-full md:w-64" 
                            placeholder="Cari tipe kamar...">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                    </div>

                    <div class="flex gap-2 w-full md:w-auto">
                        @if(Auth::user()->hasRole('Super Admin'))
                        <button @click="showHistory = !showHistory; showTrash = false" class="btn-outline text-blue-600 border-blue-200 hover:bg-blue-50 text-sm py-2 flex-1 md:flex-none justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            History
                        </button>
                        <button @click="showTrash = !showTrash; showHistory = false" class="btn-outline text-red-600 border-red-200 hover:bg-red-50 text-sm py-2 flex-1 md:flex-none justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                            Trash
                        </button>
                        @endif
                        @can('room_type.create')
                        <button @click="showCreateModal = true" class="btn-primary flex-1 md:flex-none justify-center">
                            Tambah Tipe
                        </button>
                        @endcan
                    </div>
                </div>
            </div>

            <!-- Main Table -->
            <div class="p-6">
                <div class="card mb-0 p-0 border-stroke dark:border-strokedark shadow-none" id="tipe-kamar-table-container">
                    @include('modules.tipe_kamar.table')
                </div>
            </div>

            <!-- History Section -->
            <div x-show="showHistory" x-transition class="p-6 border-t border-stroke dark:border-strokedark bg-gray-50 dark:bg-meta-4">
                <h3 class="font-bold text-lg mb-4 text-black dark:text-white">Riwayat Perubahan</h3>
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Oleh</th>
                                <th>Aksi</th>
                                <th>Perubahan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($historyTipeKamars as $history)
                            <tr>
                                <td class="text-center">{{ $history->created_at->format('d M Y H:i') }}</td>
                                <td class="text-center">{{ $history->user->nama_lengkap ?? 'System' }}</td>
                                <td class="text-center">
                                    <span class="inline-flex rounded-full bg-opacity-10 py-1 px-3 text-sm font-medium 
                                        {{ $history->action_type == 'CREATE' ? 'bg-success text-success' : 
                                           ($history->action_type == 'DELETE' || $history->action_type == 'FORCE_DELETE' ? 'bg-danger text-danger' : 'bg-warning text-warning') }}">
                                        {{ $history->action_type }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="text-xs text-gray-500">View Only</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-gray-500">Belum ada riwayat perubahan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Trash Section -->
            <div x-show="showTrash" x-transition class="p-6 border-t border-stroke dark:border-strokedark bg-red-50 dark:bg-red-900/10">
                <h3 class="font-bold text-lg mb-4 text-red-700 dark:text-red-400">Sampah (Deleted Items)</h3>
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th>Nama Tipe</th>
                                <th>Harga</th>
                                <th>Dihapus Pada</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($deletedTipeKamars as $item)
                            <tr>
                                <td>{{ $item->nama_tipe }}</td>
                                <td>Rp {{ number_format($item->harga_dasar, 0, ',', '.') }}</td>
                                <td>{{ $item->deleted_at->format('d M Y H:i') }}</td>
                                <td>
                                    {{-- Restore button logic could go here --}}
                                    <span class="text-xs text-gray-500">Hubungi Admin Database</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Create Modal -->
        <div x-show="showCreateModal" class="fixed inset-0 z-999999 flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto" style="display: none;" x-transition>
            <div @click.outside="showCreateModal = false" class="w-full max-w-lg card p-0 mx-4 my-8">
                <div class="card-header border-b border-stroke px-6 py-4 dark:border-strokedark flex justify-between items-center">
                    <h3 class="text-lg font-bold text-black dark:text-white">Tambah Tipe Kamar</h3>
                    <button @click="showCreateModal = false" class="text-body hover:text-primary dark:text-bodydark">
                        <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7071 10L15.3536 5.35355C15.5488 5.15829 15.5488 4.84171 15.3536 4.64645C15.1583 4.45118 14.8417 4.45118 14.6464 4.64645L10 9.29289L5.35355 4.64645C5.15829 4.45118 4.84171 4.45118 4.64645 4.64645C4.45118 4.84171 4.45118 5.15829 4.64645 5.35355L9.29289 10L4.64645 14.6464C4.45118 14.8417 4.45118 15.1583 4.64645 15.3536C4.84171 15.5488 5.15829 15.5488 5.35355 15.3536L10 10.7071L14.6464 15.3536C14.8417 15.5488 15.1583 15.5488 15.3536 15.3536C15.5488 15.1583 15.5488 14.8417 15.3536 14.6464L10.7071 10Z" fill=""/>
                        </svg>
                    </button>
                </div>
                
                <div class="p-6">
                    <form action="{{ route('admin.tipe-kamar.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Nama Tipe <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_tipe" class="form-input" required>
                        </div>

                        <div class="mb-4.5 flex flex-col gap-6 xl:flex-row">
                            <div class="w-full xl:w-1/2">
                                <div class="form-group">
                                    <label class="form-label">Kapasitas (Orang) <span class="text-red-500">*</span></label>
                                    <input type="number" name="kapasitas" class="form-input" required min="1">
                                </div>
                            </div>
                            <div class="w-full xl:w-1/2">
                                <div class="form-group">
                                    <label class="form-label">Harga Dasar <span class="text-red-500">*</span></label>
                                    <input type="number" name="harga_dasar" class="form-input" required min="0">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Fasilitas</label>
                            <div class="mt-2 grid grid-cols-2 gap-2 max-h-40 overflow-y-auto border border-stroke dark:border-strokedark bg-transparent dark:bg-meta-4 p-3 rounded-lg">
                                @foreach($fasilitas as $f)
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="checkbox" name="fasilitas[]" value="{{ $f->id }}" class="form-checkbox text-primary rounded border-stroke dark:border-strokedark dark:bg-boxdark focus:ring-primary">
                                    <span class="text-sm text-black dark:text-white">{{ $f->nama_fasilitas }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Foto Kamar (Opsional)</label>
                            <input type="file" name="foto" class="form-input w-full p-0 file:mr-4 file:py-2 file:px-4 file:rounded-l file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-opacity-90 transition">
                            <p class="text-xs text-body mt-1">Format: JPG, PNG, GIF. Max: 2MB.</p>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-input" rows="3"></textarea>
                        </div>

                        <button class="btn-primary w-full justify-center">
                            Simpan Tipe Kamar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-show="showEditModal" class="fixed inset-0 z-999999 flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto" style="display: none;" x-transition>
            <div @click.outside="showEditModal = false" class="w-full max-w-lg card p-0 mx-4 my-8">
                <div class="card-header border-b border-stroke px-6 py-4 dark:border-strokedark flex justify-between items-center">
                    <h3 class="text-lg font-bold text-black dark:text-white">Edit Tipe Kamar</h3>
                    <button @click="showEditModal = false" class="text-body hover:text-primary dark:text-bodydark">
                        <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7071 10L15.3536 5.35355C15.5488 5.15829 15.5488 4.84171 15.3536 4.64645C15.1583 4.45118 14.8417 4.45118 14.6464 4.64645L10 9.29289L5.35355 4.64645C5.15829 4.45118 4.84171 4.45118 4.64645 4.64645C4.45118 4.84171 4.45118 5.15829 4.64645 5.35355L9.29289 10L4.64645 14.6464C4.45118 14.8417 4.45118 15.1583 4.64645 15.3536C4.84171 15.5488 5.15829 15.5488 5.35355 15.3536L10 10.7071L14.6464 15.3536C14.8417 15.5488 15.1583 15.5488 15.3536 15.3536C15.5488 15.1583 15.5488 14.8417 15.3536 14.6464L10.7071 10Z" fill=""/>
                        </svg>
                    </button>
                </div>
                
                <div class="p-6">
                    <form :action="`{{ url('admin/tipe-kamar') }}/${editData.id}`" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label class="form-label">Nama Tipe <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_tipe" x-model="editData.nama_tipe" class="form-input" required>
                        </div>

                        <div class="mb-4.5 flex flex-col gap-6 xl:flex-row">
                            <div class="w-full xl:w-1/2">
                                <div class="form-group">
                                    <label class="form-label">Kapasitas <span class="text-red-500">*</span></label>
                                    <input type="number" name="kapasitas" x-model="editData.kapasitas" class="form-input" required>
                                </div>
                            </div>
                            <div class="w-full xl:w-1/2">
                                <div class="form-group">
                                    <label class="form-label">Harga Dasar <span class="text-red-500">*</span></label>
                                    <input type="number" name="harga_dasar" x-model="editData.harga_dasar" class="form-input" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Fasilitas</label>
                            <div class="mt-2 grid grid-cols-2 gap-2 max-h-40 overflow-y-auto border border-stroke dark:border-strokedark bg-transparent dark:bg-meta-4 p-3 rounded-lg">
                                @foreach($fasilitas as $f)
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="checkbox" name="fasilitas[]" value="{{ $f->id }}" 
                                        :checked="editData.fasilitas.includes({{ $f->id }})"
                                        class="form-checkbox text-primary rounded border-stroke dark:border-strokedark dark:bg-boxdark focus:ring-primary">
                                    <span class="text-sm text-black dark:text-white">{{ $f->nama_fasilitas }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Foto Kamar (Opsional)</label>
                            <input type="file" name="foto" class="form-input w-full p-0 file:mr-4 file:py-2 file:px-4 file:rounded-l file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-opacity-90 transition">
                            <p class="text-xs text-body mt-1">Biarkan kosong jika tidak ingin mengubah foto.</p>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" x-model="editData.deskripsi" class="form-input" rows="3"></textarea>
                        </div>

                        <button class="btn-primary w-full justify-center">
                            Update Tipe Kamar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
