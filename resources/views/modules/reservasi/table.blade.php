<div class="overflow-x-auto">
    <table class="table w-full">
        <thead>
            <tr>
                <th class="text-center" style="text-align: center;">ID Reservasi</th>
                <th class="text-center" style="text-align: center;">Tamu</th>
                <th class="text-center" style="text-align: center;">Check-In / Out</th>
                <th class="text-center" style="text-align: center;">Kamar</th>
                <th class="text-center" style="text-align: center;">Total Harga</th>
                <th class="text-center" style="text-align: center;">Status</th>
                <th class="text-center" style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservasis as $reservasi)
            <tr>
                <td class="text-center">
                    <h5 class="font-medium">#{{ $reservasi->id }}</h5>
                </td>
                <td class="text-center">
                    <div class="flex flex-col">
                        <span class="font-medium">{{ $reservasi->user->nama_lengkap ?? 'Guest' }}</span>
                        <span class="text-xs text-muted">{{ $reservasi->user->email ?? '-' }}</span>
                    </div>
                </td>
                <td class="text-center">
                    <div class="flex flex-col">
                        <span class="text-sm">{{ \Carbon\Carbon::parse($reservasi->tanggal_checkin)->format('d M Y') }}</span>
                        <span class="text-xs text-muted">s/d</span>
                        <span class="text-sm">{{ \Carbon\Carbon::parse($reservasi->tanggal_checkout)->format('d M Y') }}</span>
                    </div>
                </td>
                <td class="text-center">
                    @foreach($reservasi->reservasiKamars as $rk)
                        @php
                            $colors = ['badge-primary', 'badge-success', 'badge-warning', 'badge-danger', 'badge-info', 'badge-purple', 'badge-pink', 'badge-indigo'];
                            $colorIndex = ($rk->kamar->tipeKamar->id ?? 0) % count($colors);
                            $badgeColor = $colors[$colorIndex];
                        @endphp
                        <div class="badge {{ $badgeColor }} mb-1">
                            {{ $rk->kamar->nomor_kamar ?? '?' }} ({{ $rk->kamar->tipeKamar->nama_tipe ?? '-' }})
                        </div>
                    @endforeach
                </td>
                <td class="text-center">
                    <p class="font-medium">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</p>
                </td>
                <td class="text-center">
                    @php
                        $statusClass = 'badge-secondary';
                        if ($reservasi->status_reservasi == 'DISETUJUI') {
                            $statusClass = 'badge-success';
                        } else if ($reservasi->status_reservasi == 'PENDING') {
                            $statusClass = 'badge-warning';
                        } else if ($reservasi->status_reservasi == 'CHECKIN') {
                            $statusClass = 'badge-primary';
                        } else if ($reservasi->status_reservasi == 'CHECKOUT') {
                            $statusClass = 'bg-gray-500 text-white';
                        } else if ($reservasi->status_reservasi == 'DIBATALKAN') {
                            $statusClass = 'badge-danger';
                        }
                    @endphp
                    <span class="badge {{ $statusClass }}">
                        {{ $reservasi->status_reservasi }}
                    </span>
                </td>
                <td class="text-center">
                    <div class="flex items-center justify-center space-x-2">
                        <!-- Detail (All Users) -->
                        <button @click="iframeUrl = '{{ route('reservasi.show', $reservasi->id) }}?modal=1'; iframeTitle = 'Detail Reservasi'; showIframeModal = true" class="text-blue-500 hover:text-blue-700 transition-colors" title="Lihat Detail">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>

                        <!-- Edit (Admin/Staff Only) -->
                        @can('reservation.edit')
                        <button @click="
                            editData = { 
                                id: {{ $reservasi->id }}, 
                                kamar_id: '{{ $reservasi->reservasiKamars->first()->kamar_id ?? '' }}', 
                                tanggal_checkin: '{{ $reservasi->tanggal_checkin }}', 
                                tanggal_checkout: '{{ $reservasi->tanggal_checkout }}', 
                                status_reservasi: '{{ $reservasi->status_reservasi }}' 
                            }; 
                            showEditModal = true;
                        " class="text-primary hover:text-primary-dark transition-colors" title="Edit Reservasi">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>
                        @endcan

                        <!-- Delete (Admin Only) -->
                        @can('reservation.delete')
                        <button @click="deleteUrl = '{{ route('reservasi.destroy', $reservasi->id) }}'; showDeleteModal = true" class="text-red-600 hover:text-red-800 transition-colors" title="Hapus Reservasi">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                        @endcan

                        <!-- Cancel (Tamu - Only if Pending) -->
                        @if(Auth::user()->hasRole('Tamu') && $reservasi->status_reservasi == 'PENDING')
                        <button @click="cancelUrl = '{{ route('reservasi.status.update', $reservasi->id) }}'; showCancelModal = true" class="text-red-500 hover:text-red-700 transition-colors" title="Batalkan Booking">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                        @endif

                        <!-- History (Admin Only) -->
                        @if(Auth::user()->hasRole('Super Admin'))
                        <button @click="iframeUrl = '{{ route('admin.history', ['type' => 'reservasi', 'id' => $reservasi->id]) }}?modal=1'; iframeTitle = 'Riwayat Reservasi'; showIframeModal = true" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition-colors" title="Riwayat">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </button>
                        @endif
                        
                        <!-- Invoice (If exists or Paid) -->
                        @can('payment.view')
                        <button @click="iframeUrl = '{{ route('admin.invoices.generate', $reservasi->id) }}?modal=1'; iframeTitle = 'Invoice Reservasi'; showIframeModal = true" class="text-green-500 hover:text-green-700 dark:text-green-400 dark:hover:text-green-200 transition-colors" title="Invoice">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </button>
                        @endcan
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $reservasis->appends(['q' => request('q')])->links() }}
</div>
