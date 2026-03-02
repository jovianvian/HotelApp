<x-app-layout>
    <div x-data="{ 
        showCreateModal: {{ ($errors->any() && !old('_method')) || request('action') == 'create' ? 'true' : 'false' }}, 
        showEditModal: {{ $errors->any() && old('_method') === 'PUT' ? 'true' : 'false' }},
        editData: { id: null, kamar_id: '', tanggal_checkin: '', tanggal_checkout: '', status_reservasi: '' },
        showHistory: false,
        showTrash: false,
        
        // New Modals
        showIframeModal: false,
        iframeUrl: '',
        iframeTitle: '',
        
        showDeleteModal: false,
        deleteUrl: '',
        
        showCancelModal: false,
        cancelUrl: '',

        search: '{{ request('q') }}',
        statusFilter: '{{ request('status') }}',
        performSearch() {
            let params = new URLSearchParams(window.location.search);
            params.set('q', this.search);
            params.set('status', this.statusFilter);
            params.delete('page');
            
            const url = `${window.location.pathname}?${params.toString()}`;
            
            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(html => {
                document.getElementById('reservasi-table-container').innerHTML = html;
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
                    Data Reservasi
                </h2>
                <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto items-center">
                    <div class="relative w-full md:w-auto">
                        <input type="text" x-model="search" @input.debounce.500ms="performSearch()" 
                            class="form-input !py-2 !pl-10 text-sm w-full md:w-64" 
                            placeholder="Cari reservasi...">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                    </div>

                    <div class="w-full md:w-auto">
                        <select x-model="statusFilter" @change="performSearch()" class="form-input py-2 pl-3 pr-8 text-sm w-full md:w-40 appearance-none">
                            <option value="">Semua Status</option>
                            <option value="PENDING">Pending</option>
                            <option value="DISETUJUI">Disetujui</option>
                            <option value="CHECKIN">Check-In</option>
                            <option value="CHECKOUT">Check-Out</option>
                            <option value="DIBATALKAN">Dibatalkan</option>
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

                        @if(Auth::user()->hasRole('Tamu'))
                            <a href="{{ route('kamar.index') }}" class="btn-primary flex-1 md:flex-none justify-center">
                                Booking Kamar
                            </a>
                        @else
                            @can('reservation.create')
                            <button @click="showCreateModal = true" class="btn-primary flex-1 md:flex-none justify-center">
                                Buat Reservasi
                            </button>
                            @endcan
                        @endif
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="card mb-0 shadow-sm border-gray-200" id="reservasi-table-container">
                    @include('modules.reservasi.table')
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
                <div class="card shadow-none border mb-0">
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
                                @forelse($historyReservasis as $history)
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
                                        @if($history->old_data)
                                        {{-- Revert disabled for now as it requires complex logic with generic audit logs --}}
                                        <span class="text-xs text-gray-500">View Only</span>
                                        @else
                                        -
                                        @endif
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
                <div class="card shadow-none border mb-0">
                    <div class="overflow-x-auto">
                        <table class="table w-full">
                            <thead>
                                <tr>
                                    <th class="text-center" style="text-align: center;">Tamu</th>
                                    <th class="text-center" style="text-align: center;">Check In</th>
                                    <th class="text-center" style="text-align: center;">Dihapus Pada</th>
                                    <th class="text-center" style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($deletedReservasis as $reservasi)
                                <tr>
                                    <td class="text-center">{{ $reservasi->user->nama_lengkap ?? 'Guest' }}</td>
                                    <td class="text-center">{{ $reservasi->tanggal_checkin->format('d M Y') }}</td>
                                    <td class="text-center">{{ $reservasi->deleted_at->format('d M Y H:i') }}</td>
                                    <td class="text-center">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('admin.restore', ['type' => 'reservasi', 'id' => $reservasi->id]) }}" class="text-green-600 hover:text-green-800 text-sm">Restore</a>
                                            <a href="{{ route('admin.force-delete', ['type' => 'reservasi', 'id' => $reservasi->id]) }}" onclick="return confirm('Yakin hapus permanen?')" class="text-red-600 hover:text-red-800 text-sm">Delete</a>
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
        <div x-show="showCreateModal" class="fixed inset-0 z-999999 flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto" style="display: none;">
            <div @click.outside="showCreateModal = false" class="w-full max-w-lg card p-0 mx-4">
                <div class="card-header border-b border-[#E4E7EC] px-6 py-4 dark:border-strokedark">
                    <h3 class="text-lg font-bold text-black dark:text-white">Buat Reservasi</h3>
                    <button @click="showCreateModal = false" class="text-body hover:text-primary dark:text-bodydark">
                        <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7071 10L15.3536 5.35355C15.5488 5.15829 15.5488 4.84171 15.3536 4.64645C15.1583 4.45118 14.8417 4.45118 14.6464 4.64645L10 9.29289L5.35355 4.64645C5.15829 4.45118 4.84171 4.45118 4.64645 4.64645C4.45118 4.84171 4.45118 5.15829 4.64645 5.35355L9.29289 10L4.64645 14.6464C4.45118 14.8417 4.45118 15.1583 4.64645 15.3536C4.84171 15.5488 5.15829 15.5488 5.35355 15.3536L10 10.7071L14.6464 15.3536C14.8417 15.5488 15.1583 15.5488 15.3536 15.3536C15.5488 15.1583 15.5488 14.8417 15.3536 14.6464L10.7071 10Z" fill=""/>
                        </svg>
                    </button>
                </div>
                
                <div class="p-6">
                    <form action="{{ route('reservasi.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Pilih Kamar <span class="text-red-500">*</span></label>
                            <div class="relative z-20">
                                <select name="kamar_id" class="form-input appearance-none">
                                    <option value="">Pilih Kamar</option>
                                    @foreach($availableKamars as $kamar)
                                        <option value="{{ $kamar->id }}" {{ old('kamar_id') == $kamar->id || request('kamar_id') == $kamar->id ? 'selected' : '' }}>
                                            {{ $kamar->nomor_kamar }} - {{ $kamar->tipeKamar->nama_tipe }} (Rp {{ number_format($kamar->tipeKamar->harga_dasar, 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                                <span class="absolute top-1/2 right-4 z-30 -translate-y-1/2">
                                    <svg class="fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.29289 8.29289C5.68342 7.90237 6.31658 7.90237 6.70711 8.29289L12 13.5858L17.2929 8.29289C17.6834 7.90237 18.3166 7.90237 18.7071 8.29289C19.0976 8.68342 19.0976 9.31658 18.7071 9.70711L12.7071 15.7071C12.3166 16.0976 11.6834 16.0976 11.2929 15.7071L5.29289 9.70711C4.90237 9.31658 4.90237 8.68342 5.29289 8.29289Z" fill="currentColor"></path></svg>
                                </span>
                            </div>
                            @error('kamar_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4.5 flex flex-col gap-6 xl:flex-row">
                            <div class="w-full xl:w-1/2">
                                <div class="form-group">
                                    <label class="form-label">Check-In <span class="text-red-500">*</span></label>
                                    <input type="date" name="tanggal_checkin" value="{{ old('tanggal_checkin') }}" class="form-input" />
                                    @error('tanggal_checkin') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="w-full xl:w-1/2">
                                <div class="form-group">
                                    <label class="form-label">Check-Out <span class="text-red-500">*</span></label>
                                    <input type="date" name="tanggal_checkout" value="{{ old('tanggal_checkout') }}" class="form-input" />
                                    @error('tanggal_checkout') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <button class="btn-primary w-full justify-center">
                            Simpan Reservasi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-show="showEditModal" class="fixed inset-0 z-999999 flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto" style="display: none;">
            <div @click.outside="showEditModal = false" class="w-full max-w-lg card p-0 mx-4">
                <div class="card-header border-b border-[#E4E7EC] px-6 py-4 dark:border-strokedark">
                    <h3 class="text-lg font-bold text-black dark:text-white">Edit Reservasi</h3>
                    <button @click="showEditModal = false" class="text-body hover:text-primary dark:text-bodydark">
                        <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7071 10L15.3536 5.35355C15.5488 5.15829 15.5488 4.84171 15.3536 4.64645C15.1583 4.45118 14.8417 4.45118 14.6464 4.64645L10 9.29289L5.35355 4.64645C5.15829 4.45118 4.84171 4.45118 4.64645 4.64645C4.45118 4.84171 4.45118 5.15829 4.64645 5.35355L9.29289 10L4.64645 14.6464C4.45118 14.8417 4.45118 15.1583 4.64645 15.3536C4.84171 15.5488 5.15829 15.5488 5.35355 15.3536L10 10.7071L14.6464 15.3536C14.8417 15.5488 15.1583 15.5488 15.3536 15.3536C15.5488 15.1583 15.5488 14.8417 15.3536 14.6464L10.7071 10Z" fill=""/>
                        </svg>
                    </button>
                </div>
                
                <div class="p-6">
                    <form :action="'/reservasi/' + editData.id" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label class="form-label">Kamar (Tidak dapat diubah)</label>
                            <input type="text" disabled :value="editData.kamar_id ? 'Kamar No. ' + ({{ $allKamars->pluck('nomor_kamar', 'id') }}[editData.kamar_id] || '-') : '-'" class="form-input bg-gray-100 dark:bg-gray-800 cursor-not-allowed" />
                        </div>

                        <div class="mb-4.5 flex flex-col gap-6 xl:flex-row">
                            <div class="w-full xl:w-1/2">
                                <div class="form-group">
                                    <label class="form-label">Check-In <span class="text-red-500">*</span></label>
                                    <input type="date" name="tanggal_checkin" x-model="editData.tanggal_checkin" class="form-input" />
                                    @error('tanggal_checkin') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="w-full xl:w-1/2">
                                <div class="form-group">
                                    <label class="form-label">Check-Out <span class="text-red-500">*</span></label>
                                    <input type="date" name="tanggal_checkout" x-model="editData.tanggal_checkout" class="form-input" />
                                    @error('tanggal_checkout') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Status <span class="text-red-500">*</span></label>
                            <div class="relative z-20">
                                <select name="status_reservasi" x-model="editData.status_reservasi" class="form-input appearance-none">
                                    <option value="PENDING">PENDING</option>
                                    <option value="DISETUJUI">DISETUJUI</option>
                                    <option value="CHECKIN">CHECKIN</option>
                                    <option value="CHECKOUT">CHECKOUT</option>
                                    <option value="DIBATALKAN">DIBATALKAN</option>
                                </select>
                                <span class="absolute top-1/2 right-4 z-30 -translate-y-1/2">
                                    <svg class="fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.29289 8.29289C5.68342 7.90237 6.31658 7.90237 6.70711 8.29289L12 13.5858L17.2929 8.29289C17.6834 7.90237 18.3166 7.90237 18.7071 8.29289C19.0976 8.68342 19.0976 9.31658 18.7071 9.70711L12.7071 15.7071C12.3166 16.0976 11.6834 16.0976 11.2929 15.7071L5.29289 9.70711C4.90237 9.31658 4.90237 8.68342 5.29289 8.29289Z" fill="currentColor"></path></svg>
                                </span>
                            </div>
                            @error('status_reservasi') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <button class="btn-primary w-full justify-center">
                            Update Reservasi
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <!-- Iframe Modal (Detail/History/Invoice) -->
        <div x-show="showIframeModal" class="fixed inset-0 z-999999 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" style="display: none;"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">
            
            <div @click.outside="showIframeModal = false" 
                class="w-full max-w-7xl h-[90vh] card p-0 flex flex-col transform transition-all shadow-2xl"
                style="height: 90vh;"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                
                <!-- Modal Header (Matching Create/Edit Style) -->
                <div class="card-header border-b border-[#E4E7EC] px-6 py-4 dark:border-strokedark flex justify-between items-center">
                    <h3 class="text-lg font-bold text-black dark:text-white" x-text="iframeTitle"></h3>
                    <button @click="showIframeModal = false" class="text-body hover:text-primary dark:text-bodydark">
                        <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7071 10L15.3536 5.35355C15.5488 5.15829 15.5488 4.84171 15.3536 4.64645C15.1583 4.45118 14.8417 4.45118 14.6464 4.64645L10 9.29289L5.35355 4.64645C5.15829 4.45118 4.84171 4.45118 4.64645 4.64645C4.45118 4.84171 4.45118 5.15829 4.64645 5.35355L9.29289 10L4.64645 14.6464C4.45118 14.8417 4.45118 15.1583 4.64645 15.3536C4.84171 15.5488 5.15829 15.5488 5.35355 15.3536L10 10.7071L14.6464 15.3536C14.8417 15.5488 15.1583 15.5488 15.3536 14.6464L10.7071 10Z" fill=""/>
                        </svg>
                    </button>
                </div>
                
                <!-- Modal Content -->
                <div class="flex-1 bg-gray-50 dark:bg-meta-4 relative w-full h-full overflow-hidden">
                    <div x-show="!iframeUrl" class="absolute inset-0 flex items-center justify-center">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary"></div>
                    </div>
                    <iframe :src="iframeUrl" class="w-full h-full border-0" x-show="iframeUrl"></iframe>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div x-show="showDeleteModal" class="fixed inset-0 z-999999 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" style="display: none;">
            <div @click.outside="showDeleteModal = false" class="w-full max-w-md card p-0">
                <div class="p-6 text-center">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-red-100 text-red-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">Hapus Reservasi?</h3>
                    <p class="text-gray-500 mb-6">Tindakan ini tidak dapat dibatalkan. Data akan masuk ke Trash.</p>
                    <div class="flex gap-4 justify-center">
                        <button @click="showDeleteModal = false" class="btn-outline flex-1">Batal</button>
                        <form :action="deleteUrl" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger w-full justify-center">Ya, Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cancel Confirmation Modal -->
        <div x-show="showCancelModal" class="fixed inset-0 z-999999 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" style="display: none;">
            <div @click.outside="showCancelModal = false" class="w-full max-w-md card p-0">
                <div class="p-6 text-center">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-orange-100 text-orange-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">Batalkan Reservasi?</h3>
                    <p class="text-gray-500 mb-6">Reservasi akan dibatalkan. Anda yakin?</p>
                    <div class="flex gap-4 justify-center">
                        <button @click="showCancelModal = false" class="btn-outline flex-1">Tidak</button>
                        <form :action="cancelUrl" method="POST" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="action" value="cancel">
                            <button type="submit" class="btn-warning w-full justify-center">Ya, Batalkan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>