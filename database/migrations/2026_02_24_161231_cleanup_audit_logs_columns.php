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
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropColumn(['nama_tabel', 'id_record', 'data_lama', 'data_baru', 'aksi']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->string('nama_tabel')->nullable(); // Made nullable to avoid issues
            $table->unsignedBigInteger('id_record')->nullable();
            $table->text('aksi')->nullable();
            $table->json('data_lama')->nullable();
            $table->json('data_baru')->nullable();
        });
    }
};
