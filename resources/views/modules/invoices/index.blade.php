@extends('layouts.app')

@section('title', 'Data Invoice')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Daftar Invoice</h1>
    <div class="flex gap-2">
        <form action="{{ route('admin.invoices.index') }}" method="GET" class="flex items-center">
            <input type="text" name="q" placeholder="Cari invoice..." value="{{ request('q') }}" class="input input-bordered input-sm mr-2">
            <select name="status" class="select select-bordered select-sm mr-2" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="PAID" {{ request('status') == 'PAID' ? 'selected' : '' }}>PAID</option>
                <option value="UNPAID" {{ request('status') == 'UNPAID' ? 'selected' : '' }}>UNPAID</option>
                <option value="CANCELLED" {{ request('status') == 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
            </select>
            <button type="submit" class="btn btn-sm btn-ghost">Filter</button>
        </form>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-semibold">
            <tr>
                <th class="p-4">No. Invoice</th>
                <th class="p-4">Tanggal</th>
                <th class="p-4">Tamu</th>
                <th class="p-4">Kode Booking</th>
                <th class="p-4">Total</th>
                <th class="p-4 text-center">Status</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($invoices as $inv)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="p-4 font-medium">{{ $inv->nomor_invoice }}</td>
                <td class="p-4">{{ $inv->created_at->format('d M Y') }}</td>
                <td class="p-4">
                    <div class="font-medium text-gray-800">{{ $inv->reservasi?->user?->nama_lengkap ?? 'Tamu' }}</div>
                </td>
                <td class="p-4">
                    <span class="font-mono text-xs bg-gray-100 px-2 py-1 rounded">{{ $inv->reservasi?->kode_booking ?? '-' }}</span>
                </td>
                <td class="p-4 font-medium text-gray-800">Rp {{ number_format($inv->total_tagihan, 0, ',', '.') }}</td>
                <td class="p-4 text-center">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold 
                        {{ $inv->status == 'PAID' ? 'bg-green-100 text-green-700' : 
                           ($inv->status == 'UNPAID' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600') }}">
                        {{ $inv->status }}
                    </span>
                </td>
                <td class="p-4 text-center">
                    <a href="{{ route('admin.invoices.show', $inv->id) }}" class="btn btn-xs btn-outline btn-primary">
                        Detail
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="p-8 text-center text-gray-500">Belum ada invoice.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="p-4">
        {{ $invoices->withQueryString()->links() }}
    </div>
</div>
@endsection
