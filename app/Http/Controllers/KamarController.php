<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    /**
     * Menampilkan daftar kamar yang tersedia untuk publik/tamu.
     */
    public function index(Request $request)
    {
        // Hanya tampilkan kamar yang tersedia
        $query = Kamar::where('status_ketersediaan', 'AVAILABLE')->with(['tipeKamar.fasilitas']);

        // Filter berdasarkan Tipe Kamar
        if ($request->filled('tipe')) {
            $query->where('tipe_kamar_id', $request->tipe);
        }

        // Filter berdasarkan Harga (via relasi tipeKamar)
        if ($request->filled('min_harga')) {
            $query->whereHas('tipeKamar', function($q) use ($request) {
                $q->where('harga_dasar', '>=', $request->min_harga);
            });
        }
        
        if ($request->filled('max_harga')) {
             $query->whereHas('tipeKamar', function($q) use ($request) {
                $q->where('harga_dasar', '<=', $request->max_harga);
            });
        }

        // Search by All (Nomor, Lantai, Tipe, Deskripsi, Fasilitas)
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('nomor_kamar', 'like', "%{$search}%")
                  ->orWhere('lantai', 'like', "%{$search}%")
                  ->orWhereHas('tipeKamar', function($subQ) use ($search) {
                      $subQ->where('nama_tipe', 'like', "%{$search}%")
                           ->orWhere('deskripsi', 'like', "%{$search}%");
                  })
                  ->orWhereHas('tipeKamar.fasilitas', function($subQ) use ($search) {
                      $subQ->where('nama_fasilitas', 'like', "%{$search}%");
                  });
            });
        }

        $kamars = $query->paginate(9); // Grid 3x3
        $tipeKamars = TipeKamar::all();

        if ($request->ajax()) {
            return view('kamar.grid', compact('kamars'))->render();
        }

        return view('kamar.index', compact('kamars', 'tipeKamars'));
    }

    /**
     * Menampilkan detail kamar.
     */
    public function show(Kamar $kamar)
    {
        // Pastikan kamar tersedia atau user adalah admin
        if ($kamar->status_ketersediaan !== 'AVAILABLE' && !auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Admin')) {
            abort(404, 'Kamar tidak tersedia atau sedang dalam perawatan.');
        }

        $kamar->load(['tipeKamar.fasilitas']);
        return view('kamar.show', compact('kamar'));
    }
}
