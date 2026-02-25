@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Verifikasi Pembayaran</h1>
        <p class="text-gray-500 text-sm">Daftar pembayaran yang menunggu konfirmasi.</p>
    </div>
</div>

<div class="bg-white dark:bg-boxdark rounded-xl shadow-sm overflow-hidden border border-gray-100 dark:border-strokedark">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 dark:bg-meta-4 text-gray-600 dark:text-gray-300 uppercase text-xs font-semibold">
                <tr>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Tamu</th>
                    <th class="p-4">Kode Booking</th>
                    <th class="p-4">Jumlah</th>
                    <th class="p-4 text-center">Bukti</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-strokedark">
                @forelse($pendingPayments as $pembayaran)
                <tr class="hover:bg-gray-50 dark:hover:bg-meta-4 transition-colors">
                    <td class="p-4 text-sm">{{ $pembayaran->created_at->format('d M Y H:i') }}</td>
                    <td class="p-4">
                        <div class="font-medium text-gray-800 dark:text-white">{{ $pembayaran->reservasi->user->nama_lengkap }}</div>
                        <div class="text-xs text-gray-500">{{ $pembayaran->reservasi->user->email }}</div>
                    </td>
                    <td class="p-4">
                        <span class="font-mono text-xs bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">{{ $pembayaran->reservasi->kode_booking }}</span>
                    </td>
                    <td class="p-4 font-bold text-primary">Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</td>
                    <td class="p-4 text-center">
                        @if($pembayaran->bukti_bayar)
                            <a href="{{ asset('storage/' . $pembayaran->bukti_bayar) }}" target="_blank" class="text-blue-500 hover:underline text-sm flex items-center justify-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                Lihat
                            </a>
                        @else
                            <span class="text-xs text-red-500">Tidak ada bukti</span>
                        @endif
                    </td>
                    <td class="p-4">
                        <div class="flex justify-center gap-2">
                            <form action="{{ route('admin.pembayaran.verify', $pembayaran->id) }}" method="POST" onsubmit="return confirm('Tolak pembayaran ini?');">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="p-2 rounded hover:bg-red-100 text-red-600 transition" title="Tolak">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </form>
                            
                            <form action="{{ route('admin.pembayaran.verify', $pembayaran->id) }}" method="POST" onsubmit="return confirm('Verifikasi pembayaran ini valid?');">
                                @csrf
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="p-2 rounded bg-green-100 text-green-600 hover:bg-green-200 transition" title="Terima / Validasi">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-12 text-center text-gray-500">
                        <div class="flex flex-col items-center">
                            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p>Tidak ada pembayaran yang perlu diverifikasi.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4">
        {{ $pendingPayments->links() }}
    </div>
</div>
@endsection
