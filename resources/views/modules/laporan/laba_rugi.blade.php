@extends('layouts.app')

@section('title', 'Laporan Laba Rugi')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-black dark:text-white">Laporan Laba Rugi</h1>
        <p class="text-body dark:text-bodydark text-sm mt-1">
            Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
        </p>
    </div>
    <form action="{{ route('admin.laporan.laba_rugi') }}" method="GET" class="flex items-center gap-2">
        <input type="date" name="start_date" value="{{ $startDate }}" class="form-input !py-2 text-sm">
        <input type="date" name="end_date" value="{{ $endDate }}" class="form-input !py-2 text-sm">
        <button type="submit" class="btn-primary py-2 px-4 text-sm whitespace-nowrap">Filter</button>
    </form>
</div>

<div class="card max-w-4xl mx-auto">
    {{-- Header Laporan --}}
    <div class="text-center pb-6 mb-6 border-b border-stroke dark:border-strokedark">
        <h2 class="text-xl font-bold text-black dark:text-white uppercase tracking-wider">Laporan Laba Rugi</h2>
        <p class="text-body dark:text-bodydark text-sm mt-1">
            {{ \App\Models\PengaturanAplikasi::where('kunci_pengaturan', 'nama_hotel')->value('nilai_pengaturan') ?? 'HotelApp' }}
        </p>
        <p class="text-body dark:text-bodydark text-sm">
            {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
        </p>
    </div>

    {{-- PENDAPATAN --}}
    <div class="mb-8">
        <h3 class="text-sm font-bold text-black dark:text-white uppercase tracking-wider mb-3 pb-2 border-b border-stroke dark:border-strokedark">
            Pendapatan
        </h3>
        <table class="w-full text-sm">
            @foreach($revenues as $rev)
                @if($rev->total_kredit > 0)
                <tr class="hover:bg-gray-50 dark:hover:bg-meta-4/20">
                    <td class="py-2 pl-4 text-body dark:text-bodydark">{{ $rev->nama_akun }}</td>
                    <td class="py-2 text-right font-mono text-black dark:text-white">
                        Rp {{ number_format($rev->total_kredit, 0, ',', '.') }}
                    </td>
                </tr>
                @endif
            @endforeach
            <tr class="bg-success/5 dark:bg-success/10 font-bold">
                <td class="py-3 pl-4 text-black dark:text-white">TOTAL PENDAPATAN</td>
                <td class="py-3 text-right font-mono text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    {{-- BEBAN --}}
    <div class="mb-8">
        <h3 class="text-sm font-bold text-black dark:text-white uppercase tracking-wider mb-3 pb-2 border-b border-stroke dark:border-strokedark">
            Beban Operasional
        </h3>
        <table class="w-full text-sm">
            @foreach($expenses as $exp)
                @if($exp->total_debit > 0)
                <tr class="hover:bg-gray-50 dark:hover:bg-meta-4/20">
                    <td class="py-2 pl-4 text-body dark:text-bodydark">{{ $exp->nama_akun }}</td>
                    <td class="py-2 text-right font-mono text-black dark:text-white">
                        Rp {{ number_format($exp->total_debit, 0, ',', '.') }}
                    </td>
                </tr>
                @endif
            @endforeach
            <tr class="bg-danger/5 dark:bg-danger/10 font-bold">
                <td class="py-3 pl-4 text-black dark:text-white">TOTAL BEBAN</td>
                <td class="py-3 text-right font-mono text-danger">(Rp {{ number_format($totalExpense, 0, ',', '.') }})</td>
            </tr>
        </table>
    </div>

    {{-- LABA / RUGI BERSIH --}}
    <div class="pt-6 border-t-2 {{ $netIncome >= 0 ? 'border-success' : 'border-danger' }}">
        <div class="flex justify-between items-center">
            <h3 class="text-xl font-bold text-black dark:text-white">LABA / (RUGI) BERSIH</h3>
            <h3 class="text-2xl font-bold font-mono {{ $netIncome >= 0 ? 'text-success' : 'text-danger' }}">
                {{ $netIncome < 0 ? '(' : '' }}Rp {{ number_format(abs($netIncome), 0, ',', '.') }}{{ $netIncome < 0 ? ')' : '' }}
            </h3>
        </div>
        <p class="text-xs text-body dark:text-bodydark mt-2">
            {{ $netIncome >= 0 ? '✓ Hotel menghasilkan laba pada periode ini.' : '⚠ Hotel mengalami kerugian pada periode ini.' }}
        </p>
    </div>
</div>
@endsection
