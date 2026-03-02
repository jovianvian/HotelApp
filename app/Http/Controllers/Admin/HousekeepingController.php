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
            'status_hk' => 'required|in:DIRTY,CLEANING,CLEAN,INSPECTED'
        ]);

        $statusHk = $request->status_hk;
        $updateData = ['status_hk' => $statusHk];

        // Track who cleaned it if it's set to clean or inspected
        if (in_array($statusHk, ['CLEAN', 'INSPECTED'])) {
            $updateData['terakhir_dibersihkan'] = now();
            $updateData['dibersihkan_oleh'] = \Illuminate\Support\Facades\Auth::id();
        }

        $kamar->update($updateData);

        return redirect()->back()->with('success', 'Status kebersihan kamar berhasil diperbarui.');
    }
}
