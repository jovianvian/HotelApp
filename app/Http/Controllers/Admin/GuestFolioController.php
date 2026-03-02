<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GuestFolioController extends Controller
{
    /**
     * Store a newly created Guest Folio (Tagihan Tambahan) in storage.
     */
    public function store(Request $request, \App\Models\Reservasi $reservasi)
    {
        // Security: Check if FO or Manager
        if (!auth()->user()->hasRole('Front Office') && !auth()->user()->hasRole('Manager') && !auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Akses tidak diizinkan. Hanya FO atau Manager yang dapat menambahkan tagihan.');
        }

        // Validate state: Only allow adding folio if reservation is CHECKIN (active guest)
        if ($reservasi->status_reservasi !== 'CHECKIN') {
            return back()->with('error', 'Tagihan tambahan hanya bisa dimasukkan saat tamu sedang Check-In (aktif).');
        }

        $validated = $request->validate([
            'keterangan' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'required|numeric|min:0',
        ]);

        $total = $validated['jumlah'] * $validated['harga_satuan'];

        \Illuminate\Support\Facades\DB::transaction(function () use ($reservasi, $validated, $total) {
            $reservasi->guestFolios()->create([
                'keterangan' => $validated['keterangan'],
                'jumlah' => $validated['jumlah'],
                'harga_satuan' => $validated['harga_satuan'],
                'total' => $total,
                'status' => 'OPEN',
                'created_by' => auth()->id(),
            ]);

            // Tambahkan nominal ke grand total
            $reservasi->increment('total_harga', $total);
            
            // Jika status reservasi tadinya LUNAS, dia jadi BELUM LUNAS karena ada tagihan baru
            if ($reservasi->status_bayar === 'LUNAS') {
                 $reservasi->update(['status_bayar' => 'BELUM_BAYAR']);
            }
        });

        return back()->with('success', 'Tagihan tambahan (' . $validated['keterangan'] . ') berhasil ditambahkan ke Guest Folio. Status pembayaran berubah jika tadinya LUNAS.');
    }

    /**
     * Void a Guest Folio item.
     */
    public function destroy(\App\Models\GuestFolio $guestFolio)
    {
        // Security: Check if FO or Manager
        if (!auth()->user()->hasRole('Front Office') && !auth()->user()->hasRole('Manager') && !auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $reservasi = $guestFolio->reservasi;
        if ($reservasi->status_reservasi !== 'CHECKIN') {
             return back()->with('error', 'Folio hanya bisa dibatalkan saat reservasi masih aktif (Check-In).');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($guestFolio, $reservasi) {
            // Instead of hard deleting, we void it based on PMS standards
            $guestFolio->update(['status' => 'VOID']);

            // Kurangi nominal dari grand total
            $reservasi->decrement('total_harga', $guestFolio->total);
        });

        return back()->with('success', 'Tagihan tambahan berhasil di-Void dan total tagihan disesuaikan.');
    }
}
