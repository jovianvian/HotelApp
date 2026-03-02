@extends('layouts.app')

@section('title', 'Dashboard Keuangan')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-black dark:text-white">Laporan Keuangan</h1>
    <p class="text-muted">Ringkasan aktivitas keuangan hari ini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Income Today -->
    <div class="card m-0 flex flex-col">
        <div class="flex items-center justify-between mb-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-success/10 text-success">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span class="text-xs font-semibold text-muted uppercase">Hari Ini</span>
        </div>
        <h3 class="text-3xl font-bold text-black dark:text-white">Rp {{ number_format($incomeToday, 0, ',', '.') }}</h3>
        <p class="text-sm text-body dark:text-bodydark mt-1">Pendapatan Masuk</p>
    </div>

    <!-- Expense Today -->
    <div class="card m-0 flex flex-col">
        <div class="flex items-center justify-between mb-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-danger/10 text-danger">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
            <span class="text-xs font-semibold text-muted uppercase">Hari Ini</span>
        </div>
        <h3 class="text-3xl font-bold text-black dark:text-white">Rp {{ number_format($expenseToday, 0, ',', '.') }}</h3>
        <p class="text-sm text-body dark:text-bodydark mt-1">Beban Keluar</p>
    </div>

    <!-- Net Profit Today -->
    <div class="card m-0 flex flex-col">
        <div class="flex items-center justify-between mb-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary/10 text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <span class="text-xs font-semibold text-muted uppercase">Estimasi</span>
        </div>
        <h3 class="text-3xl font-bold text-black dark:text-white">Rp {{ number_format($incomeToday - $expenseToday, 0, ',', '.') }}</h3>
        <p class="text-sm text-body dark:text-bodydark mt-1">Laba Bersih Hari Ini</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <a href="{{ route('admin.laporan.jurnal') }}" class="card m-0 block hover:border-primary transition-colors">
        <h3 class="font-bold text-lg text-black dark:text-white mb-2">Jurnal Umum</h3>
        <p class="text-muted text-sm">Lihat semua transaksi debit dan kredit secara kronologis.</p>
    </a>
    
    <a href="{{ route('admin.laporan.buku_besar') }}" class="card m-0 block hover:border-primary transition-colors">
        <h3 class="font-bold text-lg text-black dark:text-white mb-2">Buku Besar</h3>
        <p class="text-muted text-sm">Lihat mutasi per akun (Kas, Bank, Pendapatan, dll).</p>
    </a>

    <a href="{{ route('admin.laporan.laba_rugi') }}" class="card m-0 block hover:border-primary transition-colors">
        <h3 class="font-bold text-lg text-black dark:text-white mb-2">Laba Rugi</h3>
        <p class="text-muted text-sm">Laporan Pendapatan vs Beban untuk periode tertentu.</p>
    </a>
</div>
</div>

@if(Auth::user()->hasRole(['Keuangan', 'Super Admin']))
<div class="mt-8 rounded-xl border border-red-200 bg-red-50/30 shadow-default overflow-hidden">
    <div class="border-b border-red-200 py-4 px-6 bg-red-100/50 flex justify-between items-center">
        <h3 class="font-bold text-red-800 uppercase tracking-wider text-sm flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            Financial Period Lock (Tutup Buku)
        </h3>
    </div>
    <div class="p-6">
        <p class="text-sm text-red-700 mb-4"><strong>Peringatan!</strong> Menutup buku periode akan mengunci seluruh transaksi (Reservasi, Folio, Invoice) pada bulan tersebut. Data tidak akan bisa diubah atau dimanipulasi lagi untuk keperluan audit.</p>
        
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded border border-green-200 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded border border-red-200 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.laporan.tutup_buku') }}" method="POST" onsubmit="return confirm('Tutup Buku untuk periode ini? Tindakan ini bersifat permanen!');" class="flex items-end gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-red-800 uppercase mb-2">Bulan</label>
                <select name="month" class="rounded border-red-300 py-2 px-3 text-sm focus:ring-red-500 focus:border-red-500">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ date('n') == $i ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $i, 1)) }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-red-800 uppercase mb-2">Tahun</label>
                <input type="number" name="year" value="{{ date('Y') }}" class="rounded border-red-300 py-2 px-3 text-sm focus:ring-red-500 focus:border-red-500 w-24">
            </div>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded transition shadow-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Eksekusi Tutup Buku
            </button>
        </form>
        
        <div class="mt-6 border-t border-red-200 pt-4">
            <h4 class="text-xs font-bold text-red-800 mb-2">Periode yang telah ditutup:</h4>
            <div class="flex flex-wrap gap-2">
                @php
                    $closedPeriods = \App\Models\FinancialPeriod::where('is_closed', true)->orderBy('period_year', 'desc')->orderBy('period_month', 'desc')->get();
                @endphp
                @forelse($closedPeriods as $cp)
                    <div class="inline-flex items-center gap-1 bg-gray-200 text-gray-700 text-xs px-3 py-1 rounded-full border border-gray-300">
                        <svg class="w-3 h-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        {{ $cp->period_name }}
                        @if(Auth::user()->hasRole('Super Admin'))
                        <form action="{{ route('admin.laporan.buka_buku', $cp->id) }}" method="POST" class="ml-2 inline" onsubmit="return confirm('Buka kembali periode {{ $cp->period_name }}?');">
                            @csrf
                            <button type="submit" class="text-green-600 hover:text-green-800 font-bold" title="Buka Buku">
                                [Buka]
                            </button>
                        </form>
                        @endif
                    </div>
                @empty
                    <span class="text-xs text-gray-500 italic">Belum ada periode yang ditutup.</span>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endif
@endsection
