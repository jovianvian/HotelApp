@extends('layouts.app')

@section('title', 'Buku Besar')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-black dark:text-white">Buku Besar</h1>
        <p class="text-body dark:text-bodydark text-sm mt-1">Lihat mutasi per akun untuk periode tertentu.</p>
    </div>
    <form action="{{ route('admin.laporan.buku_besar') }}" method="GET" class="flex flex-wrap items-center gap-2">
        <select name="account_id" class="form-input !py-2 text-sm min-w-48">
            <option value="">Pilih Akun</option>
            @foreach($accounts as $acc)
                <option value="{{ $acc->id }}" {{ request('account_id') == $acc->id ? 'selected' : '' }}>
                    {{ $acc->kode_akun }} - {{ $acc->nama_akun }}
                </option>
            @endforeach
        </select>
        <input type="date" name="start_date" value="{{ $startDate }}" class="form-input !py-2 text-sm">
        <input type="date" name="end_date" value="{{ $endDate }}" class="form-input !py-2 text-sm">
        <button type="submit" class="btn-primary py-2 px-4 text-sm whitespace-nowrap">Tampilkan</button>
    </form>
</div>

@if($selectedAccount)
<div class="card p-0 overflow-hidden">
    <div class="px-6 py-4 border-b border-stroke dark:border-strokedark bg-gray-50 dark:bg-meta-4/30">
        <h3 class="font-bold text-lg text-black dark:text-white">
            {{ $selectedAccount->nama_akun }} <span class="text-body dark:text-bodydark font-mono">({{ $selectedAccount->kode_akun }})</span>
        </h3>
        <p class="text-xs text-body dark:text-bodydark mt-0.5">Tipe Akun: <span class="font-medium">{{ $selectedAccount->tipe }}</span></p>
    </div>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th class="p-4 w-32">Tanggal</th>
                    <th class="p-4 w-44">No. Jurnal</th>
                    <th class="p-4">Keterangan</th>
                    <th class="p-4 w-36 text-right">Debit</th>
                    <th class="p-4 w-36 text-right">Kredit</th>
                    <th class="p-4 w-36 text-right">Saldo</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stroke dark:divide-strokedark">
                @php
                    $balance = 0;
                    $normalBalance = in_array($selectedAccount->tipe, ['ASET', 'BEBAN']) ? 'DEBIT' : 'KREDIT';
                @endphp

                @forelse($ledger as $row)
                    @php
                        if ($normalBalance == 'DEBIT') {
                            $balance += $row->debit - $row->kredit;
                        } else {
                            $balance += $row->kredit - $row->debit;
                        }
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-meta-4/20">
                        <td class="p-4 text-sm text-black dark:text-white">
                            {{ \Carbon\Carbon::parse($row->journal->tanggal)->format('d/m/Y') }}
                        </td>
                        <td class="p-4 font-mono text-xs text-body dark:text-bodydark">
                            JRN-{{ str_pad($row->journal_id, 6, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="p-4 text-sm text-black dark:text-white">{{ $row->journal->keterangan }}</td>
                        <td class="p-4 text-right font-mono text-sm text-black dark:text-white">
                            {{ $row->debit > 0 ? 'Rp '.number_format($row->debit, 0, ',', '.') : '-' }}
                        </td>
                        <td class="p-4 text-right font-mono text-sm text-black dark:text-white">
                            {{ $row->kredit > 0 ? 'Rp '.number_format($row->kredit, 0, ',', '.') : '-' }}
                        </td>
                        <td class="p-4 text-right font-bold font-mono text-sm text-black dark:text-white">
                            Rp {{ number_format($balance, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-10 text-center text-body dark:text-bodydark">
                            Tidak ada transaksi untuk akun ini pada periode yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot class="bg-gray-50 dark:bg-meta-4/30 border-t border-stroke dark:border-strokedark">
                <tr>
                    <td colspan="5" class="p-4 text-right font-bold text-body dark:text-bodydark text-sm uppercase tracking-wider">Saldo Akhir</td>
                    <td class="p-4 text-right font-bold font-mono text-xl text-primary">
                        Rp {{ number_format($balance, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@else
<div class="card flex flex-col items-center justify-center py-16 text-center border-2 border-dashed border-stroke dark:border-strokedark bg-gray-50/50 dark:bg-meta-4/10">
    <svg class="w-14 h-14 mb-4 text-body dark:text-bodydark opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
    </svg>
    <p class="text-lg font-semibold text-black dark:text-white">Pilih akun untuk ditampilkan</p>
    <p class="text-sm text-body dark:text-bodydark mt-1">Gunakan filter di atas untuk menampilkan buku besar.</p>
</div>
@endif
@endsection
