<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use App\Models\JournalDetail;
use App\Models\Account;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        // Summary for Dashboard
        $today = Carbon::today();
        
        $incomeToday = JournalDetail::whereHas('account', function($q) {
            $q->where('tipe', 'PENDAPATAN');
        })->whereHas('journal', function($q) use ($today) {
            $q->whereDate('tanggal', $today);
        })->sum('kredit');

        $expenseToday = JournalDetail::whereHas('account', function($q) {
            $q->where('tipe', 'BEBAN');
        })->whereHas('journal', function($q) use ($today) {
            $q->whereDate('tanggal', $today);
        })->sum('debit');

        return view('modules.laporan.index', compact('incomeToday', 'expenseToday'));
    }

    public function jurnal(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');

        $journals = Journal::with(['details.account', 'creator'])
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->latest('tanggal')
            ->get();

        return view('modules.laporan.jurnal', compact('journals', 'startDate', 'endDate'));
    }

    public function bukuBesar(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');
        $accountId = $request->account_id;

        $accounts = Account::orderBy('kode_akun')->get();
        $selectedAccount = null;
        $ledger = [];

        if ($accountId) {
            $selectedAccount = Account::find($accountId);
            $ledger = JournalDetail::where('account_id', $accountId)
                ->whereHas('journal', function($q) use ($startDate, $endDate) {
                    $q->whereBetween('tanggal', [$startDate, $endDate]);
                })
                ->with('journal')
                ->get()
                ->sortBy('journal.tanggal');
        }

        return view('modules.laporan.buku_besar', compact('accounts', 'selectedAccount', 'ledger', 'startDate', 'endDate'));
    }

    public function labaRugi(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');

        // 1. Get Revenues (Pendapatan) - Kredit Balance usually
        $revenues = Account::where('tipe', 'PENDAPATAN')
            ->withSum(['journalDetails as total_kredit' => function($q) use ($startDate, $endDate) {
                $q->whereHas('journal', function($j) use ($startDate, $endDate) {
                    $j->whereBetween('tanggal', [$startDate, $endDate]);
                });
            }], 'kredit')
            ->get();

        // 2. Get Expenses (Beban) - Debit Balance usually
        $expenses = Account::where('tipe', 'BEBAN')
            ->withSum(['journalDetails as total_debit' => function($q) use ($startDate, $endDate) {
                $q->whereHas('journal', function($j) use ($startDate, $endDate) {
                    $j->whereBetween('tanggal', [$startDate, $endDate]);
                });
            }], 'debit')
            ->get();

        $totalRevenue = $revenues->sum('total_kredit');
        $totalExpense = $expenses->sum('total_debit');
        $netIncome = $totalRevenue - $totalExpense;

        return view('modules.laporan.laba_rugi', compact('revenues', 'expenses', 'totalRevenue', 'totalExpense', 'netIncome', 'startDate', 'endDate'));
    }

    /**
     * Financial Period Close (Tutup Buku)
     */
    public function closePeriod(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer'
        ]);

        if (!auth()->user()->hasRole(['Keuangan', 'Super Admin'])) {
             abort(403, 'Hanya bagian Keuangan yang bisa melakukan Tutup Buku.');
        }

        $period = \App\Models\FinancialPeriod::firstOrCreate(
            ['period_month' => $request->month, 'period_year' => $request->year]
        );

        if ($period->is_closed) {
            return back()->with('error', 'Periode ' . $period->period_name . ' sudah ditutup sebelumnya.');
        }

        $period->update([
            'is_closed' => true,
            'closed_by' => auth()->id()
        ]);

        return back()->with('success', "Buku untuk bulan {$period->period_name} berhasil ditutup. Segala transaksi pada bulan ini kini bersifat Read-Only.");
    }

    /**
     * Financial Period Open (Buka Buku) - SUPER ADMIN ONLY
     */
    public function openPeriod(Request $request, $id)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
             abort(403, 'Akses ditolak. Hanya Super Admin yang bisa Membuka Buku yang sudah terkunci.');
        }

        $period = \App\Models\FinancialPeriod::findOrFail($id);
        
        $period->update([
            'is_closed' => false,
            'closed_by' => null
        ]);

        return back()->with('success', "OVERRIDE SUPER ADMIN: Buku laporan keuangan periode {$period->period_name} telah DIBUKA KEMBALI.");
    }
}
