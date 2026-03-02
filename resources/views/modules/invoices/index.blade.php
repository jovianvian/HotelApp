@extends('layouts.app')

@section('title', 'Data Invoice')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-black dark:text-white">Daftar Invoice</h1>
        <p class="text-sm text-body dark:text-bodydark mt-1">Total: <span class="font-semibold text-black dark:text-white">{{ $invoices->total() }}</span> invoice</p>
    </div>
    <form action="{{ route('admin.invoices.index') }}" method="GET" class="flex flex-row items-center gap-2 flex-nowrap">
        <div class="relative">
            <input type="text" name="q" placeholder="Cari invoice / tamu..." value="{{ request('q') }}"
                class="form-input !py-2 !pl-10 text-sm w-52">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </span>
        </div>
        <select name="status" class="form-input !py-2 px-3 text-sm w-auto" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="PAID"      {{ request('status') == 'PAID'      ? 'selected' : '' }}>PAID</option>
            <option value="UNPAID"    {{ request('status') == 'UNPAID'    ? 'selected' : '' }}>UNPAID</option>
            <option value="CANCELLED" {{ request('status') == 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
        </select>
        <button type="submit" class="btn-primary py-2 px-4 text-sm whitespace-nowrap">Filter</button>
    </form>
</div>

{{-- TABEL INVOICE --}}
<div class="card p-0 overflow-hidden">
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th class="p-4">No. Invoice</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Tamu</th>
                    <th class="p-4">Kode Booking</th>
                    <th class="p-4 text-right">Total Tagihan</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stroke dark:divide-strokedark">
                @forelse($invoices as $inv)
                <tr class="hover:bg-gray-50 dark:hover:bg-meta-4/20 transition-colors">
                    <td class="p-4 font-mono font-medium text-sm text-black dark:text-white">{{ $inv->nomor_invoice }}</td>
                    <td class="p-4 text-sm text-body dark:text-bodydark">{{ $inv->created_at->format('d M Y') }}</td>
                    <td class="p-4">
                        <div class="font-medium text-black dark:text-white text-sm">{{ $inv->reservasi?->user?->nama_lengkap ?? 'Tamu' }}</div>
                        <div class="text-xs text-body dark:text-bodydark">{{ $inv->reservasi?->user?->email ?? '' }}</div>
                    </td>
                    <td class="p-4">
                        <span class="font-mono text-xs bg-gray dark:bg-meta-4 px-2 py-1 rounded text-black dark:text-white">
                            {{ $inv->reservasi?->kode_booking ?? '-' }}
                        </span>
                    </td>
                    <td class="p-4 text-right font-semibold text-black dark:text-white">
                        Rp {{ number_format($inv->total_tagihan, 0, ',', '.') }}
                    </td>
                    <td class="p-4 text-center">
                        <span class="badge {{ $inv->status == 'PAID' ? 'badge-success' : ($inv->status == 'UNPAID' ? 'badge-danger' : 'badge-secondary') }}">
                            {{ $inv->status }}
                        </span>
                    </td>
                    <td class="p-4 text-center">
                        {{-- Tombol buka modal --}}
                        <button type="button"
                            onclick="openInvoiceModal({{ $inv->id }})"
                            class="btn-outline py-1 px-3 text-sm inline-flex items-center gap-1 hover:border-primary hover:text-primary transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Lihat
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-12 text-center">
                        <div class="flex flex-col items-center gap-3 text-body dark:text-bodydark">
                            <svg class="w-12 h-12 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Belum ada invoice ditemukan.</span>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-stroke dark:border-strokedark">
        {{ $invoices->withQueryString()->links() }}
    </div>
</div>

{{-- ===== MODAL INVOICE DETAIL ===== --}}
<div id="invoice-modal"
    class="fixed inset-0 z-99999 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm hidden"
    onclick="if(event.target === this) closeInvoiceModal()">

    <div class="bg-white dark:bg-boxdark rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden">

        {{-- Modal Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-stroke dark:border-strokedark">
            <h3 class="text-lg font-bold text-black dark:text-white">Detail Invoice</h3>
            <div class="flex items-center gap-2">
                <a id="print-btn" href="#" target="_blank"
                    class="btn-primary py-2 px-4 text-sm inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak / PDF
                </a>
                <button onclick="closeInvoiceModal()"
                    class="p-2 rounded-lg hover:bg-gray dark:hover:bg-meta-4 text-body dark:text-bodydark transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Modal Content (iframe) --}}
        <div class="flex-1 overflow-auto" id="modal-loading">
            <div class="flex items-center justify-center h-64">
                <div class="flex flex-col items-center gap-3 text-body dark:text-bodydark">
                    <svg class="w-8 h-8 animate-spin text-primary" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="text-sm">Memuat invoice...</span>
                </div>
            </div>
        </div>
        <div id="modal-iframe-container" class="flex-1 overflow-auto hidden">
            <iframe id="invoice-iframe" src="" class="w-full h-full min-h-[500px] border-0" onload="iframeLoaded()"></iframe>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const invoiceRoutes = {
        @foreach($invoices as $inv)
        {{ $inv->id }}: {
            show: "{{ route('admin.invoices.show', $inv->id) }}?modal=1",
            print: "{{ route('admin.invoices.print', $inv->id) }}"
        },
        @endforeach
    };

    function openInvoiceModal(id) {
        const modal = document.getElementById('invoice-modal');
        const iframe = document.getElementById('invoice-iframe');
        const loading = document.getElementById('modal-loading');
        const container = document.getElementById('modal-iframe-container');
        const printBtn = document.getElementById('print-btn');

        // Reset state
        loading.classList.remove('hidden');
        container.classList.add('hidden');
        iframe.src = '';

        // Set sources
        const routes = invoiceRoutes[id];
        if (routes) {
            iframe.src = routes.show;
            printBtn.href = routes.print;
        }

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeInvoiceModal() {
        const modal = document.getElementById('invoice-modal');
        const iframe = document.getElementById('invoice-iframe');
        modal.classList.add('hidden');
        iframe.src = '';
        document.body.style.overflow = '';
    }

    function iframeLoaded() {
        document.getElementById('modal-loading').classList.add('hidden');
        document.getElementById('modal-iframe-container').classList.remove('hidden');
    }

    // Close with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeInvoiceModal();
    });
</script>
@endpush
@endsection
