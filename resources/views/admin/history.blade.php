@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="page-title">Riwayat Perubahan ({{ ucfirst($type) }} #{{ $id }})</h2>
        <a href="{{ url()->previous() }}" class="btn-outline">Kembali</a>
    </div>

    <div class="card">
        <div class="card-header">
            Daftar Perubahan
        </div>
        <div class="p-6">
            <div class="card shadow-none border">
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th class="text-center" style="text-align: center;">Tanggal</th>
                                <th class="text-center" style="text-align: center;">Oleh</th>
                                <th class="text-center" style="text-align: center;">Deskripsi Perubahan</th>
                                <th class="text-center" style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($histories as $history)
                            <tr>
                                <td class="text-center">{{ $history->created_at->format('d M Y H:i') }}</td>
                                <td class="text-center">{{ $history->editor->nama_lengkap ?? 'System' }}</td>
                                <td class="text-left">
                                    <div class="font-medium">{{ $history->perubahan }}</div>
                                    @if($history->old_values && $history->new_values)
                                    <div class="text-xs text-muted mt-1">
                                        {{-- Optional: Show detailed diff here if needed --}}
                                    </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($history->old_values && $loop->index > 0) 
                                        {{-- Can only revert to previous states if it makes sense. 
                                             For now, allow reverting to any specific old state stored in history. --}}
                                        <a href="{{ route('admin.revert', $history->id) }}" class="btn-primary text-xs px-3 py-1 bg-yellow-500 hover:bg-yellow-600" onclick="return confirm('Apakah anda yakin ingin mengembalikan data ke kondisi ini? Data saat ini akan ditimpa.')">
                                            Revert
                                        </a>
                                    @else
                                        <span class="text-muted text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat perubahan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
