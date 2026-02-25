@extends('layouts.app')

@section('content')
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <h2 class="text-2xl font-bold text-black dark:text-white">Pengaturan Aplikasi</h2>
    <nav>
        <ol class="flex items-center gap-2">
            <li>
                <a class="font-medium text-primary hover:text-primary/80" href="{{ route('dashboard') }}">
                    Dashboard
                </a>
            </li>
            <li class="text-gray-400">/</li>
            <li class="text-gray-400">Pengaturan</li>
        </ol>
    </nav>
</div>

@if(session('success'))
    <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-4">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <span class="text-green-700">{{ session('success') }}</span>
        </div>
    </div>
@endif

<form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf
    @method('PUT')

    <!-- Hotel Information -->
    <div class="rounded-sm border border-stroke bg-white p-6 shadow-sm dark:border-strokedark dark:bg-boxdark mb-6">
        <h3 class="text-xl font-semibold text-black dark:text-white mb-4">Informasi Hotel</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Nama Hotel</label>
                <input type="text" name="nama_hotel" value="{{ $settings['nama_hotel'] ?? 'Hotel App' }}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-strokedark dark:bg-meta-4 dark:text-white dark:focus:border-primary">
            </div>
            
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Email Hotel</label>
                <input type="email" name="email_hotel" value="{{ $settings['email_hotel'] ?? 'info@hotelapp.com' }}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-strokedark dark:bg-meta-4 dark:text-white dark:focus:border-primary">
            </div>
            
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Telepon Hotel</label>
                <input type="text" name="telepon_hotel" value="{{ $settings['telepon_hotel'] ?? '021-1234567' }}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-strokedark dark:bg-meta-4 dark:text-white dark:focus:border-primary">
            </div>
            
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Website</label>
                <input type="url" name="website_hotel" value="{{ $settings['website_hotel'] ?? 'https://hotelapp.com' }}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-strokedark dark:bg-meta-4 dark:text-white dark:focus:border-primary">
            </div>
            
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Alamat Hotel</label>
                <textarea name="alamat_hotel" rows="3"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-strokedark dark:bg-meta-4 dark:text-white dark:focus:border-primary">{{ $settings['alamat_hotel'] ?? 'Jl. Contoh No. 123, Jakarta' }}</textarea>
            </div>
        </div>
    </div>

    <!-- Check-in/Check-out Settings -->
    <div class="rounded-sm border border-stroke bg-white p-6 shadow-sm dark:border-strokedark dark:bg-boxdark mb-6">
        <h3 class="text-xl font-semibold text-black dark:text-white mb-4">Waktu Check-in / Check-out</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Waktu Check-in</label>
                <input type="time" name="waktu_checkin" value="{{ $settings['waktu_checkin'] ?? '14:00' }}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-strokedark dark:bg-meta-4 dark:text-white dark:focus:border-primary">
            </div>
            
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Waktu Check-out</label>
                <input type="time" name="waktu_checkout" value="{{ $settings['waktu_checkout'] ?? '12:00' }}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-strokedark dark:bg-meta-4 dark:text-white dark:focus:border-primary">
            </div>
        </div>
    </div>

    <!-- Financial Settings -->
    <div class="rounded-sm border border-stroke bg-white p-6 shadow-sm dark:border-strokedark dark:bg-boxdark mb-6">
        <h3 class="text-xl font-semibold text-black dark:text-white mb-4">Pengaturan Keuangan</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Pajak (%)</label>
                <input type="number" name="pajak_persen" value="{{ $settings['pajak_persen'] ?? '10' }}" min="0" max="100" step="0.1"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-strokedark dark:bg-meta-4 dark:text-white dark:focus:border-primary">
            </div>
            
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Biaya Layanan (%)</label>
                <input type="number" name="biaya_layanan_persen" value="{{ $settings['biaya_layanan_persen'] ?? '5' }}" min="0" max="100" step="0.1"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-strokedark dark:bg-meta-4 dark:text-white dark:focus:border-primary">
            </div>
            
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Mata Uang</label>
                <input type="text" name="mata_uang" value="{{ $settings['mata_uang'] ?? 'IDR' }}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-strokedark dark:bg-meta-4 dark:text-white dark:focus:border-primary">
            </div>
            
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Batas Waktu Pembayaran (Jam)</label>
                <input type="number" name="batas_waktu_bayar" value="{{ $settings['batas_waktu_bayar'] ?? '24' }}" min="1"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-strokedark dark:bg-meta-4 dark:text-white dark:focus:border-primary">
            </div>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="flex justify-end gap-4">
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded bg-primary px-6 py-3 font-medium text-white hover:bg-primary/90 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            Simpan Pengaturan
        </button>
    </div>
</form>
@endsection
