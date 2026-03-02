<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\Reservasi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AutoCancelReservations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reservasi:auto-cancel';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Batalkan reservasi pending yang melebihi batas waktu expires_at';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Starting auto-cancel scanner...");

        $expiredReservations = Reservasi::whereIn('status_reservasi', ['PENDING', 'MENUNGGU_PEMBAYARAN'])
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        $count = 0;

        foreach ($expiredReservations as $reservasi) {
            DB::transaction(function () use ($reservasi, &$count) {
                // ROW-LEVEL LOCK to prevent overlapping with payment verification
                $lockedReservasi = Reservasi::where('id', $reservasi->id)->lockForUpdate()->first();

                // Double check status after lock just in case it was paid moments ago
                if (in_array($lockedReservasi->status_reservasi, ['PENDING', 'MENUNGGU_PEMBAYARAN'])) {
                    $lockedReservasi->update([
                        'status_reservasi' => 'DIBATALKAN',
                        'catatan_tamu' => $lockedReservasi->catatan_tamu . "\n[SISTEM]: Dibatalkan otomatis karena waktu pembayaran habis."
                    ]);

                    $count++;
                    Log::channel('single')->info("Reservasi {$lockedReservasi->kode_booking} dibatalkan otomatis.");
                }
            });
        }

        $this->info("Auto-cancel Selesai. {$count} reservasi dibatalkan.");
    }
}
