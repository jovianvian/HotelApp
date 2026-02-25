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
        // 1. Chart of Accounts
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('kode_akun', 20)->unique();
            $table->string('nama_akun', 100);
            $table->enum('tipe', ['ASET', 'KEWAJIBAN', 'EKUITAS', 'PENDAPATAN', 'BEBAN']);
            $table->timestamps();
        });

        // 2. Journals (Header)
        Schema::create('journals', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 3. Journal Details (Lines)
        Schema::create('journal_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_id')->constrained('journals')->onDelete('cascade');
            $table->foreignId('account_id')->constrained('accounts'); // No cascade delete, keep history
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('kredit', 15, 2)->default(0);
            $table->timestamps(); // Optional, but good for tracking
        });

        // 4. Layanan Master Data
        Schema::create('layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan', 100);
            $table->decimal('harga', 15, 2);
            $table->timestamps();
        });

        // 5. Update Transaksi Layanan (Add layanan_id)
        Schema::table('transaksi_layanan', function (Blueprint $table) {
            $table->foreignId('layanan_id')->nullable()->after('reservasi_id')->constrained('layanan')->nullOnDelete();
        });

        // 6. Update Pembayaran (Add journal_id)
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->foreignId('journal_id')->nullable()->after('status')->constrained('journals')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropForeign(['journal_id']);
            $table->dropColumn('journal_id');
        });

        Schema::table('transaksi_layanan', function (Blueprint $table) {
            $table->dropForeign(['layanan_id']);
            $table->dropColumn('layanan_id');
        });

        Schema::dropIfExists('layanan');
        Schema::dropIfExists('journal_details');
        Schema::dropIfExists('journals');
        Schema::dropIfExists('accounts');
    }
};
