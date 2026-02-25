@extends('layouts.app')

@section('title', 'Dashboard Keuangan')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Laporan Keuangan</h1>
    <p class="text-gray-600">Ringkasan aktivitas keuangan hari ini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Income Today -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-green-100 p-3 rounded-lg text-green-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span class="text-xs font-semibold text-gray-400 uppercase">Hari Ini</span>
        </div>
        <h3 class="text-3xl font-bold text-gray-800">Rp {{ number_format($incomeToday, 0, ',', '.') }}</h3>
        <p class="text-sm text-gray-500 mt-1">Pendapatan Masuk</p>
    </div>

    <!-- Expense Today -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-red-100 p-3 rounded-lg text-red-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
            <span class="text-xs font-semibold text-gray-400 uppercase">Hari Ini</span>
        </div>
        <h3 class="text-3xl font-bold text-gray-800">Rp {{ number_format($expenseToday, 0, ',', '.') }}</h3>
        <p class="text-sm text-gray-500 mt-1">Beban Keluar</p>
    </div>

    <!-- Net Profit Today -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-blue-100 p-3 rounded-lg text-blue-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <span class="text-xs font-semibold text-gray-400 uppercase">Estimasi</span>
        </div>
        <h3 class="text-3xl font-bold text-gray-800">Rp {{ number_format($incomeToday - $expenseToday, 0, ',', '.') }}</h3>
        <p class="text-sm text-gray-500 mt-1">Laba Bersih Hari Ini</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <a href="{{ route('admin.laporan.jurnal') }}" class="block p-6 bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <h3 class="font-bold text-lg text-gray-800 mb-2">Jurnal Umum</h3>
        <p class="text-gray-500 text-sm">Lihat semua transaksi debit dan kredit secara kronologis.</p>
    </a>
    
    <a href="{{ route('admin.laporan.buku_besar') }}" class="block p-6 bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <h3 class="font-bold text-lg text-gray-800 mb-2">Buku Besar</h3>
        <p class="text-gray-500 text-sm">Lihat mutasi per akun (Kas, Bank, Pendapatan, dll).</p>
    </a>

    <a href="{{ route('admin.laporan.laba_rugi') }}" class="block p-6 bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <h3 class="font-bold text-lg text-gray-800 mb-2">Laba Rugi</h3>
        <p class="text-gray-500 text-sm">Laporan Pendapatan vs Beban untuk periode tertentu.</p>
    </a>
</div>
@endsection
