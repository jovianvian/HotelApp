<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KamarController as PublicKamarController;
use App\Http\Controllers\InboxController;

// Admin Controllers
use App\Http\Controllers\Admin\KamarController as AdminKamarController;
use App\Http\Controllers\Admin\TipeKamarController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AccessControlController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\HousekeepingController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\SettingsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- PUBLIC ROUTES ---
Route::get('/', function () {
    return view('welcome');
});

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'registerPost']);

// Registration Verification
Route::get('/verification/notice', [AuthController::class, 'showVerificationNotice'])->name('verification.notice');
Route::post('/verification/verify', [AuthController::class, 'verifyRegistrationOtp'])->name('verification.verify_otp');
Route::get('/verification/verify-email/{token}', [AuthController::class, 'verifyEmailLink'])->name('verification.verify_email');
Route::post('/verification/resend', [AuthController::class, 'resendVerificationOtp'])->name('verification.resend');

// Password Reset
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPasswordHandler'])->name('password.update');
Route::get('/password/otp', [AuthController::class, 'showOtpForm'])->name('password.otp');
Route::post('/password/otp', [AuthController::class, 'verifyOtp'])->name('password.verify_otp');

    // Public Room Catalog (Guest View)
    Route::resource('kamar', PublicKamarController::class)->only(['index', 'show']);

