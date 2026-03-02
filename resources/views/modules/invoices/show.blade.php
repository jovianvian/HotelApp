@if(request('modal'))
{{-- MODAL MODE: Clean minimal layout for iframe embed --}}
<!DOCTYPE html>
<html lang="id" class="{{ Cookie::get('darkMode') === 'true' ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->nomor_invoice }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>
        // Match parent window dark mode
        try {
            if (window.parent && window.parent.document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.add('dark');
            }
        } catch(e) {}
    </script>
</head>
<body class="bg-gray-50 dark:bg-boxdark-2 p-6">
<div class="max-w-4xl mx-auto">
@else
{{-- NORMAL MODE: Full app layout --}}
@extends('layouts.app')
@section('title', 'Detail Invoice')
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-black dark:text-white">Detail Invoice</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.invoices.index') }}" class="btn-outline py-2 px-4 text-sm">← Kembali</a>
            <a href="{{ route('admin.invoices.print', $invoice->id) }}" target="_blank" class="btn-primary py-2 px-4 text-sm inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Cetak / PDF
            </a>
        </div>
    </div>
@endif

    {{-- INVOICE CARD --}}
    <div class="bg-white dark:bg-boxdark shadow-lg rounded-2xl overflow-hidden border border-stroke dark:border-strokedark">

        {{-- Header --}}
        <div class="p-8 border-b border-stroke dark:border-strokedark bg-gray-50 dark:bg-meta-4/30 flex justify-between items-start gap-4">
            <div>
                <h2 class="text-4xl font-bold text-black dark:text-white tracking-tight">INVOICE</h2>
                <p class="text-body dark:text-bodydark mt-1 font-mono text-lg">#{{ $invoice->nomor_invoice }}</p>
                <div class="mt-4">
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-bold border
                        {{ $invoice->status == 'PAID'
                            ? 'bg-success/10 text-success border-success/30'
                            : ($invoice->status == 'UNPAID'
                                ? 'bg-danger/10 text-danger border-danger/30'
                                : 'bg-gray dark:bg-meta-4 text-body dark:text-bodydark border-stroke dark:border-strokedark') }}">
                        {{ $invoice->status }}
                    </span>
                </div>
            </div>
            <div class="text-right">
                <div class="flex items-center justify-end gap-2 mb-2">
                    <div class="h-9 w-9 bg-primary rounded-lg flex items-center justify-center text-white font-bold shadow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-xl text-black dark:text-white">
                        {{ \App\Models\PengaturanAplikasi::where('kunci_pengaturan', 'nama_hotel')->value('nilai_pengaturan') ?? 'HotelApp' }}
                    </h3>
                </div>
                <p class="text-body dark:text-bodydark text-sm mt-1 leading-relaxed">
                    {!! nl2br(e(\App\Models\PengaturanAplikasi::where('kunci_pengaturan', 'alamat_hotel')->value('nilai_pengaturan') ?? 'Jl. Hotel No. 1, Indonesia')) !!}<br>
                    {{ \App\Models\PengaturanAplikasi::where('kunci_pengaturan', 'email_hotel')->value('nilai_pengaturan') ?? 'info@hotel.com' }}
                </p>
            </div>
        </div>

        {{-- Info Tamu & Pemesanan --}}
        <div class="p-8 grid grid-cols-2 gap-10 border-b border-stroke dark:border-strokedark">
            <div>
                <h4 class="text-xs uppercase font-bold text-body dark:text-bodydark mb-3 tracking-wider">Ditagihkan Kepada</h4>
                <p class="font-bold text-black dark:text-white text-lg">{{ $invoice->reservasi->user->nama_lengkap }}</p>
                <p class="text-body dark:text-bodydark text-sm">{{ $invoice->reservasi->user->email }}</p>
                <p class="text-body dark:text-bodydark text-sm mt-1">{{ $invoice->reservasi->user->no_hp ?? '-' }}</p>
            </div>
            <div class="text-right">
                <h4 class="text-xs uppercase font-bold text-body dark:text-bodydark mb-3 tracking-wider">Detail Pemesanan</h4>
                <div class="space-y-1.5">
                    <p class="text-sm text-black dark:text-white">
                        <span class="text-body dark:text-bodydark inline-block w-28">Kode Booking:</span>
                        <span class="font-mono font-bold">{{ $invoice->reservasi->kode_booking }}</span>
                    </p>
                    <p class="text-sm text-black dark:text-white">
                        <span class="text-body dark:text-bodydark inline-block w-28">Check-in:</span>
                        {{ $invoice->reservasi->tanggal_checkin->format('d M Y') }}
                    </p>
                    <p class="text-sm text-black dark:text-white">
                        <span class="text-body dark:text-bodydark inline-block w-28">Check-out:</span>
                        {{ $invoice->reservasi->tanggal_checkout->format('d M Y') }}
                    </p>
                    <p class="text-sm text-black dark:text-white">
                        <span class="text-body dark:text-bodydark inline-block w-28">Tgl Invoice:</span>
                        {{ $invoice->created_at->format('d M Y') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Items --}}
        <div class="p-8">
            <div class="border border-stroke dark:border-strokedark rounded-xl overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 dark:bg-meta-4/50">
                        <tr>
                            <th class="p-4 text-xs uppercase font-bold text-body dark:text-bodydark tracking-wider border-b border-stroke dark:border-strokedark">Deskripsi</th>
                            <th class="p-4 text-xs uppercase font-bold text-body dark:text-bodydark tracking-wider border-b border-stroke dark:border-strokedark text-center">Qty / Malam</th>
                            <th class="p-4 text-xs uppercase font-bold text-body dark:text-bodydark tracking-wider border-b border-stroke dark:border-strokedark text-right">Harga Satuan</th>
                            <th class="p-4 text-xs uppercase font-bold text-body dark:text-bodydark tracking-wider border-b border-stroke dark:border-strokedark text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stroke dark:divide-strokedark">
                        @php
                            $checkin  = \Carbon\Carbon::parse($invoice->reservasi->tanggal_checkin);
                            $checkout = \Carbon\Carbon::parse($invoice->reservasi->tanggal_checkout);
                            $nights   = max(1, $checkin->diffInDays($checkout));
                        @endphp

                        @foreach($invoice->reservasi->reservasiKamars as $kamar)
                        <tr>
                            <td class="p-4">
                                <div class="font-semibold text-black dark:text-white text-sm">
                                    Sewa Kamar — {{ $kamar->kamar->tipeKamar->nama_tipe }}
                                </div>
                                <div class="text-xs text-body dark:text-bodydark mt-0.5">Nomor: {{ $kamar->kamar->nomor_kamar }}</div>
                            </td>
                            <td class="p-4 text-center text-sm text-body dark:text-bodydark">{{ $nights }} Malam</td>
                            <td class="p-4 text-right text-sm text-body dark:text-bodydark">Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</td>
                            <td class="p-4 text-right font-bold text-black dark:text-white">Rp {{ number_format($kamar->harga_per_malam * $nights, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach

                        @if($invoice->reservasi->transaksiLayanan)
                            @foreach($invoice->reservasi->transaksiLayanan as $layanan)
                            <tr>
                                <td class="p-4">
                                    <div class="font-semibold text-black dark:text-white text-sm">{{ $layanan->nama_layanan }}</div>
                                </td>
                                <td class="p-4 text-center text-sm text-body dark:text-bodydark">{{ $layanan->jumlah }}</td>
                                <td class="p-4 text-right text-sm text-body dark:text-bodydark">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</td>
                                <td class="p-4 text-right font-bold text-black dark:text-white">Rp {{ number_format($layanan->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        @endif
                    </tbody>
                    <tfoot class="bg-gray-50 dark:bg-meta-4/30">
                        <tr>
                            <td colspan="3" class="p-4 text-right font-bold text-body dark:text-bodydark uppercase text-xs tracking-wider">Total Tagihan</td>
                            <td class="p-4 text-right font-bold text-2xl text-primary">Rp {{ number_format($invoice->total_tagihan, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Footer --}}
        <div class="px-8 py-6 bg-gray-50 dark:bg-meta-4/30 border-t border-stroke dark:border-strokedark text-center">
            <p class="text-body dark:text-bodydark text-sm">
                Terima kasih telah menginap di <span class="font-semibold text-black dark:text-white">
                {{ \App\Models\PengaturanAplikasi::where('kunci_pengaturan', 'nama_hotel')->value('nilai_pengaturan') ?? 'HotelApp' }}</span>.
            </p>
            <p class="mt-1 text-xs text-body dark:text-bodydark">Invoice ini sah dan diproses secara komputerisasi.</p>
        </div>
    </div>
</div>

@if(request('modal'))
</body>
</html>
@else
@endsection
@endif
