<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipeKamar;
use App\Models\Fasilitas;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TipeKamarController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;
        $query = TipeKamar::with('fasilitas')->latest();

        if ($q) {
            $query->where('nama_tipe', 'like', "%$q%")
                  ->orWhere('deskripsi', 'like', "%$q%");
        }

        $tipeKamars = $query->paginate(10);
        $fasilitas = Fasilitas::all();
        
        $deletedTipeKamars = TipeKamar::onlyTrashed()->with('fasilitas')->latest()->get();
        $historyTipeKamars = AuditLog::where('table_name', 'tipe_kamar')->with('user')->latest()->get();

        if ($request->ajax()) {
            return view('modules.tipe_kamar.table', compact('tipeKamars'));
        }

        return view('modules.tipe_kamar.index', compact('tipeKamars', 'fasilitas', 'deletedTipeKamars', 'historyTipeKamars'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->can('room_type.create')) abort(403, 'Akses ditolak.');

        $validated = $request->validate([
            'nama_tipe' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'harga_dasar' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'fasilitas' => 'array',
            'fasilitas.*' => 'exists:fasilitas,id',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('tipe-kamar', 'public');
            $validated['foto'] = $path;
        }

        // Extract fasilitas before create (not a DB column)
        $fasilitasIds = $validated['fasilitas'] ?? [];
        unset($validated['fasilitas']);

        $tipeKamar = TipeKamar::create($validated);
        $tipeKamar->fasilitas()->sync($fasilitasIds);

        return redirect()->route('admin.tipe-kamar.index')->with('success', 'Tipe Kamar berhasil ditambahkan.');
    }

    public function update(Request $request, TipeKamar $tipeKamar)
    {
        if (!Auth::user()->can('room_type.edit')) abort(403, 'Akses ditolak.');

        $validated = $request->validate([
            'nama_tipe' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'harga_dasar' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'fasilitas' => 'array',
            'fasilitas.*' => 'exists:fasilitas,id',
        ]);

        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($tipeKamar->foto) {
                Storage::disk('public')->delete($tipeKamar->foto);
            }
            $path = $request->file('foto')->store('tipe-kamar', 'public');
            $validated['foto'] = $path;
        }

        // Extract fasilitas before update (not a DB column)
        $fasilitasIds = $validated['fasilitas'] ?? [];
        unset($validated['fasilitas']);

        $tipeKamar->update($validated);
        $tipeKamar->fasilitas()->sync($fasilitasIds);

        return redirect()->route('admin.tipe-kamar.index')->with('success', 'Tipe Kamar berhasil diperbarui.');
    }

    public function destroy(TipeKamar $tipeKamar)
    {
        if (!Auth::user()->can('room_type.delete')) abort(403, 'Akses ditolak.');
        // Note: For soft deletes we usually keep the file. 
        // If force delete, then delete the file.
        
        $tipeKamar->delete();

        return redirect()->route('admin.tipe-kamar.index')->with('success', 'Tipe Kamar berhasil dihapus.');
    }
}