// --- PROTECTED ROUTES ---
Route::middleware(['auth'])->group(function () {
    Route::get('/reservasi/{reservasi}/status-check', function(App\Models\Reservasi $reservasi) {
        return response()->json([
            'status_reservasi' => $reservasi->status_reservasi,
            'status_bayar' => $reservasi->status_bayar
        ]);
    });
    // Dashboard (Single Entry Point)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Reservasi (User & Admin Shared Logic)
    Route::patch('/reservasi/{reservasi}/status', [ReservasiController::class, 'updateStatus'])->name('reservasi.status.update');
    Route::resource('reservasi', ReservasiController::class);


    // Payment & Verification Routes
    Route::post('/reservasi/{reservasi}/upload-bukti', [ReservasiController::class, 'uploadBuktiBayar'])->name('reservasi.upload_bukti');
    Route::get('/admin/pembayaran/verifikasi', [ReservasiController::class, 'verifikasiPembayaranIndex'])->name('admin.pembayaran.verifikasi');
    Route::post('/admin/pembayaran/{pembayaran}/verify', [ReservasiController::class, 'verifyPembayaran'])->name('admin.pembayaran.verify');

    // Inbox & Notifications
    Route::get('/inbox', [InboxController::class, 'index'])->name('inbox.index');
    Route::get('/inbox/{id}/read', [InboxController::class, 'markAsRead'])->name('inbox.read');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Profile Password Change
    Route::post('/profile/password/request', [ProfileController::class, 'requestPasswordChange'])->name('profile.password.request');
    Route::get('/profile/password/verify', [ProfileController::class, 'showVerifyOtpForm'])->name('profile.password.verify');
    Route::post('/profile/password/verify', [ProfileController::class, 'verifyOtp'])->name('profile.password.check');
    Route::get('/profile/password/change', [ProfileController::class, 'showChangePasswordForm'])->name('profile.password.change');
    Route::put('/profile/password/update', [ProfileController::class, 'updatePassword'])->name('profile.password.update_final');

    // --- ROLE BASED ACCESS CONTROL ---

    // 1. Operational Management (Admin & Resepsionis)
    Route::middleware(['role:Super Admin,Admin,Resepsionis,Owner,Manager'])->group(function () {
        Route::get('/admin/reservasi-approval', function() {
            return redirect()->route('reservasi.index', ['status' => 'PENDING']);
        })->name('admin.reservasi.approval');

        // Master Data Kamar (Admin Side)
        // ['as' => 'admin'] prefixes routes with 'admin.' -> admin.kamar.index
        Route::resource('admin/kamar', AdminKamarController::class, ['as' => 'admin']);
        Route::resource('admin/tipe-kamar', TipeKamarController::class, ['as' => 'admin']);
        Route::resource('admin/fasilitas', FasilitasController::class, ['as' => 'admin']);
        
        // Guest Folio Routes
        Route::post('admin/reservasi/{reservasi}/guest-folio', [\App\Http\Controllers\Admin\GuestFolioController::class, 'store'])->name('admin.guest-folio.store');
        Route::delete('admin/guest-folio/{guestFolio}', [\App\Http\Controllers\Admin\GuestFolioController::class, 'destroy'])->name('admin.guest-folio.destroy');

        // Manager Override Route
        Route::post('admin/reservasi/{reservasi}/override/force-cancel', [\App\Http\Controllers\Admin\OverrideController::class, 'forceCancel'])->name('admin.override.forceCancel');
        
        // Refund Workflow Route
        Route::patch('admin/reservasi/{reservasi}/refund/update', [\App\Http\Controllers\Admin\OverrideController::class, 'updateRefundStatus'])->name('admin.refund.update');
    });

    // Invoices (Accessible by All Authenticated Users with Policy Checks)
    Route::get('admin/invoices/generate/{reservasiId}', [InvoiceController::class, 'generate'])->name('admin.invoices.generate');
    Route::get('admin/invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('admin.invoices.print');
    Route::resource('admin/invoices', InvoiceController::class, ['as' => 'admin'])->only(['index', 'show']);

    // 2. Housekeeping
    Route::middleware(['role:Super Admin,Housekeeping'])->group(function () {
        Route::patch('/housekeeping/kamar/{id}/status', [HousekeepingController::class, 'updateStatus'])->name('housekeeping.status.update');
    });

    // 3. System Management
    Route::middleware(['auth'])->group(function () {
        // User Management (Super Admin & Admin via Permission)
        Route::middleware(['can:user.view'])->group(function () {
            Route::resource('users', UserController::class);
            Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.resetPassword');
        });

        // Access Control (Super Admin Only)
        Route::middleware(['role:Super Admin'])->group(function () {
            Route::resource('admin/access-control', AccessControlController::class, ['as' => 'admin']);
            

            // Trash & History System
            Route::get('/trash', [HistoryController::class, 'trash'])->name('admin.trash');
            Route::get('/restore/{type}/{id}', [HistoryController::class, 'restore'])->name('admin.restore');
            Route::get('/force-delete/{type}/{id}', [HistoryController::class, 'forceDelete'])->name('admin.force-delete');
            Route::get('/revert/{id}', [HistoryController::class, 'revertEdit'])->name('admin.revert');
            Route::get('/history/{type}/{id}', [HistoryController::class, 'showHistory'])->name('admin.history');

            // App Settings (Super Admin Only)
            Route::get('/settings', [SettingsController::class, 'index'])->name('admin.settings.index');
            Route::put('/settings', [SettingsController::class, 'update'])->name('admin.settings.update');
        });

        // Shared High-Level Access (Super Admin, Owner, Manager, Keuangan)
        Route::middleware(['role:Super Admin,Owner,Manager,Keuangan'])->group(function () {
            // Financial Reports
            Route::prefix('admin/laporan')->name('admin.laporan.')->group(function () {
                Route::get('/', [LaporanController::class, 'index'])->name('index');
                Route::get('/jurnal', [LaporanController::class, 'jurnal'])->name('jurnal');
                Route::get('/buku-besar', [LaporanController::class, 'bukuBesar'])->name('buku_besar');
                Route::get('/laba-rugi', [LaporanController::class, 'labaRugi'])->name('laba_rugi');
                Route::post('/tutup-buku', [LaporanController::class, 'closePeriod'])->name('tutup_buku');
                Route::post('/buka-buku/{id}', [LaporanController::class, 'openPeriod'])->name('buka_buku');
            });
        });

        // Activity Logs (Available for monitoring by high-level roles)
        Route::middleware(['role:Super Admin,Owner,Admin,Admin Operasional'])->group(function () {
            Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('admin.activity_logs.index');
        });
    });
});

Route::get('/debug-image', function() {
    $p = App\Models\Pembayaran::latest()->first();
    if (!$p) return 'No payment found';
    
    $path = storage_path('app/public/' . $p->bukti_bayar);
    return [
        'db_path' => $p->bukti_bayar,
        'full_path' => $path,
        'exists' => file_exists($path),
        'url' => asset('storage/' . $p->bukti_bayar),
        'public_path' => public_path('storage/' . $p->bukti_bayar),
        'public_exists' => file_exists(public_path('storage/' . $p->bukti_bayar)),
    ];
});
