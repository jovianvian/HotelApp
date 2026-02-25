<x-app-layout>
    @php
        $user = Auth::user();
    @endphp

    @if($user->hasRole('Tamu'))
        {{-- View Khusus Tamu --}}
        {{-- ... (tetap sama) --}}
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6 xl:grid-cols-4 2xl:gap-7.5">
            <!-- Welcome Card -->
            <div class="col-span-12 card">
                <h2 class="text-2xl font-bold text-main">Selamat Datang, {{ Auth::user()->nama_lengkap }}!</h2>
                <p class="mt-2 text-sm text-muted">Kelola reservasi Anda dengan mudah di sini.</p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-12 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5">
            <div class="col-span-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="text-xl font-bold text-main">Reservasi Saya</h4>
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
                                                if($booking->status_reservasi == 'DISETUJUI') $badgeClass = 'badge-success';
                                                elseif($booking->status_reservasi == 'CHECKIN') $badgeClass = 'badge-primary';
                                                elseif($booking->status_reservasi == 'CHECKOUT') $badgeClass = 'badge-secondary';
                                                elseif($booking->status_reservasi == 'PENDING') $badgeClass = 'badge-warning';
                                                elseif($booking->status_reservasi == 'DIBATALKAN') $badgeClass = 'badge-danger';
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
        {{-- View Dashboard Staff, Manager, Owner & Super Admin (Widget Based) --}}
        
        <div class="grid grid-cols-12 gap-4 md:gap-6 2xl:gap-8">
            
            <!-- KOLOM KIRI: WIDGETS UTAMA -->
            <div class="col-span-12 xl:col-span-8 flex flex-col gap-6">
                
                {{-- 1. RESEPSIONIS WIDGETS --}}
                @if($user->hasRole('Resepsionis') || $user->hasRole('Manager') || $user->hasRole('Super Admin'))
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
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-danger/10 mb-4">
                            <svg class="fill-danger" width="22" height="22" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20ZM12.88 15.88L17.12 11.64L15.71 10.23L12 13.94L9.71 11.65L8.29 13.06L12 16.77L12.88 15.88ZM11 7H13V9H11V7Z" /></svg>
                        </div>
                        <div>
                            <h4 class="text-2xl font-bold text-black dark:text-white">{{ $checkOutTodayCount ?? 0 }}</h4>
                            <span class="text-body dark:text-bodydark text-sm font-medium">Check-Out Hari Ini</span>
                        </div>
                    </div>
                    <!-- Pending Reservations -->
                    <div class="card flex flex-col">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-warning/10 mb-4">
                            <svg class="fill-warning" width="22" height="22" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-2xl font-bold text-black dark:text-white">{{ $pendingReservationsCount ?? 0 }}</h4>
                            <span class="text-body dark:text-bodydark text-sm font-medium">Reservasi Pending</span>
                        </div>
                    </div>
                </div>

                <!-- Arrival List -->
                <div class="card">
                    <div class="card-header flex items-center justify-between">
                        <h4 class="font-semibold text-black dark:text-white">Tamu Akan Datang (Arrival List)</h4>
                        <a href="{{ route('reservasi.create') }}" class="text-sm text-primary hover:underline">+ Reservasi Manual</a>
                    </div>
                    @include('modules.reservasi.partials.arrival-list', ['arrivals' => $arrivals ?? []])
                </div>
                @endif

                {{-- 2. KEUANGAN WIDGETS --}}
                @if($user->hasRole('Keuangan') || $user->hasRole('Manager') || $user->hasRole('Super Admin'))
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6 2xl:gap-8">
                    <!-- Income Today -->
                    <div class="card flex flex-col">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-success/10 mb-4">
                            <svg class="fill-success" width="22" height="22" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-black dark:text-white">Rp {{ number_format($incomeToday ?? 0, 0, ',', '.') }}</h4>
                            <span class="text-body dark:text-bodydark text-xs font-medium">Pendapatan Hari Ini</span>
                        </div>
                    </div>
                    <!-- Income Month -->
                    <div class="card flex flex-col">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary/10 mb-4">
                            <svg class="fill-primary" width="22" height="22" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-black dark:text-white">Rp {{ number_format($incomeThisMonth ?? 0, 0, ',', '.') }}</h4>
                            <span class="text-body dark:text-bodydark text-xs font-medium">Pendapatan Bulan Ini</span>
                        </div>
                    </div>
                    <!-- Verification Pending -->
                    <div class="card flex flex-col">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-warning/10 mb-4">
                            <svg class="fill-warning" width="22" height="22" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-black dark:text-white">{{ $pendingVerificationCount ?? 0 }}</h4>
                            <span class="text-body dark:text-bodydark text-xs font-medium">Pending Verifikasi</span>
                        </div>
                    </div>
                </div>

                {{-- Chart Pemasukan 7 Hari (Keuangan & Manager & Owner) --}}
                {{-- @include('dashboard.partials.charts-finance') --}}
                @endif

                {{-- 3. HOUSEKEEPING WIDGETS --}}
                @if($user->hasRole('Housekeeping') || $user->hasRole('Manager') || $user->hasRole('Super Admin'))
                <div class="grid grid-cols-1 gap-4 md:grid-cols-4 md:gap-6 2xl:gap-8">
                    <!-- Dirty Rooms -->
                    <div class="card flex flex-col">
                        <h4 class="text-2xl font-bold text-danger">{{ $dirtyRoomsCount ?? 0 }}</h4>
                        <span class="text-body dark:text-bodydark text-xs font-medium uppercase">Kamar Kotor</span>
                    </div>
                    <!-- Cleaning In Progress -->
                    <div class="card flex flex-col">
                        <h4 class="text-2xl font-bold text-warning">{{ $cleaningInProgressCount ?? 0 }}</h4>
                        <span class="text-body dark:text-bodydark text-xs font-medium uppercase">Dibersihkan</span>
                    </div>
                    <!-- Ready Rooms -->
                    <div class="card flex flex-col">
                        <h4 class="text-2xl font-bold text-success">{{ $readyRoomsCount ?? 0 }}</h4>
                        <span class="text-body dark:text-bodydark text-xs font-medium uppercase">Siap Pakai</span>
                    </div>
                    <!-- Checkout Today -->
                    <div class="card flex flex-col">
                        <h4 class="text-2xl font-bold text-primary">{{ $checkoutTodayCount ?? 0 }}</h4>
                        <span class="text-body dark:text-bodydark text-xs font-medium uppercase">Checkout</span>
                    </div>
                </div>
                
                <!-- Room Status List -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="font-semibold text-black dark:text-white">List Kamar & Status Kebersihan</h4>
                    </div>
                    @include('modules.kamar.partials.status-grid', ['rooms' => $rooms ?? []])
                </div>
                @endif

                {{-- 4. OWNER & MANAGER HIGH LEVEL WIDGETS --}}
                @if($user->hasRole('Owner') || $user->hasRole('Manager') || $user->hasRole('Super Admin'))
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6 2xl:gap-8">
                    <!-- Occupancy Rate -->
                    <div class="card flex flex-col">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary/10 mb-4">
                            <svg class="fill-primary" width="22" height="22" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20ZM12.88 15.88L17.12 11.64L15.71 10.23L12 13.94L9.71 11.65L8.29 13.06L12 16.77L12.88 15.88ZM11 7H13V9H11V7Z" /></svg>
                        </div>
                        <div>
                            <h4 class="text-2xl font-bold text-black dark:text-white">{{ $occupancyRate ?? 0 }}%</h4>
                            <span class="text-body dark:text-bodydark text-sm font-medium">Occupancy Rate</span>
                        </div>
                    </div>
                    <!-- Growth -->
                    <div class="card flex flex-col">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-success/10 mb-4">
                            <svg class="fill-success" width="22" height="22" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-2xl font-bold text-black dark:text-white">{{ $revenueGrowth ?? 0 }}%</h4>
                            <span class="text-body dark:text-bodydark text-sm font-medium">Growth vs Last Month</span>
                        </div>
                    </div>
                    <!-- Profit Margin (Dummy) -->
                    <div class="card flex flex-col">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-secondary/10 mb-4">
                            <svg class="fill-secondary" width="22" height="22" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-2xl font-bold text-black dark:text-white">24.5%</h4>
                            <span class="text-body dark:text-bodydark text-sm font-medium">Net Profit Margin</span>
                        </div>
                    </div>
                </div>

                {{-- Full Charts (Monthly) for Management --}}
                @include('dashboard.partials.charts')
                @endif

            </div>

            <!-- KOLOM KANAN: OPERASIONAL & FEED -->
            <div class="col-span-12 xl:col-span-4 flex flex-col gap-6">
                
                {{-- Quick Stats Card --}}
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

                {{-- Recent Bookings (All Except Housekeeping) --}}
                @if(!$user->hasRole('Housekeeping'))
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
                            <span class="badge badge-primary text-xs px-3 py-1">
                                {{ $booking->status_reservasi }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>
        </div>
    @endif
</x-app-layout>
