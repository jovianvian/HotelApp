<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update Reservasi Table
        Schema::table('reservasi', function (Blueprint $table) {
            // Drop old enum columns if necessary or just modify them
            // Since altering enums is tricky in some DBs, we'll redefine them using raw SQL or change method
            // Ideally we should use string for flexibility, but sticking to enum requires raw statement
            
            // We will drop the old enum and re-add it with new values to be safe and clean
            // Or change to string to support more statuses easily
            $table->string('status_reservasi')->default('MENUNGGU_PEMBAYARAN')->change();
            $table->string('status_bayar')->default('BELUM_BAYAR')->change();
        });

        // 2. Update Pembayaran Table
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->string('status')->default('MENUNGGU_VERIFIKASI')->change();
            $table->string('bukti_bayar')->nullable()->after('jumlah'); // Add proof of payment
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            // Revert back to enum or old string defaults
            // This is just a basic revert, might need specific enum values if rolling back strictly
            $table->enum('status_reservasi', ['PENDING', 'DISETUJUI', 'DIBATALKAN', 'CHECKIN', 'CHECKOUT'])->default('PENDING')->change();
            $table->enum('status_bayar', ['BELUM_BAYAR', 'DP', 'LUNAS', 'REFUND'])->default('BELUM_BAYAR')->change();
        });

        Schema::table('pembayaran', function (Blueprint $table) {
            $table->enum('status', ['BELUM_BAYAR', 'LUNAS', 'GAGAL'])->default('BELUM_BAYAR')->change();
            $table->dropColumn('bukti_bayar');
        });
    }
};
