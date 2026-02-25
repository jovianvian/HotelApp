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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservasi_id')->constrained('reservasi')->onDelete('cascade');
            $table->string('nomor_invoice')->unique();
            $table->decimal('total_tagihan', 15, 2);
            $table->string('status')->default('UNPAID'); // UNPAID, PAID, CANCELLED
            $table->timestamp('issued_at')->nullable();
            $table->timestamps();
        });

        Schema::create('transaksi_layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservasi_id')->constrained('reservasi')->onDelete('cascade');
            $table->string('nama_layanan');
            $table->integer('jumlah')->default(1);
            $table->decimal('harga', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_layanan');
        Schema::dropIfExists('invoices');
    }
};
