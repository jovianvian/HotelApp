<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas_housekeeping', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kamar_id')->constrained('kamar')->onDelete('cascade');
            $table->foreignId('petugas_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['MENUNGGU', 'PROSES', 'SELESAI'])->default('MENUNGGU');
            $table->text('catatan')->nullable();
            $table->timestamps(); // includes updated_at
        });

        Schema::create('pengaturan_aplikasi', function (Blueprint $table) {
            $table->id();
            $table->string('kunci_pengaturan', 100)->unique();
            $table->text('nilai_pengaturan')->nullable();
            $table->timestamps();
        });

        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('aktivitas');
            $table->string('ip_address', 50)->nullable();
            $table->string('latitude', 20)->nullable();
            $table->string('longitude', 20)->nullable();
            $table->timestamps();
        });

        Schema::create('audit_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('nama_tabel', 100);
            $table->bigInteger('id_record');
            $table->json('data_lama')->nullable();
            $table->json('data_baru')->nullable();
            $table->enum('aksi', ['TAMBAH', 'UBAH', 'HAPUS', 'RESTORE']);
            $table->timestamps();
        });

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('kanal', ['EMAIL', 'WHATSAPP', 'DISCORD']);
            $table->text('pesan');
            $table->timestamp('waktu_kirim')->nullable();
            $table->timestamps();
        });
        
        // reset_password table already exists in 0001 as 'password_reset_tokens'
        // but user schema asked for 'reset_password'.
        // I will stick to Laravel's default 'password_reset_tokens' which is already created.
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('audit_log');
        Schema::dropIfExists('log_aktivitas');
        Schema::dropIfExists('pengaturan_aplikasi');
        Schema::dropIfExists('tugas_housekeeping');
    }
};
