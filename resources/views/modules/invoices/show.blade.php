@extends('layouts.app')

@section('title', 'Detail Invoice')

@section('content')
<div class="{{ request('modal') ? '' : 'max-w-4xl mx-auto' }}">
    @unless(request('modal'))
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Detail Invoice</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline btn-ghost">Kembali</a>
            <a href="{{ route('admin.invoices.print', $invoice->id) }}" target="_blank" class="btn btn-primary">
                Cetak / PDF
            </a>
        </div>
    </div>
    @endunless

    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100 relative">
        @if(request('modal'))
        <div class="absolute top-4 right-4 z-10 no-print">
            <a href="{{ route('admin.invoices.print', $invoice->id) }}" target="_blank" class="flex items-center gap-2 bg-primary text-white px-4 py-2 rounded-lg shadow-md hover:bg-opacity-90 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Cetak PDF</span>
            </a>
        </div>
        @endif

        <!-- Header -->
        <div class="p-10 border-b border-gray-100 bg-gray-50 flex justify-between items-start">
            <div>
                <h2 class="text-4xl font-bold text-gray-800 tracking-tight">INVOICE</h2>
                <p class="text-gray-500 mt-1 font-mono text-lg">#{{ $invoice->nomor_invoice }}</p>
                <div class="mt-4">
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-bold border 
                        {{ $invoice->status == 'PAID' ? 'bg-green-100 text-green-700 border-green-200' : 
                           ($invoice->status == 'UNPAID' ? 'bg-red-100 text-red-700 border-red-200' : 'bg-gray-100 text-gray-600 border-gray-200') }}">
                        {{ $invoice->status }}
                    </span>
                </div>
            </div>
            <div class="text-right">
                <div class="flex items-center justify-end gap-2 mb-2">
                    <div class="h-8 w-8 bg-primary rounded-lg flex items-center justify-center text-white font-bold">H</div>
                    <h3 class="font-bold text-xl text-gray-800">Hotel Hebat</h3>
                </div>
                <p class="text-gray-500 text-sm mt-1 leading-relaxed">
                    Jl. Jendral Sudirman No. 123<br>
                    Jakarta Pusat, Indonesia<br>
                    support@hotelhebat.com<br>
                    +62 21 555 1234
                </p>
            </div>
        </div>

        <!-- Info -->
        <div class="p-10 grid grid-cols-2 gap-12">
            <div>
                <h4 class="text-xs uppercase font-bold text-gray-400 mb-3 tracking-wider">Ditagihkan Kepada</h4>
                <p class="font-bold text-gray-800 text-lg">{{ $invoice->reservasi->user->nama_lengkap }}</p>
                <p class="text-gray-600">{{ $invoice->reservasi->user->email }}</p>
                <p class="text-gray-600 mt-1">{{ $invoice->reservasi->user->no_hp ?? '-' }}</p>
            </div>
            <div class="text-right">
                <h4 class="text-xs uppercase font-bold text-gray-400 mb-3 tracking-wider">Detail Pemesanan</h4>
                <div class="space-y-1">
                    <p class="text-sm"><span class="text-gray-500 inline-block w-24">Kode Booking:</span> <span class="font-mono font-bold text-black">{{ $invoice->reservasi->kode_booking }}</span></p>
                    <p class="text-sm"><span class="text-gray-500 inline-block w-24">Check-in:</span> {{ $invoice->reservasi->tanggal_checkin->format('d M Y') }}</p>
                    <p class="text-sm"><span class="text-gray-500 inline-block w-24">Check-out:</span> {{ $invoice->reservasi->tanggal_checkout->format('d M Y') }}</p>
                    <p class="text-sm"><span class="text-gray-500 inline-block w-24">Tgl Invoice:</span> {{ $invoice->created_at->format('d M Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Items -->
        <div class="px-10 pb-10">
            <div class="border rounded-lg overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-bold tracking-wider">
                        <tr>
                            <th class="p-4 border-b">Deskripsi</th>
                            <th class="p-4 border-b text-center">Qty / Malam</th>
                            <th class="p-4 border-b text-right">Harga Satuan</th>
                            <th class="p-4 border-b text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <!-- Kamar -->
                        @php
                            $checkin = \Carbon\Carbon::parse($invoice->reservasi->tanggal_checkin);
                            $checkout = \Carbon\Carbon::parse($invoice->reservasi->tanggal_checkout);
                            $nights = $checkin->diffInDays($checkout);
                            if ($nights < 1) $nights = 1;
                        @endphp

                        @foreach($invoice->reservasi->reservasiKamars as $kamar)
                        <tr>
                            <td class="p-4">
                                <div class="font-bold text-gray-800 text-sm">Sewa Kamar - {{ $kamar->kamar->tipeKamar->nama_tipe }}</div>
                                <div class="text-xs text-gray-500 mt-0.5">Nomor: {{ $kamar->kamar->nomor_kamar }}</div>
                            </td>
                            <td class="p-4 text-center text-sm font-medium text-gray-600">{{ $nights }} Malam</td>
                            <td class="p-4 text-right text-sm font-medium text-gray-600">Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</td>
                            <td class="p-4 text-right font-bold text-gray-800">Rp {{ number_format($kamar->harga_per_malam * $nights, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach

                        <!-- Layanan -->
                        @if($invoice->reservasi->transaksiLayanan)
                            @foreach($invoice->reservasi->transaksiLayanan as $layanan)
                            <tr>
                                <td class="p-4">
                                    <div class="font-bold text-gray-800 text-sm">{{ $layanan->nama_layanan }}</div>
                                </td>
                                <td class="p-4 text-center text-sm font-medium text-gray-600">{{ $layanan->jumlah }}</td>
                                <td class="p-4 text-right text-sm font-medium text-gray-600">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</td>
                                <td class="p-4 text-right font-bold text-gray-800">Rp {{ number_format($layanan->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        @endif
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="p-4 text-right font-bold text-gray-600 uppercase text-xs tracking-wider">Total Tagihan</td>
                            <td class="p-4 text-right font-bold text-2xl text-primary">Rp {{ number_format($invoice->total_tagihan, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="p-8 bg-gray-50 border-t border-gray-100 text-center text-gray-500 text-sm">
            <p>Terima kasih telah menginap di Hotel Hebat.</p>
            <p class="mt-1 text-xs">Invoice ini sah dan diproses secara komputerisasi.</p>
        </div>
    </div>
</div>
@endsection
