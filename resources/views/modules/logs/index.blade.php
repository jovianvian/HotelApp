@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6" x-data="{ 
    search: '{{ request('q') }}',
    performSearch() {
        let params = new URLSearchParams(window.location.search);
        params.set('q', this.search);
        params.delete('page'); // Reset to page 1 on search
        
        const url = `${window.location.pathname}?${params.toString()}`;
        
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            document.getElementById('search-results').innerHTML = html;
            window.history.pushState({}, '', url);
        });
    }
}">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="page-title">
                {{ $isSuperAdmin ? 'Log Aktivitas Sistem' : 'Aktivitas Saya' }}
            </h2>
            <p class="text-muted mt-1">
                {{ $isSuperAdmin ? 'Pantau semua aktivitas pengguna, login, logout, dan perubahan data.' : 'Riwayat login dan aktivitas akun Anda.' }}
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.activity_logs.index') }}" class="btn-outline" title="Refresh">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
            </a>
        </div>
    </div>

    <!-- Filter -->
    <div class="card mb-6">
        <div class="p-4">
            <div class="flex gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                        <input type="text" x-model="search" @input.debounce.500ms="performSearch()"
                            class="form-input !pl-10 w-full" 
                            placeholder="{{ $isSuperAdmin ? 'Cari nama, IP, aktivitas...' : 'Cari aktivitas Anda...' }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="p-6" id="search-results">
            @include('modules.logs.table')
        </div>
    </div>
</div>
@endsection
