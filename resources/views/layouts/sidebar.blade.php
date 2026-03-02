<aside :class="sidebarToggle ? 'translate-x-0' : '-translate-x-full'" class="absolute left-0 top-0 z-9999 flex h-screen w-72.5 flex-col overflow-y-hidden bg-white duration-300 ease-linear dark:bg-boxdark lg:static lg:translate-x-0 border-r border-stroke dark:border-strokedark" @click.outside="sidebarToggle = false">
    <!-- SIDEBAR HEADER -->
    <div class="flex items-center justify-between gap-2 px-6 py-4 lg:py-4">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-4">
             <!-- Logo Icon -->
             <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <span class="text-2xl font-bold text-black dark:text-white">
                {{ \App\Models\PengaturanAplikasi::where('kunci_pengaturan', 'nama_hotel')->value('nilai_pengaturan') ?? 'HotelApp' }}
            </span>
        </a>

        <button class="block lg:hidden" @click="sidebarToggle = !sidebarToggle">
            <svg class="fill-current" width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19 8.175H2.98748L9.36248 1.6875C9.69998 1.35 9.69998 0.825 9.36248 0.4875C9.02498 0.15 8.49998 0.15 8.16248 0.4875L0.399976 8.3625C0.0624756 8.7 0.0624756 9.225 0.399976 9.5625L8.16248 17.4375C8.31248 17.5875 8.53748 17.7 8.76248 17.7C8.98748 17.7 9.17498 17.625 9.36248 17.475C9.69998 17.1375 9.69998 16.6125 9.36248 16.275L3.02498 9.8625H19C19.45 9.8625 19.825 9.4875 19.825 9.0375C19.825 8.55 19.45 8.175 19 8.175Z" fill=""/>
            </svg>
        </button>
    </div>
    <!-- SIDEBAR HEADER -->

    <div class="no-scrollbar flex flex-col overflow-y-auto duration-300 ease-linear">
        <!-- Sidebar Menu -->
        <nav class="mt-5 px-4 py-4 lg:mt-9 lg:px-6">
            <!-- Menu Group -->
            <div>
                <h3 class="mb-4 ml-4 text-sm font-semibold text-bodydark2">MENU UTAMA</h3>

            <ul class="mb-6 flex flex-col gap-1.5">
                <!-- Dashboard Item (Accessible by All Authenticated) -->
                <li>
                    <a href="{{ auth()->check() ? route('dashboard') : url('/') }}" class="group relative flex items-center gap-2.5 rounded-sm py-2 px-4 font-medium duration-300 ease-in-out hover:bg-gray dark:hover:bg-meta-4 {{ request()->routeIs('dashboard') || request()->is('/') ? 'bg-primary/5 text-primary dark:bg-meta-4 dark:text-white' : 'text-body dark:text-bodydark1' }}">
                        <svg class="fill-current" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.56875 13.5H0.5625V4.5H5.56875V13.5ZM6.69375 13.5H11.7V0.5625H6.69375V13.5ZM12.825 13.5H17.8313V6.75H12.825V13.5Z" fill=""/>
                        </svg>
                        Dashboard
                    </a>
                </li>

                <!-- Inbox Item (Authenticated) -->
                @auth
                @unless(auth()->user()->hasRole(['Housekeeping', 'Tamu']))
                <li>
                    <a href="{{ route('inbox.index') }}" class="group relative flex items-center gap-2.5 rounded-sm py-2 px-4 font-medium duration-300 ease-in-out hover:bg-gray dark:hover:bg-meta-4 {{ request()->routeIs('inbox.*') ? 'bg-primary/5 text-primary dark:bg-meta-4 dark:text-white' : 'text-body dark:text-bodydark1' }}">
                        <svg class="fill-current" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M22 6l-10 7L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Inbox
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-red-500 px-2 py-0.5 text-xs font-medium text-white">
                                {{ auth()->user()->unreadNotifications->count() }}
                            </span>
                        @endif
                    </a>
                </li>
                @endunless
                @endauth

                <!-- Public Catalog (Accessible by All) -->
                <li>
                    <a href="{{ route('kamar.index') }}" class="group relative flex items-center gap-2.5 rounded-sm py-2 px-4 font-medium duration-300 ease-in-out hover:bg-gray dark:hover:bg-meta-4 {{ request()->routeIs('kamar.*') ? 'bg-primary/5 text-primary dark:bg-meta-4 dark:text-white' : 'text-body dark:text-bodydark1' }}">
                        <svg class="fill-current" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 4H10V10H4V4ZM14 4H20V10H14V4ZM4 14H10V20H4V14ZM14 14H20V20H14V14Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Katalog Kamar
                    </a>
                </li>

                @auth
                    @php $user = auth()->user(); @endphp

                    {{-- RESERVASI SAYA (Tamu Only) --}}
                    @if($user->hasRole('Tamu'))
                    <li>
                        <a href="{{ route('reservasi.index') }}" class="group relative flex items-center gap-2.5 rounded-sm py-2 px-4 font-medium duration-300 ease-in-out hover:bg-gray dark:hover:bg-meta-4 {{ request()->routeIs('reservasi.*') ? 'bg-primary/5 text-primary dark:bg-meta-4 dark:text-white' : 'text-body dark:text-bodydark1' }}">
                            <svg class="fill-current" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M19 4H5C3.89543 4 3 4.89543 3 6V20C3 21.1046 3.89543 22 5 22H19C20.1046 22 21 21.1046 21 20V6C21 4.89543 20.1046 4 19 4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16 2V6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8 2V6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3 10H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Reservasi Saya
                        </a>
                    </li>
                    @endif

                    {{-- MANAJEMEN RESERVASI (Staff/Admin - not Tamu, they have their own menu) --}}
                    @if($user->can('reservation.view') && !$user->hasRole(['Tamu', 'Owner']))
                    <li>
                        <a href="{{ route('reservasi.index') }}" class="group relative flex items-center gap-2.5 rounded-sm py-2 px-4 font-medium duration-300 ease-in-out hover:bg-gray dark:hover:bg-meta-4 {{ request()->routeIs('reservasi.index') || request()->routeIs('reservasi.show') ? 'bg-primary/5 text-primary dark:bg-meta-4 dark:text-white' : 'text-body dark:text-bodydark1' }}">
                            <svg class="fill-current" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M19 4H5C3.89543 4 3 4.89543 3 6V20C3 21.1046 3.89543 22 5 22H19C20.1046 22 21 21.1046 21 20V6C21 4.89543 20.1046 4 19 4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16 2V6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8 2V6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3 10H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Data Reservasi
                        </a>
                    </li>
                    @endif

                    @can('payment.verify')
                    <li>
                        <a href="{{ route('admin.pembayaran.verifikasi') }}" class="group relative flex items-center gap-2.5 rounded-sm py-2 px-4 font-medium duration-300 ease-in-out hover:bg-gray dark:hover:bg-meta-4 {{ request()->routeIs('admin.pembayaran.verifikasi') ? 'bg-primary/5 text-primary dark:bg-meta-4 dark:text-white' : 'text-body dark:text-bodydark1' }}">
                            <svg class="fill-current" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm-1.177-7.86l7.07-7.071-1.414-1.414-5.656 5.657-2.829-2.829-1.414 1.414 4.243 4.242z" fill="currentColor"/>
                            </svg>
                            Verifikasi Pembayaran
                            @php
                                $pendingPaymentCount = App\Models\Pembayaran::where('status', 'MENUNGGU_VERIFIKASI')->count();
                            @endphp
                            @if($pendingPaymentCount > 0)
                                <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full ml-auto">
                                    {{ $pendingPaymentCount }}
                                </span>
                            @endif
                        </a>
                    </li>
                    @endcan

                    {{-- MANAJEMEN KAMAR (Admin/Manager/Super Admin) --}}
                    @if($user->hasRole(['Super Admin', 'Admin', 'Admin Operasional', 'Manager']))
                    <li x-data="{ open: {{ request()->routeIs('admin.kamar.*') || request()->routeIs('admin.tipe-kamar.*') || request()->routeIs('admin.fasilitas.*') ? 'true' : 'false' }} }">
                        <a href="#" @click.prevent="open = !open" class="group relative flex items-center gap-2.5 rounded-sm py-2 px-4 font-medium duration-300 ease-in-out hover:bg-gray dark:hover:bg-meta-4 {{ request()->routeIs('admin.kamar.*') || request()->routeIs('admin.tipe-kamar.*') ? 'bg-gray dark:bg-meta-4' : 'text-body dark:text-bodydark1' }}">
                            <svg class="fill-current" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Manajemen Kamar
                            <svg class="absolute right-4 top-1/2 -translate-y-1/2 fill-current" :class="{ 'rotate-180': open }" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M4.41107 6.9107C4.73651 6.58527 5.26414 6.58527 5.58958 6.9107L10.0003 11.3214L14.4111 6.91071C14.7365 6.58527 15.2641 6.58527 15.5896 6.91071C15.915 7.23614 15.915 7.76378 15.5896 8.08922L10.5896 13.0892C10.2641 13.4147 9.73651 13.4147 9.41107 13.0892L4.41107 8.08922C4.08563 7.76378 4.08563 7.23614 4.41107 6.9107Z" fill="" />
                            </svg>
                        </a>
                        <div class="overflow-hidden" x-show="open" x-transition>
                            <ul class="mt-2 mb-3 flex flex-col gap-1 pl-6">
                                <li>
                                    <a href="{{ route('admin.kamar.index') }}" class="group relative flex items-center gap-2.5 rounded-md px-4 py-2 font-medium duration-300 ease-in-out {{ request()->routeIs('admin.kamar.*') ? 'bg-gray-100 text-primary dark:bg-meta-4 dark:text-white' : 'text-body hover:text-black dark:text-bodydark2 dark:hover:text-white' }}">
                                        Daftar Kamar
                                    </a>
                                </li>
                                @if($user->can('room.create') || $user->hasRole(['Manager'])) {{-- Admin, Manager can see these --}}
                                <li>
                                    <a href="{{ route('admin.tipe-kamar.index') }}" class="group relative flex items-center gap-2.5 rounded-md px-4 py-2 font-medium duration-300 ease-in-out {{ request()->routeIs('admin.tipe-kamar.*') ? 'bg-gray-100 text-primary dark:bg-meta-4 dark:text-white' : 'text-body hover:text-black dark:text-bodydark2 dark:hover:text-white' }}">
                                        Tipe Kamar
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.fasilitas.index') }}" class="group relative flex items-center gap-2.5 rounded-md px-4 py-2 font-medium duration-300 ease-in-out {{ request()->routeIs('admin.fasilitas.*') ? 'bg-gray-100 text-primary dark:bg-meta-4 dark:text-white' : 'text-body hover:text-black dark:text-bodydark2 dark:hover:text-white' }}">
                                        Fasilitas
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </li>
                    @endif

                    {{-- KEUANGAN (Finance/Manager/Owner/SuperAdmin only) --}}
                    @if($user->hasRole(['Keuangan', 'Manager', 'Owner', 'Super Admin', 'Revenue Manager']))
                        <h3 class="mb-4 ml-4 text-sm font-semibold text-bodydark2 mt-4">KEUANGAN</h3>
                        
                        @if($user->hasRole(['Keuangan', 'Manager', 'Super Admin', 'Revenue Manager', 'Owner']))
                        <li>
                            <a href="{{ route('admin.invoices.index') }}" class="group relative flex items-center gap-2.5 rounded-sm py-2 px-4 font-medium duration-300 ease-in-out hover:bg-gray dark:hover:bg-meta-4 {{ request()->routeIs('admin.invoices.*') ? 'bg-primary/5 text-primary dark:bg-meta-4 dark:text-white' : 'text-body dark:text-bodydark1' }}">
                                <svg class="fill-current" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14 2H6C4.89543 2 4 2.89543 4 4V20C4 21.1046 4.89543 22 6 22H18C19.1046 22 20 21.1046 20 20V8L14 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14 2V8H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16 13H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16 17H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M10 9H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Invoices
                            </a>
                        </li>
                        @endif

                        @if($user->hasRole(['Keuangan', 'Manager', 'Owner', 'Super Admin', 'Revenue Manager']))
                        <li>
                            <a href="{{ route('admin.laporan.index') }}" class="group relative flex items-center gap-2.5 rounded-sm py-2 px-4 font-medium duration-300 ease-in-out hover:bg-gray dark:hover:bg-meta-4 {{ request()->routeIs('admin.laporan.*') ? 'bg-primary/5 text-primary dark:bg-meta-4 dark:text-white' : 'text-body dark:text-bodydark1' }}">
                                <svg class="fill-current" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16 6V4C16 2.89543 15.1046 2 14 2H10C8.89543 2 8 2.89543 8 4V6H2V20C2 21.1046 2.89543 22 4 22H20C21.1046 22 22 21.1046 22 20V6H16ZM10 4H14V6H10V4ZM20 20H4V8H20V20Z" fill=""/>
                                    <path d="M12 18C13.1046 18 14 17.1046 14 16C14 14.8954 13.1046 14 12 14C10.8954 14 10 14.8954 10 16C10 17.1046 10.8954 18 12 18Z" fill=""/>
                                </svg>
                                Laporan Keuangan
                            </a>
                        </li>
                        @endif
                    @endif

                    {{-- SYSTEM / USER MANAGEMENT (Super Admin & Admin only) --}}
                    @if($user->hasRole(['Super Admin', 'Owner', 'Admin', 'Admin Operasional']))
                        @php
                            $isSystemAdmin = $user->hasRole(['Super Admin', 'Admin', 'Admin Operasional']);
                            $systemTitle = 'SYSTEM';
                        @endphp
                        <h3 class="mb-4 ml-4 text-sm font-semibold text-bodydark2 mt-4">{{ $systemTitle }}</h3>
                        
                        @if($isSystemAdmin)
                        <li>
                            <a href="{{ route('users.index') }}" class="group relative flex items-center gap-2.5 rounded-sm py-2 px-4 font-medium duration-300 ease-in-out hover:bg-gray dark:hover:bg-meta-4 {{ request()->routeIs('users.*') ? 'bg-primary/5 text-primary dark:bg-meta-4 dark:text-white' : 'text-body dark:text-bodydark1' }}">
                                <svg class="fill-current" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z" fill=""/>
                                </svg>
                                Manajemen User
                            </a>
                        </li>
                        @endif

                        @if($user->hasRole(['Super Admin']))
                        <li>
                            <a href="{{ route('admin.access-control.index') }}" class="group relative flex items-center gap-2.5 rounded-sm py-2 px-4 font-medium duration-300 ease-in-out hover:bg-gray dark:hover:bg-meta-4 {{ request()->routeIs('admin.access-control.*') ? 'bg-primary/5 text-primary dark:bg-meta-4 dark:text-white' : 'text-body dark:text-bodydark1' }}">
                                <svg class="fill-current" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 4C16.42 4 20 7.58 20 12C20 16.42 16.42 20 12 20C7.58 20 4 16.42 4 12C4 7.58 7.58 4 12 4ZM15 11H13V8C13 7.45 12.55 7 12 7C11.45 7 11 7.45 11 8V11H9C8.45 11 8 11.45 8 12C8 12.55 8.45 13 9 13H11V16C11 16.55 11.45 17 12 17C12.55 17 13 16.55 13 16V13H15C15.55 13 16 12.55 16 12C16 11.45 15.55 11 15 11Z" fill=""/>
                                </svg>
                                Hak Akses
                            </a>
                        </li>
                        @endif

                        @if($user->hasRole(['Super Admin', 'Owner', 'Admin', 'Admin Operasional']))
                        <li>
                            <a href="{{ route('admin.activity_logs.index') }}" class="group relative flex items-center gap-2.5 rounded-sm py-2 px-4 font-medium duration-300 ease-in-out hover:bg-gray dark:hover:bg-meta-4 {{ request()->routeIs('admin.activity_logs.*') ? 'bg-primary/5 text-primary dark:bg-meta-4 dark:text-white' : 'text-body dark:text-bodydark1' }}">
                                <svg class="fill-current" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13 3H11V13H21V11H13V3ZM19.03 7.39L20.45 5.97C20.02 5.46 19.55 4.98 19.04 4.56L17.62 5.98C16.07 4.74 14.12 4 12 4C7.03 4 3 8.03 3 13C3 17.97 7.02 22 12 22C16.98 22 21 17.97 21 13C21 10.88 20.26 8.93 19.03 7.39Z" fill=""/>
                                </svg>
                                Activity Logs
                            </a>
                        </li>
                        @endif

                        @if($user->hasRole('Super Admin'))
                        <li>
                            <a href="{{ route('admin.settings.index') }}" class="group relative flex items-center gap-2.5 rounded-sm py-2 px-4 font-medium duration-300 ease-in-out hover:bg-gray dark:hover:bg-meta-4 {{ request()->routeIs('admin.settings.*') ? 'bg-primary/5 text-primary dark:bg-meta-4 dark:text-white' : 'text-body dark:text-bodydark1' }}">
                                <svg class="fill-current" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M19.4 15C19.2669 15.3016 19.2272 15.6362 19.286 15.9606C19.3448 16.285 19.4995 16.5843 19.73 16.82L19.79 16.88C19.976 17.0657 20.1235 17.2863 20.2241 17.5291C20.3248 17.7719 20.3766 18.0322 20.3766 18.295C20.3766 18.5578 20.3248 18.8181 20.2241 19.0609C20.1235 19.3037 19.976 19.5243 19.79 19.71C19.6043 19.896 19.3837 20.0435 19.1409 20.1441C18.8981 20.2448 18.6378 20.2966 18.375 20.2966C18.1122 20.2966 17.8519 20.2448 17.6091 20.1441C17.3663 20.0435 17.1457 19.896 16.96 19.71L16.9 19.65C16.6643 19.4195 16.365 19.2648 16.0406 19.206C15.7162 19.1472 15.3816 19.1869 15.08 19.32C14.7842 19.4468 14.532 19.6572 14.3543 19.9255C14.1766 20.1938 14.0813 20.5082 14.08 20.83V21C14.08 21.5304 13.8693 22.0391 13.4942 22.4142C13.1191 22.7893 12.6104 23 12.08 23C11.5496 23 11.0409 22.7893 10.6658 22.4142C10.2907 22.0391 10.08 21.5304 10.08 21V20.91C10.0723 20.579 9.96512 20.258 9.77251 19.9887C9.5799 19.7194 9.31074 19.5143 9 19.4C8.69838 19.2669 8.36381 19.2272 8.03941 19.286C7.71502 19.3448 7.41568 19.4995 7.18 19.73L7.12 19.79C6.93425 19.976 6.71368 20.1235 6.47088 20.2241C6.22808 20.3248 5.96783 20.3766 5.705 20.3766C5.44217 20.3766 5.18192 20.3248 4.93912 20.2241C4.69632 20.1235 4.47575 19.976 4.29 19.79C4.10405 19.6043 3.95653 19.3837 3.85588 19.1409C3.75523 18.8981 3.70343 18.6378 3.70343 18.375C3.70343 18.1122 3.75523 17.8519 3.85588 17.6091C3.95653 17.3663 4.10405 17.1457 4.29 16.96L4.35 16.9C4.58054 16.6643 4.73519 16.365 4.794 16.0406C4.85282 15.7162 4.81312 15.3816 4.68 15.08C4.55324 14.7842 4.34276 14.532 4.07447 14.3543C3.80618 14.1766 3.49179 14.0813 3.17 14.08H3C2.46957 14.08 1.96086 13.8693 1.58579 13.4942C1.21071 13.1191 1 12.6104 1 12.08C1 11.5496 1.21071 11.0409 1.58579 10.6658C1.96086 10.2907 2.46957 10.08 3 10.08H3.09C3.42099 10.0723 3.742 9.96512 4.0113 9.77251C4.28059 9.5799 4.48572 9.31074 4.6 9C4.73312 8.69838 4.77282 8.36381 4.714 8.03941C4.65519 7.71502 4.50054 7.41568 4.27 7.18L4.21 7.12C4.02405 6.93425 3.87653 6.71368 3.77588 6.47088C3.67523 6.22808 3.62343 5.96783 3.62343 5.705C3.62343 5.44217 3.67523 5.18192 3.77588 4.93912C3.87653 4.69632 4.02405 4.47575 4.21 4.29C4.39575 4.10405 4.61632 3.95653 4.85912 3.85588C5.10192 3.75523 5.36217 3.70343 5.625 3.70343C5.88783 3.70343 6.14808 3.75523 6.39088 3.85588C6.63368 3.95653 6.85425 4.10405 7.04 4.29L7.1 4.35C7.33568 4.58054 7.63502 4.73519 7.95941 4.794C8.28381 4.85282 8.61838 4.81312 8.92 4.68H9C9.29577 4.55324 9.54802 4.34276 9.72569 4.07447C9.90337 3.80618 9.99872 3.49179 10 3.17V3C10 2.46957 10.2107 1.96086 10.5858 1.58579C10.9609 1.21071 11.4696 1 12 1C12.5304 1 13.0391 1.21071 13.4142 1.58579C13.7893 1.96086 14 2.46957 14 3V3.09C14.0013 3.41179 14.0966 3.72618 14.2743 3.99447C14.452 4.26276 14.7042 4.47324 15 4.6C15.3016 4.73312 15.6362 4.77282 15.9606 4.714C16.285 4.65519 16.5843 4.50054 16.82 4.27L16.88 4.21C17.0657 4.02405 17.2863 3.87653 17.5291 3.77588C17.7719 3.67523 18.0322 3.62343 18.295 3.62343C18.5578 3.62343 18.8181 3.67523 19.0609 3.77588C19.3037 3.87653 19.5243 4.02405 19.71 4.21C19.896 4.39575 20.0435 4.61632 20.1441 4.85912C20.2448 5.10192 20.2966 5.36217 20.2966 5.625C20.2966 5.88783 20.2448 6.14808 20.1441 6.39088C20.0435 6.63368 19.896 6.85425 19.71 7.04L19.65 7.1C19.4195 7.33568 19.2648 7.63502 19.206 7.95941C19.1472 8.28381 19.1869 8.61838 19.32 8.92V9C19.4468 9.29577 19.6572 9.54802 19.9255 9.72569C20.1938 9.90337 20.5082 9.99872 20.83 10H21C21.5304 10 22.0391 10.2107 22.4142 10.5858C22.7893 10.9609 23 11.4696 23 12C23 12.5304 22.7893 13.0391 22.4142 13.4142C22.0391 13.7893 21.5304 14 21 14H20.91C20.5882 14.0013 20.2738 14.0966 20.0055 14.2743C19.7372 14.452 19.5268 14.7042 19.4 15Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Pengaturan
                            </a>
                        </li>
                        @endif
                    @endif {{-- End @if($user->can('user.view') ...) --}}

                    <!-- Profile Link -->
                    <li>
                        <a href="{{ route('profile.edit') }}" class="group relative flex items-center gap-2.5 rounded-sm py-2 px-4 font-medium duration-300 ease-in-out hover:bg-gray dark:hover:bg-meta-4 {{ request()->routeIs('profile.*') ? 'bg-primary/5 text-primary dark:bg-meta-4 dark:text-white' : 'text-body dark:text-bodydark1' }}">
                            <svg class="fill-current" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Profil
                        </a>
                    </li>
                @endauth
            </ul>
            </div>
        </nav>
    </div>
</aside>