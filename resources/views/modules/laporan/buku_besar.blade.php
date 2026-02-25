@extends('layouts.app')

@section('title', 'Buku Besar')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Buku Besar</h1>
        <p class="text-gray-500 text-sm">Lihat mutasi per akun untuk periode tertentu.</p>
    </div>
    
    <form action="{{ route('admin.laporan.buku_besar') }}" method="GET" class="flex gap-2 items-center">
        <select name="account_id" class="select select-sm select-bordered">
            <option value="">Pilih Akun</option>
            @foreach($accounts as $acc)
                <option value="{{ $acc->id }}" {{ request('account_id') == $acc->id ? 'selected' : '' }}>
                    {{ $acc->kode_akun }} - {{ $acc->nama_akun }}
                </option>
            @endforeach
        </select>
        <input type="date" name="start_date" value="{{ $startDate }}" class="input input-sm input-bordered">
        <input type="date" name="end_date" value="{{ $endDate }}" class="input input-sm input-bordered">
        <button type="submit" class="btn btn-sm btn-primary">Tampilkan</button>
    </form>
</div>

@if($selectedAccount)
<div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
    <div class="p-4 border-b bg-gray-50">
        <h3 class="font-bold text-lg text-gray-800">{{ $selectedAccount->nama_akun }} ({{ $selectedAccount->kode_akun }})</h3>
        <p class="text-xs text-gray-500">Tipe: {{ $selectedAccount->tipe }}</p>
    </div>
    <table class="w-full text-left text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase font-semibold border-b">
            <tr>
                <th class="p-4 w-32">Tanggal</th>
                <th class="p-4 w-48">No. Jurnal</th>
                <th class="p-4">Keterangan</th>
                <th class="p-4 w-32 text-right">Debit</th>
                <th class="p-4 w-32 text-right">Kredit</th>
                <th class="p-4 w-32 text-right">Saldo</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @php 
                $balance = 0; 
                $normalBalance = in_array($selectedAccount->tipe, ['ASET', 'BEBAN']) ? 'DEBIT' : 'KREDIT';
            @endphp

            {{-- Saldo Awal (Simplified: assuming 0 or need complex calculation from previous periods) --}}
            {{-- In real app, we should calculate opening balance --}}
            
            @forelse($ledger as $row)
                @php
                    if ($normalBalance == 'DEBIT') {
                        $balance += $row->debit - $row->kredit;
                    } else {
                        $balance += $row->kredit - $row->debit;
                    }
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="p-4">{{ \Carbon\Carbon::parse($row->journal->tanggal)->format('d/m/Y') }}</td>
                    <td class="p-4 font-mono text-xs text-gray-500">JRN-{{ str_pad($row->journal_id, 6, '0', STR_PAD_LEFT) }}</td>
                    <td class="p-4 text-gray-800">{{ $row->journal->keterangan }}</td>
                    <td class="p-4 text-right font-mono">{{ $row->debit > 0 ? number_format($row->debit, 0, ',', '.') : '-' }}</td>
                    <td class="p-4 text-right font-mono">{{ $row->kredit > 0 ? number_format($row->kredit, 0, ',', '.') : '-' }}</td>
                    <td class="p-4 text-right font-bold font-mono">{{ number_format($balance, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-500">Tidak ada transaksi untuk akun ini pada periode yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot class="bg-gray-50 font-bold border-t border-gray-200">
            <tr>
                <td colspan="5" class="p-4 text-right">Saldo Akhir</td>
                <td class="p-4 text-right font-mono text-lg text-primary">{{ number_format($balance, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</div>
@else
<div class="flex flex-col items-center justify-center p-12 bg-gray-50 rounded-xl border border-dashed border-gray-300 text-gray-500">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
    </svg>
    <p class="text-lg font-medium">Silakan pilih akun terlebih dahulu</p>
    <p class="text-sm">Gunakan filter di atas untuk menampilkan buku besar.</p>
</div>
@endif
@endsection
