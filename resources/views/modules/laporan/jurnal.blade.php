@extends('layouts.app')

@section('title', 'Jurnal Umum')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Jurnal Umum</h1>
        <p class="text-gray-500 text-sm">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
    </div>
    
    <form action="{{ route('admin.laporan.jurnal') }}" method="GET" class="flex gap-2">
        <input type="date" name="start_date" value="{{ $startDate }}" class="input input-sm input-bordered">
        <input type="date" name="end_date" value="{{ $endDate }}" class="input input-sm input-bordered">
        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase font-semibold border-b">
            <tr>
                <th class="p-4 w-32">Tanggal</th>
                <th class="p-4 w-48">No. Jurnal</th>
                <th class="p-4">Keterangan / Akun</th>
                <th class="p-4 w-24 text-center">Ref</th>
                <th class="p-4 w-32 text-right">Debit</th>
                <th class="p-4 w-32 text-right">Kredit</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($journals as $journal)
                <tr class="bg-gray-50/50">
                    <td class="p-4 font-medium align-top">{{ \Carbon\Carbon::parse($journal->tanggal)->format('d/m/Y') }}</td>
                    <td class="p-4 font-mono text-xs text-gray-500 align-top">JRN-{{ str_pad($journal->id, 6, '0', STR_PAD_LEFT) }}</td>
                    <td class="p-4 font-medium text-gray-800 align-top" colspan="4">{{ $journal->keterangan }}</td>
                </tr>
                @foreach($journal->details as $detail)
                <tr>
                    <td colspan="2"></td>
                    <td class="p-2 pl-4">
                        <div class="{{ $detail->kredit > 0 ? 'pl-8' : '' }}">
                            <span class="font-medium text-gray-700">{{ $detail->account->nama_akun }}</span>
                        </div>
                    </td>
                    <td class="p-2 text-center text-xs text-gray-500">{{ $detail->account->kode_akun }}</td>
                    <td class="p-2 text-right font-mono">{{ $detail->debit > 0 ? number_format($detail->debit, 0, ',', '.') : '-' }}</td>
                    <td class="p-2 text-right font-mono">{{ $detail->kredit > 0 ? number_format($detail->kredit, 0, ',', '.') : '-' }}</td>
                </tr>
                @endforeach
            @empty
            <tr>
                <td colspan="6" class="p-8 text-center text-gray-500">Tidak ada data jurnal pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
