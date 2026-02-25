<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('kode_booking', 20)->unique();
            $table->date('tanggal_checkin');
            $table->date('tanggal_checkout');
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->enum('status_bayar', ['BELUM_BAYAR', 'DP', 'LUNAS', 'REFUND'])->default('BELUM_BAYAR');
            $table->enum('status_reservasi', ['PENDING', 'DISETUJUI', 'DIBATALKAN', 'CHECKIN', 'CHECKOUT'])->default('PENDING');
            $table->timestamps();
        });

        Schema::create('reservasi_kamar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservasi_id')->constrained('reservasi')->onDelete('cascade');
            $table->foreignId('kamar_id')->constrained('kamar')->onDelete('cascade');
            $table->decimal('harga_per_malam', 12, 2);
            $table->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservasi_id')->constrained('reservasi')->onDelete('cascade');
            $table->enum('metode', ['TRANSFER', 'CASH', 'E-WALLET']);
            $table->decimal('jumlah', 12, 2);
            $table->enum('status', ['BELUM_BAYAR', 'LUNAS', 'GAGAL'])->default('BELUM_BAYAR');
            $table->timestamp('tanggal_bayar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('reservasi_kamar');
        Schema::dropIfExists('reservasi');
    }
};
