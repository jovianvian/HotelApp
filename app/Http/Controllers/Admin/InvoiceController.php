<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Reservasi;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

use Illuminate\Support\Facades\Gate;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $q = $request->q;
        $status = $request->status;

        $query = Invoice::with(['reservasi.user'])->latest();

        // Security Check: Guests can only see their own invoices
        if ($user->hasRole('Tamu')) {
            $query->whereHas('reservasi', function($sub) use ($user) {
                $sub->where('user_id', $user->id);
            });
        }

        if ($q) {
            $query->where('nomor_invoice', 'like', "%$q%")
                  ->orWhereHas('reservasi', function($sub) use ($q) {
                      $sub->where('kode_booking', 'like', "%$q%")
                          ->orWhereHas('user', function($u) use ($q) {
                              $u->where('nama_lengkap', 'like', "%$q%");
                          });
                  });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $invoices = $query->paginate(15);

        return view('modules.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        // Security Check
        $user = auth()->user();
        if ($user->hasRole('Tamu')) {
            if ($invoice->reservasi->user_id !== $user->id) {
                return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses untuk melihat invoice ini.');
            }
        }

        $invoice->load(['reservasi.user', 'reservasi.reservasiKamars.kamar.tipeKamar', 'reservasi.transaksiLayanan']);
        return view('modules.invoices.show', compact('invoice'));
    }

    public function generate(Request $request, $reservasiId)
    {
        // Security Check: Only staff can generate invoices
        if (auth()->user()->hasRole('Tamu')) {
            return back()->with('error', 'Tamu tidak dapat membuat invoice secara manual. Silakan hubungi resepsionis.');
        }

        $reservasi = Reservasi::findOrFail($reservasiId);
        $modalParam = $request->has('modal') ? ['modal' => 1] : [];

        // Check if invoice already exists
        $existingInvoice = Invoice::where('reservasi_id', $reservasi->id)->first();
        if ($existingInvoice) {
            $existingUrl = route('admin.invoices.show', $existingInvoice->id);
            if ($request->has('modal')) {
                $existingUrl .= '?modal=1';
            }
            return redirect($existingUrl);
        }

        // Calculate Total
        // 1. Room Charges
        $roomTotal = $reservasi->reservasiKamars->sum(function($rk) {
            return $rk->harga_per_malam;
        });
        
        // Calculate nights
        $checkin = Carbon::parse($reservasi->tanggal_checkin);
        $checkout = Carbon::parse($reservasi->tanggal_checkout);
        $nights = $checkin->diffInDays($checkout);
        if ($nights < 1) $nights = 1;

        $roomGrandTotal = $roomTotal * $nights;

        // 2. Services (Layanan)
        $serviceTotal = $reservasi->transaksiLayanan ? $reservasi->transaksiLayanan->sum('subtotal') : 0;

        $grandTotal = $roomGrandTotal + $serviceTotal;

        // Create Invoice
        $invoice = Invoice::create([
            'reservasi_id' => $reservasi->id,
            'nomor_invoice' => 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
            'total_tagihan' => $grandTotal,
            'status' => $reservasi->status_bayar == 'LUNAS' ? 'PAID' : 'UNPAID',
            'issued_at' => now(),
        ]);

        $redirectUrl = route('admin.invoices.show', $invoice->id);
        if ($request->has('modal')) {
            $redirectUrl .= '?modal=1';
        }
        return redirect($redirectUrl)->with('success', 'Invoice berhasil dibuat.');
    }
    
    public function print(Invoice $invoice)
    {
        // Security Check
        $user = auth()->user();
        if ($user->hasRole('Tamu')) {
            if ($invoice->reservasi->user_id !== $user->id) {
                return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses untuk mencetak invoice ini.');
            }
        }

        $invoice->load(['reservasi.user', 'reservasi.reservasiKamars.kamar.tipeKamar', 'reservasi.transaksiLayanan']);
        return view('modules.invoices.print', compact('invoice'));
    }
}
