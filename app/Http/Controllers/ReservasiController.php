<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Kamar;
use App\Models\ReservasiKamar;
use App\Models\Pembayaran;
use App\Models\AuditLog;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Notifications\PaymentVerifiedNotification;

class ReservasiController extends Controller
{
    /* ======================================================
     * INDEX
     * ====================================================== */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Reservasi::query();

        // Base query by role
        if ($user->hasRole('Tamu')) {
            $query->where('user_id', $user->id);
        }

        $query->with([
    'reservasiKamars.kamar.tipeKamar',
    'user',
    'pembayaran'
]);

        // Search
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($subQ) use ($search) {
                    $subQ->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhere('status_reservasi', 'like', "%{$search}%")
                ->orWhereHas('reservasiKamars.kamar', function ($subQ) use ($search) {
                    $subQ->where('nomor_kamar', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status_reservasi', $request->status);
        }

        $reservasis = $query->latest()->paginate(10);

        // Trash & History
        if ($user->hasRole('Tamu')) {
            $deletedReservasis = Reservasi::onlyTrashed()
                ->where('user_id', $user->id)
                ->with('user')
                ->latest()->get();

            $reservationIds = Reservasi::withTrashed()
                ->where('user_id', $user->id)
                ->pluck('id');

            $historyReservasis = AuditLog::where('table_name', 'reservasi')
                ->whereIn('record_id', $reservationIds)
                ->with('user')
                ->latest()->get();
        } else {
            $deletedReservasis = Reservasi::onlyTrashed()
                ->with('user')->latest()->get();

            $historyReservasis = AuditLog::where('table_name', 'reservasi')
                ->with('user')->latest()->get();
        }

        $availableKamars = Kamar::where('status_ketersediaan', 'AVAILABLE')
            ->with('tipeKamar')->get();

        $allKamars = Kamar::with('tipeKamar')->get();

        if ($request->ajax()) {
            return view('modules.reservasi.table', compact('reservasis', 'availableKamars', 'allKamars', 'deletedReservasis', 'historyReservasis'))->render();
        }

        return view('modules.reservasi.index', compact(
            'reservasis',
            'availableKamars',
            'allKamars',
            'deletedReservasis',
            'historyReservasis'
        ));
    }

    /* ======================================================
     * UPLOAD BUKTI BAYAR
     * ====================================================== */
    public function uploadBuktiBayar(Request $request, Reservasi $reservasi)
{
    $request->validate([
        'bukti_bayar' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
    ]);

    // Check if there is already a payment that is not rejected
    if ($reservasi->pembayaran()->whereIn('status', ['MENUNGGU_VERIFIKASI', 'LUNAS'])->exists()) {
        return back()->with('error', 'Bukti bayar sudah diupload dan sedang diproses. Harap tunggu verifikasi.');
    }

    $path = $request->file('bukti_bayar')->store('bukti_bayar', 'public');

    // HAPUS YANG LAMA DULU (AMAN)
    $reservasi->pembayaran()->delete();

    // BUAT BARU
    $reservasi->pembayaran()->create([
        'jumlah' => $reservasi->total_harga,
        'metode' => 'TRANSFER',
        'status' => 'MENUNGGU_VERIFIKASI',
        'bukti_bayar' => $path,
        'tanggal_bayar' => now()
    ]);

    $reservasi->update([
        'status_bayar' => 'MENUNGGU_VERIFIKASI'
    ]);

    return back()->with('success', 'Bukti pembayaran berhasil diupload.');
}

    /* ======================================================
     * VERIFIKASI PEMBAYARAN
     * ====================================================== */
    public function verifikasiPembayaranIndex()
    {
        if (!Auth::user()->can('payment.verify')) {
            abort(403);
        }

        $pendingPayments = Pembayaran::where('status', 'MENUNGGU_VERIFIKASI')
            ->with(['reservasi.user'])
            ->latest()
            ->paginate(10);

        return view('modules.pembayaran.verifikasi', compact('pendingPayments'));
    }

    public function verifyPembayaran(Request $request, Pembayaran $pembayaran)
    {
        if (!Auth::user()->can('payment.verify')) {
            abort(403);
        }

        $action = $request->input('action');

        if ($action === 'approve') {
            $pembayaran->update(['status' => 'LUNAS']);
            
            // Update Reservation
            $pembayaran->reservasi->update([
                'status_bayar' => 'LUNAS',
                'status_reservasi' => 'DISETUJUI' // Auto approve reservation after payment
            ]);

            // Update Invoice
            $pembayaran->reservasi->invoices()->update(['status' => 'PAID']);

            // Journal will be auto-created by Observer when status becomes LUNAS

            // Send Notification to User
            $pembayaran->reservasi->user->notify(new PaymentVerifiedNotification($pembayaran->reservasi));

            return back()->with('success', 'Pembayaran diverifikasi dan diterima.');
        } 
        
        if ($action === 'reject') {
            $pembayaran->update(['status' => 'DITOLAK']);
             // Revert reservation status to waiting payment so user can upload again
            $pembayaran->reservasi->update(['status_bayar' => 'BELUM_BAYAR']);
            
            return back()->with('success', 'Pembayaran ditolak. Tamu harus upload ulang.');
        }

        return back()->with('error', 'Aksi tidak valid.');
    }

    /* ======================================================
     * STORE (BOOKING)
     * ====================================================== */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->can('reservation.create') && !$user->hasRole('Tamu')) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk membuat reservasi.');
        }

