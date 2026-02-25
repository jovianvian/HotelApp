<?php

namespace App\Observers;

use App\Models\Pembayaran;
use App\Models\Journal;
use App\Models\JournalDetail;
use App\Models\Account;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PembayaranObserver
{
    /**
     * Handle the Pembayaran "created" event.
     */
    public function created(Pembayaran $pembayaran): void
    {
        $this->generateJournal($pembayaran);
    }

    /**
     * Handle the Pembayaran "updated" event.
     */
    public function updated(Pembayaran $pembayaran): void
    {
        // Only generate if status changed to LUNAS and journal doesn't exist yet
        if ($pembayaran->isDirty('status') && $pembayaran->status === 'LUNAS' && !$pembayaran->journal_id) {
            $this->generateJournal($pembayaran);
        }
    }

    /**
     * Logic to create double-entry journal automatically
     */
    protected function generateJournal(Pembayaran $pembayaran)
    {
        // Skip if not paid
        if ($pembayaran->status !== 'LUNAS') {
            return;
        }

        DB::transaction(function () use ($pembayaran) {
            // 1. Determine Accounts
            $debitAccountCode = '1001'; // Default: Kas Tunai
            if (in_array($pembayaran->metode, ['TRANSFER', 'E-WALLET', 'QRIS'])) {
                $debitAccountCode = '1002'; // Bank BCA
            }

            $creditAccountCode = '4001'; // Default: Pendapatan Kamar
            // Future improvement: check if payment is for Laundry/Service via Reservasi details

            $debitAccount = Account::where('kode_akun', $debitAccountCode)->first();
            $creditAccount = Account::where('kode_akun', $creditAccountCode)->first();

            if (!$debitAccount || !$creditAccount) {
                Log::error("Accounting Error: COA not found for Payment ID {$pembayaran->id}");
                return;
            }

            // 2. Create Journal Header
            $journal = Journal::create([
                'tanggal' => $pembayaran->tanggal_bayar ?? now(),
                'keterangan' => "Pembayaran Reservasi #{$pembayaran->reservasi->kode_booking} via {$pembayaran->metode}",
                'created_by' => auth()->id() ?? 1, // System or Admin
            ]);

            // 3. Create Journal Details (Double Entry)
            
            // DEBIT: Kas/Bank bertambah
            JournalDetail::create([
                'journal_id' => $journal->id,
                'account_id' => $debitAccount->id,
                'debit' => $pembayaran->jumlah,
                'kredit' => 0,
            ]);

            // KREDIT: Pendapatan bertambah
            JournalDetail::create([
                'journal_id' => $journal->id,
                'account_id' => $creditAccount->id,
                'debit' => 0,
                'kredit' => $pembayaran->jumlah,
            ]);

            // 4. Update Pembayaran with Journal ID
            // Use quiet update to prevent infinite loop if we listened to 'updated' without checks
            $pembayaran->journal_id = $journal->id;
            $pembayaran->saveQuietly();
        });
    }

    /**
     * Handle the Pembayaran "deleted" event.
     */
    public function deleted(Pembayaran $pembayaran): void
    {
        // Optional: Reverse Journal or Delete Journal?
        // Usually in accounting, we don't delete, we create a reversal journal.
        // For simplicity now, let's keep the journal or manually void it.
    }
}
