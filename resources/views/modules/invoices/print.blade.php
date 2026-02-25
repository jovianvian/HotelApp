<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $invoice->nomor_invoice }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 14px; color: #333; line-height: 1.5; margin: 0; padding: 20px; }
        .invoice-container { max-width: 800px; margin: 0 auto; border: 1px solid #eee; padding: 40px; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; margin-bottom: 40px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .logo h1 { margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 2px; }
        .company-info { text-align: right; font-size: 12px; color: #666; }
        .invoice-details { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .bill-to h3, .invoice-meta h3 { margin: 0 0 10px; font-size: 12px; text-transform: uppercase; color: #999; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .table th { text-align: left; padding: 12px; border-bottom: 2px solid #eee; font-size: 12px; text-transform: uppercase; color: #666; }
        .table td { padding: 12px; border-bottom: 1px solid #eee; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row td { font-weight: bold; font-size: 16px; border-top: 2px solid #333; border-bottom: none; }
        .footer { text-align: center; font-size: 12px; color: #999; margin-top: 60px; padding-top: 20px; border-top: 1px solid #eee; }
        .status-badge { display: inline-block; padding: 5px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .status-PAID { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .status-UNPAID { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        
        @media print {
            body { padding: 0; }
            .invoice-container { border: none; box-shadow: none; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="invoice-container">
        <div class="header">
            <div class="logo">
                <h1>HOTEL HEBAT</h1>
                <div style="margin-top: 10px;">
                    <span class="status-badge status-{{ $invoice->status }}">{{ $invoice->status }}</span>
                </div>
            </div>
            <div class="company-info">
                <p>Jl. Jendral Sudirman No. 123</p>
                <p>Jakarta Pusat, Indonesia</p>
                <p>support@hotelhebat.com</p>
                <p>+62 21 555 1234</p>
            </div>
        </div>

        <div class="invoice-details">
            <div class="bill-to">
                <h3>Ditagihkan Kepada:</h3>
                <p><strong>{{ $invoice->reservasi->user->nama_lengkap }}</strong></p>
                <p>{{ $invoice->reservasi->user->email }}</p>
                <p>{{ $invoice->reservasi->user->no_hp ?? '-' }}</p>
            </div>
            <div class="invoice-meta text-right">
                <h3>Detail Invoice:</h3>
                <p><strong>No. Invoice:</strong> {{ $invoice->nomor_invoice }}</p>
                <p><strong>Tanggal:</strong> {{ $invoice->created_at->format('d M Y') }}</p>
                <p><strong>Booking Ref:</strong> {{ $invoice->reservasi->kode_booking }}</p>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Harga Satuan</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <!-- Kamar -->
                @php
                    $checkin = \Carbon\Carbon::parse($invoice->reservasi->tanggal_checkin);
                    $checkout = \Carbon\Carbon::parse($invoice->reservasi->tanggal_checkout);
                    $nights = $checkin->diffInDays($checkout);
                    if ($nights < 1) $nights = 1;
                @endphp

                @foreach($invoice->reservasi->reservasiKamars as $kamar)
                <tr>
                    <td>
                        <strong>Sewa Kamar - {{ $kamar->kamar->tipeKamar->nama_tipe }}</strong><br>
                        <small>Nomor: {{ $kamar->kamar->nomor_kamar }} ({{ $nights }} Malam)</small>
                    </td>
                    <td class="text-center">1</td>
                    <td class="text-right">Rp {{ number_format($kamar->harga_per_malam * $nights, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($kamar->harga_per_malam * $nights, 0, ',', '.') }}</td>
                </tr>
                @endforeach

                <!-- Layanan -->
                @if($invoice->reservasi->transaksiLayanan)
                    @foreach($invoice->reservasi->transaksiLayanan as $layanan)
                    <tr>
                        <td>{{ $layanan->nama_layanan }}</td>
                        <td class="text-center">{{ $layanan->jumlah }}</td>
                        <td class="text-right">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($layanan->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" class="text-right">Total Tagihan</td>
                    <td class="text-right">Rp {{ number_format($invoice->total_tagihan, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="footer">
            <p>Terima kasih atas kunjungan Anda!</p>
            <p>Syarat & Ketentuan berlaku.</p>
        </div>
    </div>
</body>
</html>