        $validated = $request->validate([
            'tanggal_checkin' => 'required|date|after_or_equal:today',
            'tanggal_checkout' => 'required|date|after:tanggal_checkin',
            'kamar_id' => 'required|exists:kamar,id',
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {
            // Reservation Lock Logic: Check for overlapping bookings inside transaction
            $overlapping = Reservasi::whereHas('reservasiKamars', function ($q) use ($validated) {
                $q->where('kamar_id', $validated['kamar_id']);
            })
            ->whereNotIn('status_reservasi', ['DIBATALKAN', 'TIDAK_HADIR'])
            ->where(function ($query) use ($validated) {
                $query->where('tanggal_checkin', '<', $validated['tanggal_checkout'])
                      ->where('tanggal_checkout', '>', $validated['tanggal_checkin']);
            })
            ->lockForUpdate() // concurrency guard active
            ->exists();

            if ($overlapping) {
                return back()->with('error', 'Kamar sudah dipesan pada tanggal tersebut. Silakan pilih tanggal atau kamar lain.')->withInput();
            }

            $kamar = Kamar::with('tipeKamar')->findOrFail($validated['kamar_id']);

            $days = max(1, Carbon::parse($validated['tanggal_checkin'])
                ->diffInDays(Carbon::parse($validated['tanggal_checkout'])));

            $totalHarga = $kamar->tipeKamar->harga_dasar * $days;

            $reservasi = Reservasi::create([
                'user_id' => Auth::id(),
                'kode_booking' => 'BK-' . strtoupper(Str::random(8)),
                'tanggal_checkin' => $validated['tanggal_checkin'],
                'tanggal_checkout' => $validated['tanggal_checkout'],
                'status_reservasi' => 'MENUNGGU_PEMBAYARAN',
                'total_harga' => $totalHarga,
                'status_bayar' => 'BELUM_BAYAR'
            ]);

            $reservasi->reservasiKamars()->create([
                'kamar_id' => $kamar->id,
                'harga_per_malam' => $kamar->tipeKamar->harga_dasar,
            ]);

            Invoice::create([
                'reservasi_id' => $reservasi->id,
                'nomor_invoice' => 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
                'total_tagihan' => $totalHarga,
                'status' => 'UNPAID',
                'issued_at' => now(),
            ]);

            return redirect()->route('reservasi.index')
                ->with('success', 'Reservasi berhasil dibuat. Silakan lakukan pembayaran.');
        });
    }

    /* ======================================================
     * UPDATE STATUS (CHECKIN / CHECKOUT / CANCEL)
     * ====================================================== */
    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        $action = $request->input('action');
        $user = Auth::user();

