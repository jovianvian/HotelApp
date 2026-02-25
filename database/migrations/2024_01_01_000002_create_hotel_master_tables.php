<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipe_kamar', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tipe', 100);
            $table->integer('kapasitas');
            $table->decimal('harga_dasar', 12, 2);
            $table->text('deskripsi')->nullable();
            $table->softDeletes();
            // Assuming no timestamps requested in SQL, but usually good to have.
            // SQL didn't specify timestamps for tipe_kamar, but Laravel usually adds them.
            // I'll add them for better management.
            $table->timestamps();
        });

        Schema::create('kamar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipe_kamar_id')->constrained('tipe_kamar')->onDelete('cascade');
            $table->string('nomor_kamar', 10)->unique();
            $table->integer('lantai');
            $table->enum('status', ['TERSEDIA', 'DIBOOKING', 'DITEMPATI', 'PERAWATAN'])->default('TERSEDIA');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_fasilitas', 100);
            $table->timestamps();
        });

        Schema::create('tipe_kamar_fasilitas', function (Blueprint $table) {
            $table->foreignId('tipe_kamar_id')->constrained('tipe_kamar')->onDelete('cascade');
            $table->foreignId('fasilitas_id')->constrained('fasilitas')->onDelete('cascade');
            $table->primary(['tipe_kamar_id', 'fasilitas_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipe_kamar_fasilitas');
        Schema::dropIfExists('fasilitas');
        Schema::dropIfExists('kamar');
        Schema::dropIfExists('tipe_kamar');
    }
};
