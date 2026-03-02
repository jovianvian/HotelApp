<x-app-layout>
    <div class="{{ request('modal') ? 'p-8 md:p-12' : 'mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10' }}">
        @unless(request('modal'))
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-title-md2 font-bold text-black dark:text-white">
                Detail Reservasi
            </h2>
            <nav>
                <ol class="flex items-center gap-2">
                    <li><a class="font-medium" href="{{ route('dashboard') }}">Dashboard /</a></li>
                    <li><a class="font-medium" href="{{ route('reservasi.index') }}">Reservasi /</a></li>
                    <li class="font-medium text-primary">{{ $reservasi->kode_booking }}</li>
                </ol>
            </nav>
        </div>
        @endunless

        <div class="grid grid-cols-1 gap-9 xl:grid-cols-2" id="reservation-detail-container" data-status="{{ $reservasi->status_reservasi }}" data-payment-status="{{ $reservasi->status_bayar }}">
            <!-- Left Column: Details -->
            <div class="flex flex-col gap-9">
                <div class="rounded-xl border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
                    <div class="border-b border-stroke py-6 px-10 dark:border-strokedark bg-gray-50 dark:bg-meta-4 rounded-t-xl">
                        <h3 class="font-bold text-black dark:text-white uppercase tracking-wider text-sm">
                            Informasi Reservasi
                        </h3>
                    </div>
                    <div class="p-10">
                        <div class="mb-8 flex flex-col gap-8 xl:flex-row">
                            <div class="w-full xl:w-1/2">
                                <label class="mb-3 block text-xs font-bold text-gray-400 uppercase tracking-wider">Kode Booking</label>
                                <div class="text-3xl font-black text-black dark:text-white font-mono tracking-tight">
                                    {{ $reservasi->kode_booking }}
                                </div>
                            </div>
                            <div class="w-full xl:w-1/2">
                                <label class="mb-3 block text-xs font-bold text-gray-400 uppercase tracking-wider">Status Reservasi</label>
                                <div id="status-badge-container">
                                    @php
                                        $statusClass = match($reservasi->status_reservasi) {
                                            'DISETUJUI' => 'bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400 border-green-200 dark:border-green-800 ring-green-600/20',
                                            'CHECKIN' => 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 border-blue-200 dark:border-blue-800 ring-blue-600/20',
                                            'CHECKOUT' => 'bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-200 dark:border-gray-700 ring-gray-600/20',
                                            'MENUNGGU_PEMBAYARAN' => 'bg-yellow-50 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 border-yellow-200 dark:border-yellow-800 ring-yellow-600/20',
                                            'DIBATALKAN' => 'bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 border-red-200 dark:border-red-800 ring-red-600/20',
                                            default => 'bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-200 dark:border-gray-700'
                                        };
                                    @endphp
                                    <div class="inline-flex items-center px-4 py-2 rounded-full border text-sm font-bold ring-1 ring-inset {{ $statusClass }}">
                                        {{ str_replace('_', ' ', $reservasi->status_reservasi) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-8 flex flex-col gap-8 xl:flex-row border-b border-stroke dark:border-strokedark pb-8">
                            <div class="w-full xl:w-1/2">
                                <label class="mb-3 block text-xs font-bold text-gray-400 uppercase tracking-wider">Check-In</label>
                                <div class="text-xl font-bold text-black dark:text-white">
                                    {{ $reservasi->tanggal_checkin->format('d M Y') }}
                                </div>
                            </div>
                            <div class="w-full xl:w-1/2">
                                <label class="mb-3 block text-xs font-bold text-gray-400 uppercase tracking-wider">Check-Out</label>
                                <div class="text-xl font-bold text-black dark:text-white">
                                    {{ $reservasi->tanggal_checkout->format('d M Y') }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="mb-4 block text-xs font-bold text-gray-400 uppercase tracking-wider">Kamar yang Dipesan</label>
                            <div class="flex flex-col gap-4">
                                @foreach($reservasi->reservasiKamars as $rk)
                                    <div class="flex items-center gap-6 border border-stroke p-6 rounded-2xl bg-gray-50/50 dark:bg-meta-4/50 dark:border-strokedark hover:bg-gray-50 transition-colors">
                                        <div class="h-14 w-14 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                        </div>
                                        <div class="flex-1">
                                            <h5 class="font-bold text-gray-900 dark:text-white text-lg">{{ $rk->kamar->tipeKamar->nama_tipe }}</h5>
                                            <p class="text-sm text-gray-500 mt-1">Nomor Kamar: <span class="font-bold text-gray-700 dark:text-bodydark">{{ $rk->kamar->nomor_kamar }}</span> • Lantai {{ $rk->kamar->lantai }}</p>
                                        </div>
                                        <div class="text-right">
                                            <div class="font-bold text-blue-600 text-base">
                                                Rp {{ number_format($rk->harga_per_malam, 0, ',', '.') }}<span class="text-xs text-gray-400 font-normal">/malam</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Guest & Payment & Actions -->
            <div class="flex flex-col gap-9">
                <!-- Guest Info -->
                <div class="rounded-xl border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
                    <div class="border-b border-stroke py-6 px-10 dark:border-strokedark bg-gray-50 dark:bg-meta-4 rounded-t-xl">
                        <h3 class="font-bold text-black dark:text-white uppercase tracking-wider text-sm">
                            Data Tamu
                        </h3>
                    </div>
                    <div class="p-10">
                        <div class="flex items-center gap-6 mb-8">
                            <div class="h-16 w-16 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 text-2xl font-bold border border-gray-200">
                                {{ substr($reservasi->user->nama_lengkap, 0, 1) }}
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-black dark:text-white">{{ $reservasi->user->nama_lengkap }}</h4>
                                <p class="text-base text-gray-500">
                                    {{ Auth::user()->hasRole('Owner') ? substr($reservasi->user->email, 0, 3) . '***@***.com' : $reservasi->user->email }}
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-8">
                            <div>
                                <label class="mb-2 block text-xs font-bold text-gray-400 uppercase tracking-wider">No. Handphone</label>
                                <p class="font-bold text-gray-800 dark:text-white text-lg">
                                    {{ Auth::user()->hasRole('Owner') ? substr($reservasi->user->no_hp ?? '', 0, 4) . '****' . substr($reservasi->user->no_hp ?? '', -3) : ($reservasi->user->no_hp ?? '-') }}
                                </p>
                            </div>
                            <div>
                                <label class="mb-2 block text-xs font-bold text-gray-400 uppercase tracking-wider">Member Sejak</label>
                                <p class="font-bold text-gray-800 dark:text-white text-lg">{{ $reservasi->user->created_at->format('M Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Info -->
                <div class="rounded-xl border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
                    <div class="border-b border-stroke py-6 px-10 dark:border-strokedark bg-gray-50 dark:bg-meta-4 rounded-t-xl">
                        <h3 class="font-bold text-black dark:text-white uppercase tracking-wider text-sm">
                            Informasi Pembayaran
                        </h3>
                    </div>
                    <div class="p-10">
                        <div class="mb-8 flex justify-between items-end border-b border-stroke pb-8 dark:border-strokedark">
                            <div>
                                <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Total Tagihan</p>
                                <h3 class="text-3xl font-black text-primary">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</h3>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2">Status</p>
                                <span class="inline-flex rounded-full py-2 px-4 text-sm font-bold uppercase {{ $reservasi->status_bayar == 'LUNAS' ? 'bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400 border border-green-200 dark:border-green-800' : 'bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-800' }}">
                                    {{ $reservasi->status_bayar }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex gap-2">
                            @if($reservasi->status_bayar == 'LUNAS' || $reservasi->status_reservasi == 'CHECKOUT')
                                <a href="{{ route('admin.invoices.generate', $reservasi->id) }}?modal=1" class="flex-1 flex justify-center items-center gap-2 rounded-lg border border-primary py-3 px-4 font-medium text-primary hover:bg-primary hover:text-white transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Lihat Invoice
                                </a>
                            @else
                                <div class="flex-1 flex justify-center items-center gap-2 rounded-lg border border-gray-200 dark:border-strokedark py-3 px-4 font-medium text-gray-400 dark:text-gray-500 bg-gray-50 dark:bg-meta-4 cursor-not-allowed">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    Invoice Terkunci
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- GUEST FOLIO (Tagihan Tambahan) -->
                <div class="rounded-xl border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark mt-9 mb-9">
                    <div class="border-b border-stroke py-6 px-10 dark:border-strokedark bg-gray-50 dark:bg-meta-4 rounded-t-xl flex justify-between items-center">
                        <h3 class="font-bold text-black dark:text-white uppercase tracking-wider text-sm">
                            Guest Folio (Tagihan Tambahan)
                        </h3>
                    </div>
                    <div class="p-10">
                        @php
                            $folios = $reservasi->guestFolios()->where('status', '!=', 'VOID')->get();
                            $totalFolio = $folios->sum('total');
                        @endphp

                        @if($folios->count() > 0)
                            <div class="flex flex-col gap-3 mb-6">
                                @foreach($folios as $folio)
                                    <div class="flex justify-between items-center border-b border-stroke dark:border-strokedark pb-3">
                                        <div>
                                            <p class="font-bold text-black dark:text-white">{{ $folio->keterangan }}</p>
                                            <p class="text-xs text-gray-500">{{ $folio->jumlah }} x Rp {{ number_format($folio->harga_satuan, 0, ',', '.') }}</p>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            <span class="font-bold text-primary">Rp {{ number_format($folio->total, 0, ',', '.') }}</span>
                                            @if($reservasi->status_reservasi == 'CHECKIN' && Auth::user()->hasRole(['Super Admin', 'Manager', 'Front Office']))
                                                <form action="{{ route('admin.guest-folio.destroy', $folio->id) }}" method="POST" class="inline" onsubmit="return confirm('Void tagihan ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700" title="Void Tagihan">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                                <div class="flex justify-between items-center pt-2">
                                    <span class="font-bold text-gray-700 dark:text-gray-300">Total Tambahan:</span>
                                    <span class="font-black text-lg text-primary">Rp {{ number_format($totalFolio, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @else
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6 italic">Belum ada tagihan tambahan.</p>
                        @endif

                        @if($reservasi->status_reservasi == 'CHECKIN' && Auth::user()->hasRole(['Super Admin', 'Manager', 'Front Office']))
                            <form action="{{ route('admin.guest-folio.store', $reservasi->id) }}" method="POST" class="bg-gray-50 dark:bg-meta-4 p-5 rounded-lg border border-stroke dark:border-strokedark">
                                @csrf
                                <h4 class="font-bold text-sm mb-4 text-black dark:text-white">Tambah Tagihan Baru</h4>
                                <div class="grid grid-cols-1 gap-4 mb-4">
                                    <div>
                                        <label class="mb-2 block text-xs font-medium text-black dark:text-white">Keterangan (Cth: Laundry, Mini Bar)</label>
                                        <input type="text" name="keterangan" required class="w-full rounded border-[1.5px] border-stroke bg-transparent py-2 px-3 outline-none transition focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:text-white" placeholder="Masukkan keterangan" />
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="mb-2 block text-xs font-medium text-black dark:text-white">Jumlah Qty</label>
                                            <input type="number" name="jumlah" value="1" min="1" required class="w-full rounded border-[1.5px] border-stroke bg-transparent py-2 px-3 outline-none transition focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:text-white" />
                                        </div>
                                        <div>
                                            <label class="mb-2 block text-xs font-medium text-black dark:text-white">Harga Satuan (Rp)</label>
                                            <input type="number" name="harga_satuan" min="0" required class="w-full rounded border-[1.5px] border-stroke bg-transparent py-2 px-3 outline-none transition focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:text-white" placeholder="50000" />
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="w-full bg-primary hover:bg-opacity-90 text-white font-medium py-2 px-4 rounded transition text-sm">
                                    + Tambah ke Folio
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- MANAGER OVERRIDE SECTION -->
                @if(Auth::user()->hasRole(['Manager', 'Super Admin']) && !in_array($reservasi->status_reservasi, ['DIBATALKAN', 'CHECKOUT']))
                <div class="rounded-xl border border-red-200 dark:border-red-900/50 bg-red-50/30 dark:bg-red-900/10 shadow-default mt-9 mb-9 overflow-hidden">
                    <div class="border-b border-red-200 dark:border-red-900/50 py-4 px-10 bg-red-100/50 dark:bg-red-900/30 flex justify-between items-center">
                        <h3 class="font-bold text-red-800 dark:text-red-400 uppercase tracking-wider text-sm flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            Manager Override Action
                        </h3>
                    </div>
                    <div class="p-10">
                        <p class="text-sm text-red-700 dark:text-red-400 mb-4"><strong>Peringatan!</strong> Tindakan ini akan membatalkan reservasi secara sepihak dan memaksa pengembalian status kamar. Segala perubahan finansial akan direkam ke Override Logs.</p>
                        <form action="{{ route('admin.override.forceCancel', $reservasi->id) }}" method="POST" onsubmit="return confirm('ANDA YAKIN INGIN MELAKUKAN OVERRIDE BATAL PAKSA? Tindakan ini tidak bisa dibatalkan.');">
                            @csrf
                            <div class="mb-4">
                                <label class="mb-2 block text-xs font-bold text-red-800 dark:text-red-400 uppercase">Alasan Override (Wajib)</label>
                                <textarea name="reason" required class="w-full rounded-lg border-red-300 dark:border-red-800 bg-white dark:bg-boxdark text-black dark:text-white py-3 px-4 outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition shadow-sm placeholder-red-300 dark:placeholder-red-800/50" rows="3" placeholder="Masukkan alasan yang sangat spesifik..."></textarea>
                            </div>
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg transition shadow-md flex justify-center items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                Eksekusi Force Cancel
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                <!-- REFUND MANAGEMENT SECTION -->
                @if($reservasi->refund_status !== 'NONE')
                <div class="rounded-xl border border-purple-200 dark:border-purple-900/50 bg-purple-50/30 dark:bg-purple-900/10 shadow-default mt-9 mb-9 overflow-hidden">
                    <div class="border-b border-purple-200 dark:border-purple-900/50 py-4 px-10 bg-purple-100/50 dark:bg-purple-900/30 flex justify-between items-center">
                        <h3 class="font-bold text-purple-800 dark:text-purple-400 uppercase tracking-wider text-sm flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Refund Workflow
                        </h3>
                        <span class="inline-flex rounded-full py-1 px-3 text-xs font-bold uppercase {{ match($reservasi->refund_status) { 'REQUESTED' => 'bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-400', 'APPROVED' => 'bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-400', 'PROCESSED' => 'bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400', default => 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300' } }}">
                            STATUS: {{ $reservasi->refund_status }}
                        </span>
                    </div>
                    <div class="p-10">
                        @if($reservasi->refund_status === 'REQUESTED')
                            <p class="text-sm text-purple-700 dark:text-purple-400 mb-4">Refund ini telah direquest (mungkin akibat Override Pembatalan pada reservasi Lunas). Menunggu persetujuan Manager.</p>
                            @if(Auth::user()->hasRole(['Manager', 'Owner', 'Super Admin']))
                                <form action="{{ route('admin.refund.update', $reservasi->id) }}" method="POST" onsubmit="return confirm('Apakah Anda menyetujui refund ini? Keuangan akan diinstruksikan untuk mentransfer uang ke tamu.');">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="refund_status" value="APPROVED">
                                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg transition shadow-md">
                                        Setujui Refund (Approve)
                                    </button>
                                </form>
                            @else
                                <p class="text-xs italic text-gray-500">Anda tidak memiliki akses untuk menyetujui Refund. Hubungi Manager.</p>
                            @endif
                        @elseif($reservasi->refund_status === 'APPROVED')
                            <p class="text-sm text-purple-700 dark:text-purple-400 mb-4">Refund telah disetujui Manager. Menunggu bagian Keuangan untuk memproses transfer dan menandai selesai.</p>
                            @if(Auth::user()->hasRole(['Keuangan', 'Super Admin']))
                                <form action="{{ route('admin.refund.update', $reservasi->id) }}" method="POST" onsubmit="return confirm('Tandai refund telah selesai ditransfer?');">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="refund_status" value="PROCESSED">
                                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition shadow-md">
                                        Tandai Telah Ditransfer (PROCESSED)
                                    </button>
                                </form>
                            @else
                                <p class="text-xs italic text-gray-500">Menunggu bagian Keuangan memproses uang.</p>
                            @endif
                        @elseif($reservasi->refund_status === 'PROCESSED')
                            <div class="p-4 bg-green-50 dark:bg-green-900/30 text-green-800 dark:text-green-400 rounded-lg border border-green-200 dark:border-green-800 flex items-center gap-3">
                                <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <div>
                                    <p class="font-bold">Refund Selesai</p>
                                    <p class="text-xs">Dana telah berhasil ditransfer kembali ke tamu oleh bagian Keuangan.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- ACTIONS SECTION -->
                <div class="rounded-xl border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
                    <div class="border-b border-stroke py-6 px-10 dark:border-strokedark bg-gray-50 dark:bg-meta-4 rounded-t-xl">
                        <h3 class="font-bold text-black dark:text-white uppercase tracking-wider text-sm">
                            Status & Aksi
                        </h3>
                    </div>
                    <div class="p-10 flex flex-col gap-6">
                        @if(session('success'))
                            <div class="p-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-900/50 dark:text-green-300 border border-green-200 dark:border-green-800" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="p-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-900/50 dark:text-red-300 border border-red-200 dark:border-red-800" role="alert">
                                {{ session('error') }}
                            </div>
                        @endif

                        {{-- VALIDATION ERRORS --}}
                        @if ($errors->any())
                            <div class="p-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-900/50 dark:text-red-300 border border-red-200 dark:border-red-800">
                                <ul class="list-disc pl-5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- ADMIN / STAFF VIEW --}}
                        @if(Auth::user()->hasRole(['Super Admin', 'Revenue Manager', 'Front Office', 'Manager', 'Keuangan', 'Owner']))
                            
                            {{-- 1. BUKTI PEMBAYARAN --}}
                            @if($reservasi->pembayaran && $reservasi->pembayaran->bukti_bayar)
                                <div class="bg-gray-50 dark:bg-meta-4 p-4 rounded-lg border border-gray-200 dark:border-strokedark">
                                    <h4 class="font-bold text-black dark:text-white mb-3 text-sm uppercase tracking-wider">Bukti Pembayaran</h4>
                                    <div class="relative group overflow-hidden rounded-lg border border-gray-300 dark:border-strokedark">
                                        <img src="{{ asset('storage/' . $reservasi->pembayaran->bukti_bayar) }}" 
                                             alt="Bukti Bayar" 
                                             class="w-full h-48 object-cover object-center group-hover:scale-105 transition-transform duration-300 cursor-pointer" 
                                             onclick="window.open(this.src, '_blank')">
                                        
                                        <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                                            <span class="text-white font-bold">Klik untuk Memperbesar</span>
                                        </div>
                                    </div>
                                    <div class="mt-3 flex justify-between items-center">
                                        <p class="text-xs text-gray-500">Diupload pada: {{ $reservasi->pembayaran->updated_at->format('d M Y H:i') }}</p>
                                        <a href="{{ asset('storage/' . $reservasi->pembayaran->bukti_bayar) }}" target="_blank" class="text-xs font-bold text-primary hover:underline">
                                            Buka di Tab Baru &nearr;
                                        </a>
                                    </div>
                                </div>
                            @elseif($reservasi->status_bayar == 'BELUM_BAYAR')
                                <div class="bg-yellow-50 dark:bg-yellow-900/20 p-4 rounded-lg border border-yellow-200 dark:border-yellow-800 flex items-start gap-3">
                                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    <div>
                                        <h4 class="font-bold text-yellow-800 dark:text-yellow-300 text-sm">Menunggu Pembayaran</h4>
                                        <p class="text-xs text-yellow-700 dark:text-yellow-400 mt-1">Tamu belum mengupload bukti pembayaran.</p>
                                    </div>
                                </div>
                            @endif

                            {{-- 2. ACTION BUTTONS --}}
                            <div class="mt-2">
                                {{-- KASUS: MENUNGGU VERIFIKASI --}}
                                @if($reservasi->status_bayar == 'MENUNGGU_VERIFIKASI')
                                    <form action="{{ route('admin.pembayaran.verify', $reservasi->pembayaran->id) }}" method="POST" class="flex flex-col gap-3">
                                        @csrf
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2 font-medium">Verifikasi Pembayaran:</p>
                                        <div class="flex gap-3">
                                            <button type="submit" name="action" value="approve" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                Terima & LUNAS
                                            </button>
                                            <button type="submit" name="action" value="reject" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2" onclick="return confirm('Tolak bukti pembayaran ini?');">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                Tolak
                                            </button>
                                        </div>
                                    </form>

                                {{-- KASUS: SUDAH LUNAS / DISETUJUI -> CHECK-IN --}}
                                @elseif($reservasi->status_reservasi == 'DISETUJUI' && $reservasi->status_bayar == 'LUNAS')
                                    <form action="{{ route('reservasi.status.update', $reservasi->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="checkin">
                                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1 flex items-center justify-center gap-3">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                                            <span class="text-lg">Proses Check-In Tamu</span>
                                        </button>
                                        <p class="text-center text-xs text-gray-500 mt-3">Pastikan tamu sudah datang dan menunjukkan identitas.</p>
                                    </form>

                                {{-- KASUS: SUDAH CHECK-IN -> CHECK-OUT --}}
                                @elseif($reservasi->status_reservasi == 'CHECKIN')
                                    <form action="{{ route('reservasi.status.update', $reservasi->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="checkout">
                                        <button type="submit" class="w-full bg-gray-800 hover:bg-black text-white font-bold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1 flex items-center justify-center gap-3" onclick="return confirm('Proses Check-out? Pastikan kunci kamar sudah dikembalikan.');">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                            <span class="text-lg">Proses Check-Out</span>
                                        </button>
                                    </form>
                                @endif
                            </div>

                        {{-- TAMU VIEW --}}
                        @elseif(Auth::user()->hasRole('Tamu'))
                            {{-- LOGIKA TAMU TETAP SAMA SEPERTI SEBELUMNYA --}}
                            @if($reservasi->status_bayar == 'BELUM_BAYAR')
                                <form action="{{ route('reservasi.upload_bukti', $reservasi->id) }}" method="POST" enctype="multipart/form-data" class="border-2 border-dashed border-primary/50 hover:border-primary rounded-xl p-8 bg-primary/5 transition-colors">
                                    @csrf
                                    <div class="text-center mb-6">
                                        <div class="bg-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm text-primary">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                        </div>
                                        <h4 class="font-bold text-black dark:text-white text-lg mb-1">Upload Bukti Pembayaran</h4>
                                        <p class="text-sm text-gray-500 dark:text-bodydark">Transfer ke <span class="font-bold text-black dark:text-white">BCA 123-456-7890</span><br>a/n Hotel Hebat</p>
                                    </div>
                                    
                                    <div class="mb-6">
                                        <input type="file" name="bukti_bayar" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-primary file:text-white hover:file:bg-primary/90 cursor-pointer" required />
                                    </div>
                                    
                                    <button type="submit" class="w-full bg-primary text-white font-bold py-3 px-6 rounded-lg hover:bg-opacity-90 transition shadow-md">
                                        Kirim Bukti Pembayaran
                                    </button>
                                </form>
                            @elseif($reservasi->pembayaran && $reservasi->pembayaran->status == 'MENUNGGU_VERIFIKASI')
                                <div class="bg-yellow-50 text-yellow-800 p-6 rounded-xl border border-yellow-200 text-center">
                                    <div class="flex justify-center mb-3">
                                        <svg class="w-12 h-12 text-yellow-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <p class="font-bold text-lg">Pembayaran Sedang Diverifikasi</p>
                                    <p class="text-sm mt-1 opacity-80">Mohon tunggu konfirmasi dari admin keuangan kami.</p>
                                </div>
                            @elseif($reservasi->status_reservasi == 'MENUNGGU_PEMBAYARAN')
                                <div class="text-center p-8 bg-gray-50 rounded-xl">
                                    <p class="text-gray-500">Silakan lakukan pembayaran untuk melanjutkan.</p>
                                </div>
                            @endif

                            @if(in_array($reservasi->status_reservasi, ['MENUNGGU_PEMBAYARAN', 'PENDING']))
                                <form action="{{ route('reservasi.status.update', $reservasi->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?');" class="mt-4">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="action" value="cancel">
                                    <button type="submit" class="flex w-full justify-center items-center gap-2 text-red-600 hover:text-red-700 font-medium py-2 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        Batalkan Reservasi
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const reservationId = {{ $reservasi->id }};
            let currentStatus = document.getElementById('reservation-detail-container').dataset.status;

            function updateStatusBadge(status) {
                const container = document.getElementById('status-badge-container');
                let statusClass = 'bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-200 dark:border-gray-700';
                
                switch(status) {
                    case 'DISETUJUI':
                        statusClass = 'bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400 border-green-200 dark:border-green-800 ring-green-600/20';
                        break;
                    case 'CHECKIN':
                        statusClass = 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 border-blue-200 dark:border-blue-800 ring-blue-600/20';
                        break;
                    case 'CHECKOUT':
                        statusClass = 'bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-200 dark:border-gray-700 ring-gray-600/20';
                        break;
                    case 'MENUNGGU_PEMBAYARAN':
                        statusClass = 'bg-yellow-50 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 border-yellow-200 dark:border-yellow-800 ring-yellow-600/20';
                        break;
                    case 'DIBATALKAN':
                        statusClass = 'bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 border-red-200 dark:border-red-800 ring-red-600/20';
                        break;
                }

                container.innerHTML = `
                    <div class="inline-flex items-center px-4 py-2 rounded-full border text-sm font-bold ring-1 ring-inset ${statusClass}">
                        ${status.replace(/_/g, ' ')}
                    </div>
                `;
            }

            setInterval(() => {
                fetch(`/reservasi/${reservationId}/status-check`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status_reservasi !== currentStatus) {
                            console.log('Status changed:', data.status_reservasi);
                            updateStatusBadge(data.status_reservasi);
                            currentStatus = data.status_reservasi;
                            
                            // If status becomes APPROVED or CHECKIN, reload to show new buttons
                            if (['DISETUJUI', 'CHECKIN', 'CHECKOUT'].includes(data.status_reservasi)) {
                                setTimeout(() => window.location.reload(), 1000);
                            }
                        }
                    })
                    .catch(err => console.error('Polling error:', err));
            }, 3000); // Check every 3 seconds
        });
    </script>
</x-app-layout>