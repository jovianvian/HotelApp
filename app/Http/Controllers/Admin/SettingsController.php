<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaturanAplikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    /**
     * Display settings page
     */
    public function index()
    {
        // Get all settings
        $settings = PengaturanAplikasi::pluck('nilai_pengaturan', 'kunci_pengaturan')->toArray();
        
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_hotel' => 'required|string|max:255',
            'alamat_hotel' => 'required|string',
            'telepon_hotel' => 'required|string|max:20',
            'email_hotel' => 'required|email|max:255',
            'website_hotel' => 'nullable|url|max:255',
            'waktu_checkin' => 'required',
            'waktu_checkout' => 'required',
            'pajak_persen' => 'required|numeric|min:0|max:100',
            'biaya_layanan_persen' => 'required|numeric|min:0|max:100',
            'mata_uang' => 'required|string|max:10',
            'batas_waktu_bayar' => 'required|integer|min:1',
        ]);

        foreach ($validated as $key => $value) {
            PengaturanAplikasi::updateOrCreate(
                ['kunci_pengaturan' => $key],
                ['nilai_pengaturan' => $value]
            );
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }

    /**
     * Display trash page (reusing existing HistoryController logic)
     */
    public function trash()
    {
        $deletedUsers = \App\Models\User::onlyTrashed()->with('role')->latest()->get();
        $deletedKamars = \App\Models\Kamar::onlyTrashed()->with('tipeKamar')->latest()->get();
        $deletedTipeKamars = \App\Models\TipeKamar::onlyTrashed()->with('fasilitas')->latest()->get();
        $deletedFasilitas = \App\Models\Fasilitas::onlyTrashed()->latest()->get();
        $deletedReservasis = \App\Models\Reservasi::onlyTrashed()->with('user')->latest()->get();

        return view('admin.trash', compact(
            'deletedUsers',
            'deletedKamars',
            'deletedTipeKamars',
            'deletedFasilitas',
            'deletedReservasis'
        ));
    }

    /**
     * Restore item from trash
     */
    public function restore(Request $request)
    {
        $type = $request->type;
        $id = $request->id;

        $modelMap = [
            'users' => \App\Models\User::class,
            'kamar' => \App\Models\Kamar::class,
            'tipe_kamar' => \App\Models\TipeKamar::class,
            'fasilitas' => \App\Models\Fasilitas::class,
            'reservasi' => \App\Models\Reservasi::class,
        ];

        if (!isset($modelMap[$type])) {
            return back()->with('error', 'Tipe data tidak valid.');
        }

        $model = $modelMap[$type];
        $item = $model::withTrashed()->find($id);

        if (!$item) {
            return back()->with('error', 'Data tidak ditemukan.');
        }

        $item->restore();

        return back()->with('success', 'Data berhasil direstore.');
    }

    /**
     * Permanently delete item
     */
    public function forceDelete(Request $request)
    {
        $type = $request->type;
        $id = $request->id;

        $modelMap = [
            'users' => \App\Models\User::class,
            'kamar' => \App\Models\Kamar::class,
            'tipe_kamar' => \App\Models\TipeKamar::class,
            'fasilitas' => \App\Models\Fasilitas::class,
            'reservasi' => \App\Models\Reservasi::class,
        ];

        if (!isset($modelMap[$type])) {
            return back()->with('error', 'Tipe data tidak valid.');
        }

        $model = $modelMap[$type];
        $item = $model::withTrashed()->find($id);

        if (!$item) {
            return back()->with('error', 'Data tidak ditemukan.');
        }

        // For rooms, also delete related reservation rooms
        if ($type === 'kamar' && $item->reservasiKamars) {
            $item->reservasiKamars()->delete();
        }

        // For room types, delete related rooms first
        if ($type === 'tipe_kamar') {
            $item->kamars()->delete();
        }

        // For reservations, delete related data
        if ($type === 'reservasi') {
            $item->reservasiKamars()->delete();
            $item->pembayaran()->delete();
            $item->invoices()->delete();
        }

        $item->forceDelete();

        return back()->with('success', 'Data berhasil dihapus permanen.');
    }
}
