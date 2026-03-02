<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\TipeKamar;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KamarController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;
        $status = $request->status;
        $query = Kamar::with('tipeKamar')->latest();

        if ($q) {
            $query->where(function($query) use ($q) {
                $query->where('nomor_kamar', 'like', "%$q%")
                      ->orWhere('lantai', 'like', "%$q%")
                      ->orWhere('status_ketersediaan', 'like', "%$q%")
                      ->orWhere('status_hk', 'like', "%$q%")
                      ->orWhereHas('tipeKamar', function($subQuery) use ($q) {
                          $subQuery->where('nama_tipe', 'like', "%$q%");
                      });
            });
        }

        if ($status) {
            $query->where('status_ketersediaan', $status);
        }

        $kamars = $query->paginate(10);
        $tipeKamars = TipeKamar::all();
        
        $deletedKamars = Kamar::onlyTrashed()->with('tipeKamar')->latest()->get();
        $historyKamars = AuditLog::where('table_name', 'kamar')->with('user')->latest()->get();

        if ($request->ajax()) {
            return view('modules.kamar.table', compact('kamars'));
        }

        return view('modules.kamar.index', compact('kamars', 'tipeKamars', 'deletedKamars', 'historyKamars'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->can('room.create')) {
            abort(403, 'Anda tidak memiliki hak akses untuk menambah kamar.');
        }

        $validated = $request->validate([
            'tipe_kamar_id' => 'required|exists:tipe_kamar,id',
            'nomor_kamar' => 'required|string|max:10|unique:kamar,nomor_kamar',
            'lantai' => 'required|integer|min:1',
            'status_ketersediaan' => 'required|in:AVAILABLE,OCCUPIED,OUT_OF_ORDER',
            'status_hk' => 'required|in:DIRTY,CLEANING,CLEAN,INSPECTED',
        ]);

        Kamar::create($validated);

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function update(Request $request, Kamar $kamar)
    {
        if (!Auth::user()->can('room.edit')) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah data kamar.');
        }

        $validated = $request->validate([
            'tipe_kamar_id' => 'required|exists:tipe_kamar,id',
            'nomor_kamar' => 'required|string|max:10|unique:kamar,nomor_kamar,' . $kamar->id,
            'lantai' => 'required|integer|min:1',
            'status_ketersediaan' => 'required|in:AVAILABLE,OCCUPIED,OUT_OF_ORDER',
            'status_hk' => 'required|in:DIRTY,CLEANING,CLEAN,INSPECTED',
        ]);

        if (in_array($validated['status_hk'], ['CLEAN', 'INSPECTED'])) {
            $validated['terakhir_dibersihkan'] = now();
            $validated['dibersihkan_oleh'] = Auth::id();
        }

        $kamar->update($validated);

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        if (!Auth::user()->can('room.delete')) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus kamar.');
        }

        // Soft Delete
        $kamar->delete();

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil dihapus.');
    }
}
