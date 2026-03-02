<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FasilitasController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;
        $query = Fasilitas::latest();

        if ($q) {
            $query->where('nama_fasilitas', 'like', "%$q%")
                  ->orWhere('deskripsi', 'like', "%$q%");
        }

        $fasilitas = $query->paginate(10);
        
        $deletedFasilitas = Fasilitas::onlyTrashed()->latest()->get();
        $historyFasilitas = AuditLog::where('table_name', 'fasilitas')->with('user')->latest()->get();

        if ($request->ajax()) {
            return view('modules.fasilitas.table', compact('fasilitas'));
        }

        return view('modules.fasilitas.index', compact('fasilitas', 'deletedFasilitas', 'historyFasilitas'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->can('facility.create')) abort(403, 'Akses ditolak.');

        $validated = $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        Fasilitas::create($validated);

        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function update(Request $request, Fasilitas $fasilitas)
    {
        if (!Auth::user()->can('facility.edit')) abort(403, 'Akses ditolak.');

        $validated = $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $fasilitas->update($validated);

        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilitas)
    {
        if (!Auth::user()->can('facility.delete')) abort(403, 'Akses ditolak.');
        $fasilitas->delete();

        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
