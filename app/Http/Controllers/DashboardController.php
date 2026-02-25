<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Kamar;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $data = [];

        // 1. Guest Data
        if ($user->hasRole('Tamu')) {
             $data['activeReservations'] = Reservasi::where('user_id', $user->id)
                ->whereIn('status_reservasi', ['PENDING', 'DISETUJUI', 'CHECKIN'])
                ->get();
             return view('dashboard.index', $data);
        }

        // 2. Operational Data (Aggregated based on permissions)
        
        // Resepsionis & Manager Stats (Tamu Check-in/Check-out Hari Ini, Kamar Tersedia/Terisi)
        if ($user->can('reservation.checkin') || $user->hasRole('Resepsionis') || $user->hasRole('Manager')) {
            $data['checkInTodayCount'] = Reservasi::whereDate('tanggal_checkin', now())
                ->where('status_reservasi', 'DISETUJUI')
                ->count();
            
            $data['checkOutTodayCount'] = Reservasi::whereDate('tanggal_checkout', now())
                ->where('status_reservasi', 'CHECKIN')
                ->count();

            $data['availableRoomsCount'] = Kamar::where('status', 'TERSEDIA')->count();
            $data['occupiedRoomsCount'] = Kamar::where('status', 'DITEMPATI')->count();
            $data['pendingReservationsCount'] = Reservasi::where('status_reservasi', 'PENDING')->count();

            $data['arrivals'] = Reservasi::with(['user', 'reservasiKamars.kamar.tipeKamar'])
                ->whereDate('tanggal_checkin', now())
                ->where('status_reservasi', 'DISETUJUI')
                ->orderBy('created_at', 'desc')
                ->get();
        }

        // Housekeeping Stats
        if ($user->can('room.update_status') || $user->hasRole('Housekeeping')) {
             $data['dirtyRoomsCount'] = Kamar::where('status_kebersihan', 'KOTOR')->count();
             $data['cleaningInProgressCount'] = Kamar::where('status_kebersihan', 'DIBERSIHKAN')->count();
             $data['readyRoomsCount'] = Kamar::where('status_kebersihan', 'BERSIH')->where('status', 'TERSEDIA')->count();
             
             $data['checkoutTodayCount'] = Reservasi::where('status_reservasi', 'CHECKIN')
                ->whereDate('tanggal_checkout', now())
                ->count();
             $data['rooms'] = Kamar::with('tipeKamar')
                ->orderBy('lantai')
                ->orderBy('nomor_kamar')
                ->get();
        }

        // Finance Stats
        if ($user->can('payment.view') || $user->hasRole('Keuangan')) {
             $data['incomeToday'] = Pembayaran::whereDate('created_at', now())
                ->where('status', 'LUNAS')
                ->sum('jumlah');
             
             $data['incomeThisMonth'] = Pembayaran::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->where('status', 'LUNAS')
                ->sum('jumlah');

            $data['transactionCount'] = Pembayaran::whereDate('created_at', now())
                ->where('status', 'LUNAS')
                ->count();
            
            $data['pendingVerificationCount'] = Pembayaran::where('status', 'MENUNGGU_VERIFIKASI')->count();

            $data['recentTransactions'] = Pembayaran::with(['reservasi.user'])
                ->latest()
                ->take(10)
                ->get();
                
            $data['pendingPayments'] = Reservasi::where('status_bayar', '!=', 'LUNAS')
                ->where('status_reservasi', '!=', 'DIBATALKAN')
                ->with('user')
                ->latest()
                ->take(10)
                ->get();

            // Pemasukan 7 hari terakhir
            $last7Days = collect(range(6, 0))->map(function($i) {
                return now()->subDays($i)->format('Y-m-d');
            });
            $income7Days = Pembayaran::where('status', 'LUNAS')
                ->where('created_at', '>=', now()->subDays(6)->startOfDay())
                ->selectRaw('DATE(created_at) as date, SUM(jumlah) as total')
                ->groupBy('date')
                ->pluck('total', 'date');
            
            $data['income7DaysData'] = $last7Days->map(fn($date) => $income7Days[$date] ?? 0)->toArray();
            $data['income7DaysLabels'] = $last7Days->map(fn($date) => date('d M', strtotime($date)))->toArray();
        }

        // Manager & Owner Stats (High Level)
        if ($user->can('report.view') || $user->hasRole('Manager') || $user->hasRole('Owner')) {
            $data['totalReservasi'] = Reservasi::count();
            $data['kamarTersedia'] = Kamar::where('status', 'TERSEDIA')->count();
            $data['totalPendapatan'] = Reservasi::where('status_bayar', 'LUNAS')->sum('total_harga');
            $data['totalUser'] = User::count();
            
            $totalKamar = Kamar::count();
            $occupiedKamar = Kamar::where('status', 'DITEMPATI')->count();
            $data['occupancyRate'] = $totalKamar > 0 ? round(($occupiedKamar / $totalKamar) * 100, 1) : 0;

            // Growth compared to last month
            $revenueThisMonth = Reservasi::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->where('status_bayar', 'LUNAS')->sum('total_harga');
            $revenueLastMonth = Reservasi::whereMonth('created_at', now()->subMonth()->month)->whereYear('created_at', now()->subMonth()->year)->where('status_bayar', 'LUNAS')->sum('total_harga');
            $data['revenueGrowth'] = $revenueLastMonth > 0 ? round((($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100, 1) : 100;

            // Top Revenue Source (Dummy or simplified)
            $data['topRevenueSource'] = [
                ['label' => 'Website', 'value' => 65],
                ['label' => 'OTA', 'value' => 25],
                ['label' => 'Walk-in', 'value' => 10],
            ];
            
            // --- CHARTS DATA ---
            $hours = collect(range(0, 23));
            $today = now()->startOfDay();
            $yesterday = now()->subDay()->startOfDay();

            // 1. Penjualan Hari Ini
            $salesToday = Reservasi::selectRaw('HOUR(created_at) as hour, COUNT(*) as count')
                ->whereDate('created_at', $today)
                ->groupBy('hour')
                ->pluck('count', 'hour');
            $data['dailySalesData'] = $hours->map(fn($h) => $salesToday[$h] ?? 0)->toArray();

            // 2. Pendapatan Hari Ini
            $revenueToday = Reservasi::selectRaw('HOUR(created_at) as hour, SUM(total_harga) as total')
                ->whereDate('created_at', $today)
                ->where('status_bayar', 'LUNAS')
                ->groupBy('hour')
                ->pluck('total', 'hour');
            $data['dailyRevenueData'] = $hours->map(fn($h) => $revenueToday[$h] ?? 0)->toArray();

            // 3. Pendapatan Kemarin
            $revenueYesterday = Reservasi::selectRaw('HOUR(created_at) as hour, SUM(total_harga) as total')
                ->whereDate('created_at', $yesterday)
                ->where('status_bayar', 'LUNAS')
                ->groupBy('hour')
                ->pluck('total', 'hour');
            $data['dailyRevenueYesterdayData'] = $hours->map(fn($h) => $revenueYesterday[$h] ?? 0)->toArray();
            $data['dailyHours'] = $hours->map(fn($h) => sprintf('%02d:00', $h))->toArray();

            // --- MONTHLY CHARTS ---
            $startOfMonth = now()->startOfMonth();
            $endOfMonth = now()->endOfMonth();
            $daysInMonth = range(1, now()->daysInMonth);
            
            $startOfLastMonth = now()->subMonth()->startOfMonth();
            $endOfLastMonth = now()->subMonth()->endOfMonth();

            // 1. Penjualan Bulan Ini
            $salesMonth = Reservasi::selectRaw('DAY(created_at) as day, COUNT(*) as count')
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->groupBy('day')
                ->pluck('count', 'day');
            $data['monthlySalesData'] = collect($daysInMonth)->map(fn($d) => $salesMonth[$d] ?? 0)->toArray();

            // 2. Pendapatan Bulan Ini
            $revenueMonth = Reservasi::selectRaw('DAY(created_at) as day, SUM(total_harga) as total')
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->where('status_bayar', 'LUNAS')
                ->groupBy('day')
                ->pluck('total', 'day');
            $data['monthlyRevenueData'] = collect($daysInMonth)->map(fn($d) => $revenueMonth[$d] ?? 0)->toArray();

            // 3. Pendapatan Bulan Kemarin
            $revenueLastMonth = Reservasi::selectRaw('DAY(created_at) as day, SUM(total_harga) as total')
                ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
                ->where('status_bayar', 'LUNAS')
                ->groupBy('day')
                ->pluck('total', 'day');
            $data['monthlyRevenueLastMonthData'] = collect($daysInMonth)->map(fn($d) => $revenueLastMonth[$d] ?? 0)->toArray();
            $data['monthDays'] = collect($daysInMonth)->map(fn($d) => (string)$d)->toArray();
        }
        
        // Operational Stats (Global)
        if ($user->can('room.view') || $user->can('reservation.view')) {
             $data['opKamarTersedia'] = Kamar::where('status', 'TERSEDIA')->count();
             $data['opKamarTerisi'] = Kamar::where('status', 'DITEMPATI')->count();
             $data['opMaintenance'] = Kamar::where('status', 'PERAWATAN')->count();
             
             $today = now()->startOfDay();
             $data['opCheckInToday'] = Reservasi::whereDate('tanggal_checkin', $today)
                ->whereIn('status_reservasi', ['DISETUJUI', 'CHECKIN'])
                ->count();
            
             $data['opCheckOutToday'] = Reservasi::whereDate('tanggal_checkout', $today)
                ->where('status_reservasi', 'CHECKIN')
                ->count();

             $data['recentBookings'] = Reservasi::with(['user', 'reservasiKamars.kamar.tipeKamar'])->latest()->take(5)->get();
        }

        return view('dashboard.index', $data);
    }
}
