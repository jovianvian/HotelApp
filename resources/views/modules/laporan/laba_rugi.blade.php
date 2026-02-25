@extends('layouts.app')

@section('title', 'Laporan Laba Rugi')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Laporan Laba Rugi</h1>
        <p class="text-gray-500 text-sm">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
    </div>
    
    <form action="{{ route('admin.laporan.laba_rugi') }}" method="GET" class="flex gap-2">
        <input type="date" name="start_date" value="{{ $startDate }}" class="input input-sm input-bordered">
        <input type="date" name="end_date" value="{{ $endDate }}" class="input input-sm input-bordered">
        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100 max-w-4xl mx-auto">
    <div class="p-8 border-b border-gray-100 text-center">
        <h2 class="text-xl font-bold text-gray-800 uppercase">Laporan Laba Rugi</h2>
        <p class="text-sm text-gray-500">Hotel Hebat</p>
        <p class="text-sm text-gray-500 mt-1">{{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</p>
    </div>

    <div class="p-8">
        <!-- Pendapatan -->
        <div class="mb-8">
            <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">PENDAPATAN</h3>
            <table class="w-full text-sm">
                @foreach($revenues as $rev)
                    @if($rev->total_kredit > 0)
                    <tr>
                        <td class="py-2 pl-4 text-gray-600">{{ $rev->nama_akun }}</td>
                        <td class="py-2 text-right font-mono text-gray-800">Rp {{ number_format($rev->total_kredit, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                @endforeach
                <tr class="font-bold bg-gray-50">
                    <td class="py-3 pl-4 text-gray-800">TOTAL PENDAPATAN</td>
                    <td class="py-3 text-right font-mono text-gray-800">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <!-- Beban -->
        <div class="mb-8">
            <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">BEBAN OPERASIONAL</h3>
            <table class="w-full text-sm">
                @foreach($expenses as $exp)
                    @if($exp->total_debit > 0)
                    <tr>
                        <td class="py-2 pl-4 text-gray-600">{{ $exp->nama_akun }}</td>
                        <td class="py-2 text-right font-mono text-gray-800">Rp {{ number_format($exp->total_debit, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                @endforeach
                <tr class="font-bold bg-gray-50">
                    <td class="py-3 pl-4 text-gray-800">TOTAL BEBAN</td>
                    <td class="py-3 text-right font-mono text-gray-800">(Rp {{ number_format($totalExpense, 0, ',', '.') }})</td>
                </tr>
            </table>
        </div>

        <!-- Net Income -->
        <div class="border-t-2 border-gray-800 pt-4 mt-4">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">LABA / (RUGI) BERSIH</h3>
                <h3 class="text-xl font-bold font-mono {{ $netIncome >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    Rp {{ number_format($netIncome, 0, ',', '.') }}
                </h3>
            </div>
        </div>
    </div>
</div>
@endsection
