<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\OverrideLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OverrideController extends Controller
{
    /**
     * Managerial Override to force cancel a reservation
     */
    public function forceCancel(Request $request, Reservasi $reservasi)
    {
        if (!auth()->user()->hasRole(['Manager', 'Super Admin'])) {
            abort(403, 'Akses ditolak. Fitur khusus Manager.');
        }

        $request->validate([
            'reason' => 'required|string|min:5',
        ]);

        if (in_array($reservasi->status_reservasi, ['DIBATALKAN', 'CHECKOUT'])) {
            return back()->with('error', 'Reservasi ini tidak bisa di-Override karena sudah selesai/dibatalkan.');
        }

        // Enterprise Audit: Period Lock Check
        $period = \App\Models\FinancialPeriod::where('period_month', $reservasi->created_at->month)
                    ->where('period_year', $reservasi->created_at->year)
                    ->first();
        if ($period && $period->is_closed && !auth()->user()->hasRole('Super Admin')) {
            return back()->with('error', 'Tutup Buku: Tidak bisa melakukan Override untuk reservasi di periode yang sudah dikunci oleh Keuangan.');
        }

        DB::transaction(function () use ($reservasi, $request) {
            $totalBefore = $reservasi->total_harga;
            $impactAmount = -1 * $totalBefore; // Represents lost revenue or refunded value

            OverrideLog::create([
                'manager_id' => auth()->id(),
                'reservasi_id' => $reservasi->id,
                'action' => 'FORCE_CANCEL',
                'reason' => $request->reason,
                'total_before' => $totalBefore,
                'total_after' => 0,
                'impact_amount' => $impactAmount,
            ]);

            $reservasi->update([
                'status_reservasi' => 'DIBATALKAN',
                'refund_status' => $reservasi->status_bayar === 'LUNAS' ? 'REQUESTED' : 'NONE',
                'catatan_tamu' => $reservasi->catatan_tamu . "\n[MANAGER OVERRIDE]: Dibatalkan oleh Manager. Alasan: " . $request->reason,
            ]);
            
            // Note: Availability of kamar is handled dynamically by ReservasiController/Kamar logic
            // but for good measure, we could loop over reservasiKamars if needed. Our system calculates availability based on active CHECKIN/DISETUJUI states.
        });

        return back()->with('success', 'Manager Override: Reservasi berhasil dibatalkan dan dicatat dalam log audit keuangan.');
    }

    /**
     * Update Refund Status (Manager Workflow & Finance Workflow)
     */
    public function updateRefundStatus(Request $request, Reservasi $reservasi)
    {
        $request->validate([
            'refund_status' => 'required|in:APPROVED,PROCESSED,FAILED',
        ]);

        $newStatus = $request->refund_status;
        $user = auth()->user();

        // Rules of Segregation:
        // Manager/Owner can APPROVE
        // Finance can PROCESS
        if ($newStatus === 'APPROVED' && !$user->hasRole(['Manager', 'Owner'])) {
            abort(403, 'Hanya Manager/Owner yang dapat menyetujui Refund.');
        }

        if ($newStatus === 'PROCESSED' && !$user->hasRole(['Keuangan'])) {
            abort(403, 'Hanya Keuangan yang dapat memproses transfer bank pencairan Refund.');
        }

        // Validate state transitions
        if ($newStatus === 'APPROVED' && $reservasi->refund_status !== 'REQUESTED') {
            return back()->with('error', 'Refund hanya bisa di-Approve jika statusnya REQUESTED.');
        }
        if ($newStatus === 'PROCESSED' && $reservasi->refund_status !== 'APPROVED') {
            return back()->with('error', 'Refund hanya bisa di transfer (PROCESSED) jika sudah di-Approve Manager.');
        }

        // Enterprise Audit: Period Lock Check
        $period = \App\Models\FinancialPeriod::where('period_month', $reservasi->created_at->month)
                    ->where('period_year', $reservasi->created_at->year)
                    ->first();
        if ($period && $period->is_closed && $newStatus === 'PROCESSED' && !$user->hasRole('Super Admin')) {
            return back()->with('error', 'Tutup Buku: Tidak bisa memproses Refund untuk pencatatan keuangan yang sudah dikunci. Harap gunakan Jurnal Koreksi di bulan berjalan.');
        }

        $reservasi->update([
            'refund_status' => $newStatus,
            'catatan_tamu' => $reservasi->catatan_tamu . "\n[SISTEM]: Refund Status Update -> " . $newStatus . " by " . $user->nama_lengkap
        ]);

        return back()->with('success', 'Status Refund berhasil diubah menjadi ' . $newStatus);
    }
}
