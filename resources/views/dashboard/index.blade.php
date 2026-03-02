<x-app-layout>
    @php
        $user = Auth::user();
    @endphp

    @if($user->hasRole('Tamu'))
        {{-- View Khusus Tamu --}}
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6 xl:grid-cols-4 2xl:gap-7.5">
            <!-- Welcome Card -->
            <div class="col-span-12 card">
                <h2 class="text-2xl font-bold text-black dark:text-white">Selamat Datang, {{ Auth::user()->nama_lengkap }}!</h2>
                <p class="mt-2 text-sm text-muted">Kelola reservasi Anda dengan mudah di sini.</p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-12 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5">
            <div class="col-span-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="text-xl font-bold text-black dark:text-white">Reservasi Saya</h4>
                        <a href="{{ route('reservasi.create') }}" class="btn-primary">
                            Buat Reservasi Baru
                        </a>
                    </div>
                    
                    <div class="p-0">
                        @if(isset($activeReservations) && $activeReservations->count() > 0)
                        <div class="table-wrapper">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Kamar</th>
                                        <th class="text-center">Check-In</th>
                                        <th class="text-center">Check-Out</th>
                                        <th class="text-center hidden sm:table-cell">Status</th>
                                        <th class="text-center hidden sm:table-cell">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activeReservations as $booking)
                                    <tr>
                                        <td>
                                            <p class="font-medium">{{ $booking->reservasiKamars->first()->kamar->tipeKamar->nama_tipe ?? 'Kamar Standar' }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p>{{ $booking->tanggal_checkin->format('d M Y') }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p>{{ $booking->tanggal_checkout->format('d M Y') }}</p>
                                        </td>
                                        <td class="text-center hidden sm:table-cell">
                                            @php
                                                $badgeClass = 'badge-secondary';
                                                if ($booking->status_reservasi == 'DISETUJUI') {
                                                    $badgeClass = 'badge-success';
                                                } else if ($booking->status_reservasi == 'CHECKIN') {
                                                    $badgeClass = 'badge-primary';
                                                } else if ($booking->status_reservasi == 'CHECKOUT') {
                                                    $badgeClass = 'badge-secondary';
                                                } else if ($booking->status_reservasi == 'PENDING') {
                                                    $badgeClass = 'badge-warning';
                                                } else if ($booking->status_reservasi == 'DIBATALKAN') {
                                                    $badgeClass = 'badge-danger';
                                                }
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">
                                                {{ $booking->status_reservasi }}
                                            </span>
                                        </td>
                                        <td class="text-center hidden sm:table-cell">
                                            <a href="{{ route('reservasi.show', $booking->id) }}" class="text-primary hover:underline">Detail</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="py-6 text-center text-muted">
                            Belum ada reservasi aktif.
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    @else
        {{-- View Dashboard Staff, Manager, Owner & Super Admin (Optimized Grid) --}}
        
        {{-- WIDGETS TOP ROW: OWNER / MANAGER / ADMIN / SUPER ADMIN --}}
        @if($user->hasRole(['Owner', 'Manager', 'Super Admin', 'Admin', 'Admin Operasional']))
        <div class="mt-4 grid grid-cols-1 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5 mb-6">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4 md:gap-6 2xl:gap-8">
                <!-- Total Revenue (Month) -->
                <div class="card flex flex-col">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-success/10 mb-3 text-success">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-black dark:text-white">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</h4>
                        <span class="text-body dark:text-bodydark text-xs font-medium uppercase tracking-wider">Revenue (Bulan Ini)</span>
                        <div class="mt-1 flex items-center gap-1 text-xs">
                            @if(isset($revenueGrowth) && $revenueGrowth > 0)
                                <span class="text-success flex items-center"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg> +{{ $revenueGrowth }}%</span>
                            @elseif(isset($revenueGrowth) && $revenueGrowth < 0)
                                <span class="text-danger flex items-center"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg> {{ $revenueGrowth }}%</span>
                            @endif
                            <span class="text-gray-400">vs Bulan Lalu</span>
                        </div>
                    </div>
                </div>

                <!-- Occupancy Rate (Month) -->
                <div class="card flex flex-col">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 mb-3 text-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-black dark:text-white">{{ $monthlyOccupancyRate ?? 0 }}%</h4>
                        <span class="text-body dark:text-bodydark text-xs font-medium uppercase tracking-wider">Occ. Rate (Bulan Ini)</span>
                        <p class="mt-1 text-xs text-gray-500">Estimasi Kamar Terjual vs Kapasitas</p>
                    </div>
                </div>

                <!-- ADR -->
                <div class="card flex flex-col">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-purple-100 mb-3 text-purple-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-black dark:text-white">Rp {{ number_format($adr ?? 0, 0, ',', '.') }}</h4>
                        <span class="text-body dark:text-bodydark text-xs font-medium uppercase tracking-wider">ADR</span>
                        <p class="mt-1 text-xs text-gray-500">Average Daily Rate</p>
                    </div>
                </div>

                <!-- RevPAR -->
                <div class="card flex flex-col">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 mb-3 text-blue-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-black dark:text-white">Rp {{ number_format($revpar ?? 0, 0, ',', '.') }}</h4>
                        <span class="text-body dark:text-bodydark text-xs font-medium uppercase tracking-wider">RevPAR</span>
                        <p class="mt-1 text-xs text-gray-500">Revenue Per Available Room</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- WIDGETS TOP ROW: HOUSE রুমেKEEPING --}}
        @if($user->hasRole('Housekeeping'))
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 2xl:gap-8 mt-4 mb-6">
            <!-- Dirty Rooms -->
            <div class="card flex flex-col items-center justify-center p-6 bg-white dark:bg-boxdark rounded-lg shadow-sm border border-stroke dark:border-strokedark transition-all hover:shadow-md">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-danger/10 mb-4 text-danger">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </div>
                <h4 class="text-3xl font-bold text-black dark:text-white mb-1">{{ $dirtyRoomsCount ?? 0 }}</h4>
                <span class="text-danger text-xs font-bold uppercase tracking-widest">Kamar Kotor</span>
            </div>
            <!-- Cleaning In Progress -->
            <div class="card flex flex-col items-center justify-center p-6 bg-white dark:bg-boxdark rounded-lg shadow-sm border border-stroke dark:border-strokedark transition-all hover:shadow-md">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-warning/10 mb-4 text-warning">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h4 class="text-3xl font-bold text-black dark:text-white mb-1">{{ $cleaningInProgressCount ?? 0 }}</h4>
                <span class="text-warning text-xs font-bold uppercase tracking-widest">Dibersihkan</span>
            </div>
            <!-- Ready Rooms -->
            <div class="card flex flex-col items-center justify-center p-6 bg-white dark:bg-boxdark rounded-lg shadow-sm border border-stroke dark:border-strokedark transition-all hover:shadow-md">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-success/10 mb-4 text-success">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h4 class="text-3xl font-bold text-black dark:text-white mb-1">{{ $readyRoomsCount ?? 0 }}</h4>
                <span class="text-success text-xs font-bold uppercase tracking-widest">Siap Pakai</span>
            </div>
            <!-- Checkout Today -->
            <div class="card flex flex-col items-center justify-center p-6 bg-white dark:bg-boxdark rounded-lg shadow-sm border border-stroke dark:border-strokedark transition-all hover:shadow-md">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-primary/10 mb-4 text-primary">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </div>
                <h4 class="text-3xl font-bold text-black dark:text-white mb-1">{{ $checkoutTodayCount ?? 0 }}</h4>
                <span class="text-primary text-xs font-bold uppercase tracking-widest">Checkout</span>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-12 gap-4 md:gap-6 2xl:gap-8 {{ $user->hasRole(['Owner', 'Manager', 'Super Admin', 'Admin', 'Admin Operasional', 'Housekeeping']) ? '' : 'mt-4 md:mt-6 2xl:mt-7.5' }}">
            
            <!-- MAIN COLUMN (LEFT/FULL) -->
            <div class="col-span-12 @if(!$user->hasRole('Housekeeping')) xl:col-span-8 @endif flex flex-col gap-6">
                
                {{-- 1. RESEPSIONIS WIDGETS --}}
                @if($user->hasRole(['Front Office', 'Admin Operasional', 'Admin', 'Super Admin']))
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6 2xl:gap-8">
                    <!-- CheckIn Today -->
                    <div class="card flex flex-col">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-success/10 mb-4">
                            <svg class="fill-success" width="22" height="22" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20ZM12.88 15.88L17.12 11.64L15.71 10.23L12 13.94L9.71 11.65L8.29 13.06L12 16.77L12.88 15.88ZM11 7H13V9H11V7Z" /></svg>
                        </div>
                        <div>
                            <h4 class="text-2xl font-bold text-black dark:text-white">{{ $checkInTodayCount ?? 0 }}</h4>
                            <span class="text-body dark:text-bodydark text-sm font-medium">Check-In Hari Ini</span>
                        </div>
                    </div>
                    <!-- CheckOut Today -->
                    <div class="card flex flex-col">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-danger/10 mb-4 text-danger">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-2xl font-bold text-black dark:text-white">{{ $checkOutTodayCount ?? 0 }}</h4>
                            <span class="text-body dark:text-bodydark text-sm font-medium">Check-Out Hari Ini</span>
                        </div>
                    </div>
                    <!-- Pending Reservations -->
                    <div class="card flex flex-col">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-warning/10 mb-4 text-warning">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-2xl font-bold text-black dark:text-white">{{ $pendingReservationsCount ?? 0 }}</h4>
                            <span class="text-body dark:text-bodydark text-sm font-medium">Reservasi Pending</span>
                        </div>
                    </div>
                </div>

                <!-- Arrival List (Hanya untuk Front Office di kiri) -->
                @if($user->hasRole('Front Office'))
                <div class="card">
                    <div class="card-header flex items-center justify-between">
                        <h4 class="font-semibold text-black dark:text-white">Tamu Akan Datang (Arrival List)</h4>
                        <a href="{{ route('reservasi.create') }}" class="text-sm text-primary hover:underline">+ Reservasi Manual</a>
                    </div>
                    @include('modules.reservasi.partials.arrival-list', ['arrivals' => $arrivals ?? []])
                </div>
                @endif
                @endif
                
                {{-- 2. KEUANGAN WIDGETS --}}
                @if($user->hasRole(['Keuangan']))
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6 2xl:gap-8">
                    <!-- Income Today -->
                    <div class="card flex flex-col">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-success/10 mb-4 text-success">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-black dark:text-white">Rp {{ number_format($incomeToday ?? 0, 0, ',', '.') }}</h4>
                            <span class="text-body dark:text-bodydark text-xs font-medium">Pendapatan Hari Ini</span>
                        </div>
                    </div>
                    <!-- Income Month -->
                    <div class="card flex flex-col">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary/10 mb-4 text-primary">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-black dark:text-white">Rp {{ number_format($incomeThisMonth ?? 0, 0, ',', '.') }}</h4>
                            <span class="text-body dark:text-bodydark text-xs font-medium">Pendapatan Bulan Ini</span>
                        </div>
                    </div>
                    <!-- Verification Pending -->
                    <div class="card flex flex-col">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-warning/10 mb-4 text-warning">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-black dark:text-white">{{ $pendingVerificationCount ?? 0 }}</h4>
                            <span class="text-body dark:text-bodydark text-xs font-medium">Pending Verifikasi</span>
                        </div>
                    </div>
                </div>
                @endif
                
                {{-- HOUSEKEEPING WIDGETS (Table) --}}
                @if($user->hasRole('Housekeeping'))
                <!-- Room Status List -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="font-semibold text-black dark:text-white">List Kamar & Status Kebersihan</h4>
                    </div>
                    @include('modules.kamar.partials.status-grid', ['rooms' => $rooms ?? []])
                </div>
                @endif

                {{-- Chart Pemasukan 7 Hari (Keuangan & Management) --}}
                @if($user->hasRole(['Owner', 'Manager', 'Super Admin', 'Admin', 'Admin Operasional', 'Keuangan']))
                    @includeWhen(view()->exists('dashboard.partials.charts-finance'), 'dashboard.partials.charts-finance')
                @endif
                
                {{-- Full Charts (Monthly) for Management --}}
                @if($user->hasRole(['Owner', 'Manager', 'Super Admin', 'Admin', 'Admin Operasional']))
                    @includeWhen(view()->exists('dashboard.partials.charts'), 'dashboard.partials.charts')
                @endif
                
            </div>
            
            <!-- KOLOM KANAN: WIDGETS SAMPING -->
            @if(!$user->hasRole('Housekeeping'))
            <div class="col-span-12 xl:col-span-4 flex flex-col gap-6">
                {{-- Quick Stats Card (Ketersediaan Kamar) --}}
                <div class="card">
                    <div class="card-header border-b border-gray-100 dark:border-strokedark pb-4 mb-4">
                        <h3 class="font-bold text-lg text-black dark:text-white">Ketersediaan Kamar</h3>
                    </div>
                    <div class="flex flex-col gap-6">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-body dark:text-bodydark text-sm">Kamar Tersedia</span>
                            <span class="font-bold text-lg text-success">{{ $availableRoomsCount ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-body dark:text-bodydark text-sm">Kamar Terisi</span>
                            <span class="font-bold text-lg text-primary">{{ $occupiedRoomsCount ?? 0 }}</span>
                        </div>
                    </div>
                </div>

                {{-- Recent Bookings (All Except Housekeeping, Owner) --}}
                @if(!$user->hasRole(['Owner']))
                <div class="card">
                    <div class="card-header border-b border-gray-100 dark:border-strokedark pb-4 mb-4">
                        <h3 class="font-bold text-lg text-black dark:text-white">Reservasi Terbaru</h3>
                    </div>
                    <div class="flex flex-col gap-6">
                        @foreach($recentBookings ?? [] as $booking)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-sm">
                                    {{ substr($booking->user->nama_lengkap ?? 'U', 0, 1) }}
                                </div>
                                <div class="flex flex-col">
                                    <h5 class="font-semibold text-black dark:text-white text-sm">{{ $booking->user->nama_lengkap ?? 'User' }}</h5>
                                    <span class="text-xs text-body dark:text-bodydark">{{ $booking->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            @php
                                $badgeClass = 'badge-secondary';
                                if ($booking->status_reservasi == 'DISETUJUI') $badgeClass = 'badge-success';
                                elseif ($booking->status_reservasi == 'CHECKIN') $badgeClass = 'badge-primary';
                                elseif ($booking->status_reservasi == 'CHECKOUT') $badgeClass = 'badge-secondary';
                                elseif ($booking->status_reservasi == 'PENDING') $badgeClass = 'badge-warning';
                                elseif ($booking->status_reservasi == 'DIBATALKAN') $badgeClass = 'badge-danger';
                                elseif ($booking->status_reservasi == 'MENUNGGU_PEMBAYARAN') $badgeClass = 'badge-warning';
                            @endphp
                            <span class="badge {{ $badgeClass }} text-xs px-3 py-1">
                                {{ str_replace('_', ' ', $booking->status_reservasi) }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Arrival List (Khusus Admin/Super Admin di Kanan agar layout tidak terlalu panjang ke bawah) --}}
                @if($user->hasRole(['Admin', 'Super Admin', 'Admin Operasional']))
                <div class="card">
                    <div class="card-header border-b border-gray-100 dark:border-strokedark pb-4 mb-4 flex items-center justify-between">
                        <h3 class="font-bold text-lg text-black dark:text-white">Tamu Akan Datang</h3>
                        <a href="{{ route('reservasi.create') }}" class="text-xs text-primary hover:underline">+ Tambah</a>
                    </div>
                    <div class="p-0">
                        @include('modules.reservasi.partials.arrival-list', ['arrivals' => $arrivals ?? []])
                    </div>
                </div>
                @endif

            </div>
            @endif
            
        </div>
    @endif
</x-app-layout>
