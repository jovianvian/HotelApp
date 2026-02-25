<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kamar;
use App\Models\Reservasi;

class HousekeepingController extends Controller
{
    // index() method removed as dashboard logic is now in DashboardController

    public function updateStatus(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);
        
        $request->validate([
            'status_kebersihan' => 'required|in:BERSIH,KOTOR,PERBAIKAN'
        ]);

        $kamar->update([
            'status_kebersihan' => $request->status_kebersihan
        ]);

        return back()->with('success', 'Status kebersihan kamar ' . $kamar->nomor_kamar . ' berhasil diperbarui.');
    }
}
