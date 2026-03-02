@extends('layouts.app')

@section('title', 'Jurnal Umum')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-black dark:text-white">Jurnal Umum</h1>
        <p class="text-body dark:text-bodydark text-sm mt-1">
            Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
        </p>
    </div>
    <form action="{{ route('admin.laporan.jurnal') }}" method="GET" class="flex items-center gap-2">
        <input type="date" name="start_date" value="{{ $startDate }}" class="form-input !py-2 text-sm">
        <input type="date" name="end_date" value="{{ $endDate }}" class="form-input !py-2 text-sm">
        <button type="submit" class="btn-primary py-2 px-4 text-sm whitespace-nowrap">Filter</button>
    </form>
</div>

<div class="card p-0 overflow-hidden">
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th class="p-4 w-32">Tanggal</th>
                    <th class="p-4 w-44">No. Jurnal</th>
                    <th class="p-4">Keterangan / Akun</th>
                    <th class="p-4 w-24 text-center">Ref</th>
                    <th class="p-4 w-36 text-right">Debit</th>
                    <th class="p-4 w-36 text-right">Kredit</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stroke dark:divide-strokedark">
                @forelse($journals as $journal)
                    <tr class="bg-gray-50/50 dark:bg-meta-4/10">
                        <td class="p-4 font-medium text-black dark:text-white align-top text-sm">
                            {{ \Carbon\Carbon::parse($journal->tanggal)->format('d/m/Y') }}
                        </td>
                        <td class="p-4 font-mono text-xs text-body dark:text-bodydark align-top">
                            JRN-{{ str_pad($journal->id, 6, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="p-4 font-semibold text-black dark:text-white align-top" colspan="4">
                            {{ $journal->keterangan }}
                        </td>
                    </tr>
                    @foreach($journal->details as $detail)
                    <tr class="hover:bg-gray-50 dark:hover:bg-meta-4/20">
                        <td colspan="2"></td>
                        <td class="p-2 pl-6">
                            <div class="{{ $detail->kredit > 0 ? 'pl-8' : '' }}">
                                <span class="text-sm text-black dark:text-white">{{ $detail->account->nama_akun }}</span>
                            </div>
                        </td>
                        <td class="p-2 text-center text-xs text-body dark:text-bodydark font-mono">
                            {{ $detail->account->kode_akun }}
                        </td>
                        <td class="p-2 text-right font-mono text-sm text-black dark:text-white">
                            {{ $detail->debit > 0 ? 'Rp '.number_format($detail->debit, 0, ',', '.') : '-' }}
                        </td>
                        <td class="p-2 text-right font-mono text-sm text-black dark:text-white">
                            {{ $detail->kredit > 0 ? 'Rp '.number_format($detail->kredit, 0, ',', '.') : '-' }}
                        </td>
                    </tr>
                    @endforeach
                @empty
                <tr>
                    <td colspan="6" class="p-10 text-center text-body dark:text-bodydark">
                        Tidak ada data jurnal pada periode ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
