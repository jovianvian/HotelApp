<x-app-layout>
    <div x-data="{ 
        showCreateModal: {{ $errors->any() && !old('_method') ? 'true' : 'false' }}, 
        showEditModal: {{ $errors->any() && old('_method') === 'PUT' ? 'true' : 'false' }},
        editData: { id: null, nomor_kamar: '', tipe_kamar_id: '', lantai: '', status_ketersediaan: '', status_hk: '' },
        showHistory: false,
        showTrash: false,
        search: '{{ request('q') }}',
        statusketersediaanFilter: '{{ request('status_ketersediaan') }}',
        statushkFilter: '{{ request('status_hk') }}',
        performSearch() {
            let params = new URLSearchParams(window.location.search);
            params.set('q', this.search);
            if (this.statusketersediaanFilter) params.set('status_ketersediaan', this.statusketersediaanFilter);
            else params.delete('status_ketersediaan');
            if (this.statushkFilter) params.set('status_hk', this.statushkFilter);
            else params.delete('status_hk');
            params.delete('page');
            
            const url = `${window.location.pathname}?${params.toString()}`;
            
            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(html => {
                document.getElementById('kamar-table-container').innerHTML = html;
                window.history.pushState({}, '', url);
            });
        }
    }">
        @if(session('success'))
        <div class="mb-4 rounded-[7px] border border-green-500 bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
        @endif

        <div class="card">
            <div class="card-header border-b-0 pb-0 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <h2 class="page-title text-lg whitespace-nowrap">
                    Data Kamar
                </h2>
                <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto items-center">
                    <div class="relative w-full md:w-auto">
                        <input type="text" x-model="search" @input.debounce.500ms="performSearch()" 
                            class="form-input !py-2 !pl-10 text-sm w-full md:w-64" 
                            placeholder="Cari kamar...">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                    </div>

                    <div class="flex flex-col md:flex-row gap-2 w-full md:w-auto">
                        <select x-model="statusketersediaanFilter" @change="search=''" class="form-input py-2 pl-3 pr-8 text-sm w-full md:w-32 appearance-none">
                            <option value="">Semua Status</option>
                            <option value="AVAILABLE">Tersedia</option>
                            <option value="OCCUPIED">Ditempati</option>
                            <option value="OUT_OF_ORDER">Perbaikan</option>
                        </select>
                        <select x-model="statushkFilter" @change="search=''" class="form-input py-2 pl-3 pr-8 text-sm w-full md:w-32 appearance-none">
                            <option value="">Semua HK</option>
                            <option value="DIRTY">Kotor (Dirty)</option>
                            <option value="CLEANING">Dibersihkan</option>
                            <option value="CLEAN">Bersih (Clean)</option>
                            <option value="INSPECTED">Inspected</option>
                        </select>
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
                        @can('room.create')
                        <button @click="showCreateModal = true" class="btn-primary flex-1 md:flex-none justify-center">
                            Tambah Kamar
                        </button>
                        @endcan
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="card mb-0 p-0 border-stroke dark:border-strokedark shadow-none" id="kamar-table-container">
                    @include('modules.kamar.table')
                </div>
            </div>
        </div>

        <!-- History Section -->
        <div x-show="showHistory" class="card mt-6" style="display: none;">
            <div class="card-header">
                <h3 class="text-lg font-bold text-blue-600 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Riwayat Perubahan (History)
                </h3>
            </div>
            <div class="p-6">
                <div class="card shadow-none border border-stroke dark:border-strokedark bg-transparent mb-0 p-0 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="table w-full">
                            <thead>
                                <tr>
                                    <th class="text-center" style="text-align: center;">Tanggal</th>
                                    <th class="text-center" style="text-align: center;">Oleh</th>
                                    <th class="text-center" style="text-align: center;">Perubahan</th>
                                    <th class="text-center" style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($historyKamars as $history)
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
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trash Section -->
        <div x-show="showTrash" class="card mt-6" style="display: none;">
            <div class="card-header">
                <h3 class="text-lg font-bold text-red-600 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                    Tong Sampah (Trash)
                </h3>
            </div>
            <div class="p-6">
                <div class="card shadow-none border border-stroke dark:border-strokedark bg-transparent mb-0 p-0 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="table w-full">
                            <thead>
                                <tr>
                                    <th class="text-center" style="text-align: center;">Nomor Kamar</th>
                                    <th class="text-center" style="text-align: center;">Tipe</th>
                                    <th class="text-center" style="text-align: center;">Dihapus Pada</th>
                                    <th class="text-center" style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($deletedKamars as $kamar)
                                <tr>
                                    <td class="text-center">{{ $kamar->nomor_kamar }}</td>
                                    <td class="text-center">{{ $kamar->tipeKamar->nama_tipe ?? '-' }}</td>
                                    <td class="text-center">{{ $kamar->deleted_at->format('d M Y H:i') }}</td>
                                    <td class="text-center">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('admin.restore', ['type' => 'kamar', 'id' => $kamar->id]) }}" class="text-green-600 hover:text-green-800 text-sm">Restore</a>
                                            <a href="{{ route('admin.force-delete', ['type' => 'kamar', 'id' => $kamar->id]) }}" onclick="return confirm('Yakin hapus permanen?')" class="text-red-600 hover:text-red-800 text-sm">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Tidak ada data di tong sampah.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create Modal -->
        <div x-show="showCreateModal" class="fixed inset-0 z-999999 flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto" style="display: none;" x-transition>
            <div @click.outside="showCreateModal = false" class="w-full max-w-lg card p-0 mx-4">
                <div class="card-header border-b border-stroke px-6 py-4 dark:border-strokedark flex justify-between items-center">
                    <h3 class="text-lg font-bold text-black dark:text-white">Tambah Kamar</h3>
                    <button @click="showCreateModal = false" class="text-body hover:text-primary dark:text-bodydark">
                        <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7071 10L15.3536 5.35355C15.5488 5.15829 15.5488 4.84171 15.3536 4.64645C15.1583 4.45118 14.8417 4.45118 14.6464 4.64645L10 9.29289L5.35355 4.64645C5.15829 4.45118 4.84171 4.45118 4.64645 4.64645C4.45118 4.84171 4.45118 5.15829 4.64645 5.35355L9.29289 10L4.64645 14.6464C4.45118 14.8417 4.45118 15.1583 4.64645 15.3536C4.84171 15.5488 5.15829 15.5488 5.35355 15.3536L10 10.7071L14.6464 15.3536C14.8417 15.5488 15.1583 15.5488 15.3536 15.3536C15.5488 15.1583 15.5488 14.8417 15.3536 14.6464L10.7071 10Z" fill=""/>
                        </svg>
                    </button>
                </div>
                
                <div class="p-6">
                    <form action="{{ route('admin.kamar.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Nomor Kamar <span class="text-red-500">*</span></label>
                            <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar') }}" class="form-input" />
                            @error('nomor_kamar') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Tipe Kamar <span class="text-red-500">*</span></label>
                            <div class="relative z-20">
                                <select name="tipe_kamar_id" class="form-input appearance-none">
                                    <option value="">Pilih Tipe Kamar</option>
                                    @foreach($tipeKamars as $tipe)
                                        <option value="{{ $tipe->id }}" {{ old('tipe_kamar_id') == $tipe->id ? 'selected' : '' }}>
                                            {{ $tipe->nama_tipe }} (Rp {{ number_format($tipe->harga_dasar, 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                                <span class="absolute top-1/2 right-4 z-30 -translate-y-1/2">
                                    <svg class="fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.29289 8.29289C5.68342 7.90237 6.31658 7.90237 6.70711 8.29289L12 13.5858L17.2929 8.29289C17.6834 7.90237 18.3166 7.90237 18.7071 8.29289C19.0976 8.68342 19.0976 9.31658 18.7071 9.70711L12.7071 15.7071C12.3166 16.0976 11.6834 16.0976 11.2929 15.7071L5.29289 9.70711C4.90237 9.31658 4.90237 8.68342 5.29289 8.29289Z" fill="currentColor"></path></svg>
                                </span>
                            </div>
                            @error('tipe_kamar_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Lantai <span class="text-red-500">*</span></label>
                            <input type="number" name="lantai" value="{{ old('lantai') }}" class="form-input" />
                            @error('lantai') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group grid grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Ketersediaan <span class="text-red-500">*</span></label>
                                <div class="relative z-20">
                                    <select name="status_ketersediaan" class="form-input appearance-none">
                                        <option value="AVAILABLE" {{ old('status_ketersediaan') == 'AVAILABLE' ? 'selected' : '' }}>AVAILABLE</option>
                                        <option value="OCCUPIED" {{ old('status_ketersediaan') == 'OCCUPIED' ? 'selected' : '' }}>OCCUPIED</option>
                                        <option value="OUT_OF_ORDER" {{ old('status_ketersediaan') == 'OUT_OF_ORDER' ? 'selected' : '' }}>OUT_OF_ORDER</option>
                                    </select>
                                    <span class="absolute top-1/2 right-4 z-30 -translate-y-1/2">
                                        <svg class="fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.29289 8.29289C5.68342 7.90237 6.31658 7.90237 6.70711 8.29289L12 13.5858L17.2929 8.29289C17.6834 7.90237 18.3166 7.90237 18.7071 8.29289C19.0976 8.68342 19.0976 9.31658 18.7071 9.70711L12.7071 15.7071C12.3166 16.0976 11.6834 16.0976 11.2929 15.7071L5.29289 9.70711C4.90237 9.31658 4.90237 8.68342 5.29289 8.29289Z" fill="currentColor"></path></svg>
                                    </span>
                                </div>
                                @error('status_ketersediaan') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="form-label">Kebersihan (HK) <span class="text-red-500">*</span></label>
                                <div class="relative z-20">
                                    <select name="status_hk" class="form-input appearance-none">
                                        <option value="CLEAN" {{ old('status_hk') == 'CLEAN' ? 'selected' : '' }}>CLEAN (Bersih)</option>
                                        <option value="DIRTY" {{ old('status_hk') == 'DIRTY' ? 'selected' : '' }}>DIRTY (Kotor)</option>
                                        <option value="CLEANING" {{ old('status_hk') == 'CLEANING' ? 'selected' : '' }}>CLEANING</option>
                                        <option value="INSPECTED" {{ old('status_hk') == 'INSPECTED' ? 'selected' : '' }}>INSPECTED</option>
                                    </select>
                                    <span class="absolute top-1/2 right-4 z-30 -translate-y-1/2">
                                        <svg class="fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.29289 8.29289C5.68342 7.90237 6.31658 7.90237 6.70711 8.29289L12 13.5858L17.2929 8.29289C17.6834 7.90237 18.3166 7.90237 18.7071 8.29289C19.0976 8.68342 19.0976 9.31658 18.7071 9.70711L12.7071 15.7071C12.3166 16.0976 11.6834 16.0976 11.2929 15.7071L5.29289 9.70711C4.90237 9.31658 4.90237 8.68342 5.29289 8.29289Z" fill="currentColor"></path></svg>
                                    </span>
                                </div>
                                @error('status_hk') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <button class="btn-primary w-full justify-center">
                            Simpan Kamar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-show="showEditModal" class="fixed inset-0 z-999999 flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto" style="display: none;" x-transition>
            <div @click.outside="showEditModal = false" class="w-full max-w-lg card p-0 mx-4">
                <div class="card-header border-b border-stroke px-6 py-4 dark:border-strokedark flex justify-between items-center">
                    <h3 class="text-lg font-bold text-black dark:text-white">Edit Kamar</h3>
                    <button @click="showEditModal = false" class="text-body hover:text-primary dark:text-bodydark">
                        <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7071 10L15.3536 5.35355C15.5488 5.15829 15.5488 4.84171 15.3536 4.64645C15.1583 4.45118 14.8417 4.45118 14.6464 4.64645L10 9.29289L5.35355 4.64645C5.15829 4.45118 4.84171 4.45118 4.64645 4.64645C4.45118 4.84171 4.45118 5.15829 4.64645 5.35355L9.29289 10L4.64645 14.6464C4.45118 14.8417 4.45118 15.1583 4.64645 15.3536C4.84171 15.5488 5.15829 15.5488 5.35355 15.3536L10 10.7071L14.6464 15.3536C14.8417 15.5488 15.1583 15.5488 15.3536 15.3536C15.5488 15.1583 15.5488 14.8417 15.3536 14.6464L10.7071 10Z" fill=""/>
                        </svg>
                    </button>
                </div>
                
                <div class="p-6">
                    <form :action="'/admin/kamar/' + editData.id" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label class="form-label">Nomor Kamar <span class="text-red-500">*</span></label>
                            <input type="text" name="nomor_kamar" x-model="editData.nomor_kamar" class="form-input" />
                            @error('nomor_kamar') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Tipe Kamar <span class="text-red-500">*</span></label>
                            <div class="relative z-20">
                                <select name="tipe_kamar_id" x-model="editData.tipe_kamar_id" class="form-input appearance-none">
                                    <option value="">Pilih Tipe Kamar</option>
                                    @foreach($tipeKamars as $tipe)
                                        <option value="{{ $tipe->id }}">
                                            {{ $tipe->nama_tipe }} (Rp {{ number_format($tipe->harga_dasar, 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                                <span class="absolute top-1/2 right-4 z-30 -translate-y-1/2">
                                    <svg class="fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.29289 8.29289C5.68342 7.90237 6.31658 7.90237 6.70711 8.29289L12 13.5858L17.2929 8.29289C17.6834 7.90237 18.3166 7.90237 18.7071 8.29289C19.0976 8.68342 19.0976 9.31658 18.7071 9.70711L12.7071 15.7071C12.3166 16.0976 11.6834 16.0976 11.2929 15.7071L5.29289 9.70711C4.90237 9.31658 4.90237 8.68342 5.29289 8.29289Z" fill="currentColor"></path></svg>
                                </span>
                            </div>
                            @error('tipe_kamar_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Lantai <span class="text-red-500">*</span></label>
                            <input type="number" name="lantai" x-model="editData.lantai" class="form-input" />
                            @error('lantai') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group grid grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Ketersediaan <span class="text-red-500">*</span></label>
                                <div class="relative z-20">
                                    <select name="status_ketersediaan" x-model="editData.status_ketersediaan" class="form-input appearance-none">
                                        <option value="AVAILABLE">AVAILABLE</option>
                                        <option value="OCCUPIED">OCCUPIED</option>
                                        <option value="OUT_OF_ORDER">OUT_OF_ORDER</option>
                                    </select>
                                    <span class="absolute top-1/2 right-4 z-30 -translate-y-1/2">
                                        <svg class="fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.29289 8.29289C5.68342 7.90237 6.31658 7.90237 6.70711 8.29289L12 13.5858L17.2929 8.29289C17.6834 7.90237 18.3166 7.90237 18.7071 8.29289C19.0976 8.68342 19.0976 9.31658 18.7071 9.70711L12.7071 15.7071C12.3166 16.0976 11.6834 16.0976 11.2929 15.7071L5.29289 9.70711C4.90237 9.31658 4.90237 8.68342 5.29289 8.29289Z" fill="currentColor"></path></svg>
                                    </span>
                                </div>
                                @error('status_ketersediaan') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="form-label">Kebersihan (HK) <span class="text-red-500">*</span></label>
                                <div class="relative z-20">
                                    <select name="status_hk" x-model="editData.status_hk" class="form-input appearance-none">
                                        <option value="CLEAN">CLEAN (Bersih)</option>
                                        <option value="DIRTY">DIRTY (Kotor)</option>
                                        <option value="CLEANING">CLEANING</option>
                                        <option value="INSPECTED">INSPECTED</option>
                                    </select>
                                    <span class="absolute top-1/2 right-4 z-30 -translate-y-1/2">
                                        <svg class="fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.29289 8.29289C5.68342 7.90237 6.31658 7.90237 6.70711 8.29289L12 13.5858L17.2929 8.29289C17.6834 7.90237 18.3166 7.90237 18.7071 8.29289C19.0976 8.68342 19.0976 9.31658 18.7071 9.70711L12.7071 15.7071C12.3166 16.0976 11.6834 16.0976 11.2929 15.7071L5.29289 9.70711C4.90237 9.31658 4.90237 8.68342 5.29289 8.29289Z" fill="currentColor"></path></svg>
                                    </span>
                                </div>
                                @error('status_hk') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <button class="btn-primary w-full justify-center">
                            Update Kamar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>