@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="page-title">Trash (Data Terhapus)</h2>
    </div>

    <div x-data="{ activeTab: 'users' }" class="card">
        <div class="card-header border-b-0 pb-0">
            <div class="flex space-x-4">
                <button @click="activeTab = 'users'" :class="{ 'text-primary border-b-2 border-primary': activeTab === 'users', 'text-muted': activeTab !== 'users' }" class="pb-2 font-medium">
                    Users Deleted
                </button>
                <button @click="activeTab = 'kamar'" :class="{ 'text-primary border-b-2 border-primary': activeTab === 'kamar', 'text-muted': activeTab !== 'kamar' }" class="pb-2 font-medium">
                    Kamar Deleted
                </button>
                <button @click="activeTab = 'reservasi'" :class="{ 'text-primary border-b-2 border-primary': activeTab === 'reservasi', 'text-muted': activeTab !== 'reservasi' }" class="pb-2 font-medium">
                    Reservasi Deleted
                </button>
            </div>
        </div>

        <div class="p-6">
            <!-- Users Tab -->
            <div x-show="activeTab === 'users'" class="card shadow-none border border-stroke dark:border-strokedark bg-transparent p-0 overflow-hidden mb-0">
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th class="text-center" style="text-align: center;">Nama</th>
                                <th class="text-center" style="text-align: center;">Username</th>
                                <th class="text-center" style="text-align: center;">Role</th>
                                <th class="text-center" style="text-align: center;">Deleted At</th>
                                <th class="text-center" style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deletedUsers as $user)
                            <tr>
                                <td class="text-center">{{ $user->nama_lengkap }}</td>
                                <td class="text-center">{{ $user->username }}</td>
                                <td class="text-center">{{ $user->role->nama_level ?? '-' }}</td>
                                <td class="text-center">{{ $user->deleted_at->format('d M Y H:i') }}</td>
                                <td class="text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.restore', ['type' => 'user', 'id' => $user->id]) }}" class="btn-primary text-xs px-3 py-1 bg-green-600 hover:bg-green-700">
                                            Restore
                                        </a>
                                        <a href="{{ route('admin.force-delete', ['type' => 'user', 'id' => $user->id]) }}" class="btn-primary text-xs px-3 py-1 bg-red-600 hover:bg-red-700" onclick="return confirm('Yakin hapus permanen?')">
                                            Force Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Tidak ada data user terhapus.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Kamar Tab -->
            <div x-show="activeTab === 'kamar'" style="display: none;" class="card shadow-none border border-stroke dark:border-strokedark bg-transparent p-0 overflow-hidden mb-0">
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th class="text-center" style="text-align: center;">Nomor Kamar</th>
                                <th class="text-center" style="text-align: center;">Tipe</th>
                                <th class="text-center" style="text-align: center;">Lantai</th>
                                <th class="text-center" style="text-align: center;">Deleted At</th>
                                <th class="text-center" style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deletedKamars as $kamar)
                            <tr>
                                <td class="text-center">{{ $kamar->nomor_kamar }}</td>
                                <td class="text-center">{{ $kamar->tipeKamar->nama_tipe ?? '-' }}</td>
                                <td class="text-center">{{ $kamar->lantai }}</td>
                                <td class="text-center">{{ $kamar->deleted_at->format('d M Y H:i') }}</td>
                                <td class="text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.restore', ['type' => 'kamar', 'id' => $kamar->id]) }}" class="btn-primary text-xs px-3 py-1 bg-green-600 hover:bg-green-700">
                                            Restore
                                        </a>
                                        <a href="{{ route('admin.force-delete', ['type' => 'kamar', 'id' => $kamar->id]) }}" class="btn-primary text-xs px-3 py-1 bg-red-600 hover:bg-red-700" onclick="return confirm('Yakin hapus permanen?')">
                                            Force Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Tidak ada data kamar terhapus.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Reservasi Tab -->
            <div x-show="activeTab === 'reservasi'" style="display: none;" class="card shadow-none border border-stroke dark:border-strokedark bg-transparent p-0 overflow-hidden mb-0">
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th class="text-center" style="text-align: center;">User</th>
                                <th class="text-center" style="text-align: center;">Check In</th>
                                <th class="text-center" style="text-align: center;">Check Out</th>
                                <th class="text-center" style="text-align: center;">Total Harga</th>
                                <th class="text-center" style="text-align: center;">Deleted At</th>
                                <th class="text-center" style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deletedReservasis as $reservasi)
                            <tr>
                                <td class="text-center">{{ $reservasi->user->nama_lengkap ?? 'Guest' }}</td>
                                <td class="text-center">{{ $reservasi->tanggal_checkin->format('d M Y') }}</td>
                                <td class="text-center">{{ $reservasi->tanggal_checkout->format('d M Y') }}</td>
                                <td class="text-center">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $reservasi->deleted_at->format('d M Y H:i') }}</td>
                                <td class="text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.restore', ['type' => 'reservasi', 'id' => $reservasi->id]) }}" class="btn-primary text-xs px-3 py-1 bg-green-600 hover:bg-green-700">
                                            Restore
                                        </a>
                                        <a href="{{ route('admin.force-delete', ['type' => 'reservasi', 'id' => $reservasi->id]) }}" class="btn-primary text-xs px-3 py-1 bg-red-600 hover:bg-red-700" onclick="return confirm('Yakin hapus permanen?')">
                                            Force Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Tidak ada data reservasi terhapus.</td>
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