        // Security: Policy-like checks
        if ($action === 'checkin') {
            if (!$user->can('reservation.checkin')) {
                abort(403, 'Anda tidak memiliki hak akses untuk check-in.');
            }

            if ($reservasi->status_bayar !== 'LUNAS' ||
                $reservasi->status_reservasi !== 'DISETUJUI') {
                return back()->with('error', 'Check-in gagal. Pastikan sudah LUNAS & DISETUJUI.');
            }

            $reservasi->update(['status_reservasi' => 'CHECKIN']);

            foreach ($reservasi->reservasiKamars as $rk) {
                // Front Office Validation Mutlak: Kamar harus AVAILABLE dan CLEAN/INSPECTED
                $kamar = $rk->kamar;
                if ($kamar->status_ketersediaan !== 'AVAILABLE') {
                    return back()->with('error', 'Kamar '.$kamar->nomor_kamar.' tidak tersedia untuk check-in.');
                }
                if (!in_array($kamar->status_hk, ['CLEAN', 'INSPECTED'])) {
                    return back()->with('error', 'Kamar '.$kamar->nomor_kamar.' belum bersih ('.$kamar->status_hk.'). Hubungi Housekeeping.');
                }
                $kamar->update(['status_ketersediaan' => 'OCCUPIED']);
            }

            return back()->with('success', 'Check-in berhasil.');
        }

        if ($action === 'checkout') {
            if (!$user->can('reservation.checkout')) {
                abort(403, 'Anda tidak memiliki hak akses untuk check-out.');
            }

            $reservasi->update(['status_reservasi' => 'CHECKOUT']);

            foreach ($reservasi->reservasiKamars as $rk) {
                $rk->kamar->update([
                    'status_ketersediaan' => 'AVAILABLE',
                    'status_hk' => 'DIRTY'
                ]);
            }

            return back()->with('success', 'Check-out berhasil.');
        }

        if ($action === 'cancel') {
            // Guest can cancel their own pending reservation
            if ($user->hasRole('Tamu')) {
                if ($reservasi->user_id !== $user->id) {
                    abort(403, 'Anda hanya dapat membatalkan reservasi milik sendiri.');
                }
                if ($reservasi->status_reservasi !== 'MENUNGGU_PEMBAYARAN' && $reservasi->status_reservasi !== 'PENDING') {
                    return back()->with('error', 'Reservasi yang sudah diproses tidak dapat dibatalkan.');
                }
                if (!in_array($reservasi->status_bayar, ['BELUM_BAYAR', 'DITOLAK'])) {
                    return back()->with('error', 'Tidak dapat membatalkan: Anda sudah mengunggah bukti pembayaran. Silakan hubungi Resepsionis.');
                }
            } else {
                // Staff needs permission to cancel
                if (!$user->can('reservation.delete')) {
                    abort(403, 'Anda tidak memiliki hak akses untuk membatalkan reservasi.');
                }
            }

            $reservasi->update(['status_reservasi' => 'DIBATALKAN']);
            return back()->with('success', 'Reservasi dibatalkan.');
        }

        return back()->with('error', 'Aksi tidak valid.');
    }

    /* ======================================================
     * SHOW
     * ====================================================== */
    public function show(Reservasi $reservasi)
    {
        // Security: Guest can only view their own reservation
        if (Auth::user()->hasRole('Tamu') && $reservasi->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat reservasi ini.');
        }

        return view('modules.reservasi.show', compact('reservasi'));
    }

    /* ======================================================
     * UPDATE
     * ====================================================== */
    public function update(Request $request, Reservasi $reservasi)
    {
        // Security: Only authorized staff can update reservation details directly
        if (!Auth::user()->can('reservation.edit')) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah data reservasi.');
        }

        $validated = $request->validate([
            'tanggal_checkin' => 'required|date',
            'tanggal_checkout' => 'required|date|after:tanggal_checkin',
            'status_reservasi' => 'required|string'
        ]);

        $reservasi->update($validated);

        return redirect()->route('reservasi.index')
            ->with('success', 'Reservasi berhasil diperbarui.');
    }

    /* ======================================================
     * DESTROY
     * ====================================================== */
    public function destroy(Reservasi $reservasi)
    {
        // Security: Only authorized staff can delete (soft delete) reservations
        if (!Auth::user()->can('reservation.delete')) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus reservasi.');
        }

        $reservasi->update(['deleted_by' => Auth::id()]);
        $reservasi->delete();

        return redirect()->route('reservasi.index')
            ->with('success', 'Reservasi berhasil dihapus.');
    }
}