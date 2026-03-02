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
        Schema::table('kamar', function (Blueprint $table) {
            // Drop old status
            $table->dropColumn('status');
            
            // Add new 2D status
            $table->enum('status_ketersediaan', ['AVAILABLE', 'OCCUPIED', 'OUT_OF_ORDER'])->default('AVAILABLE')->after('lantai');
            $table->enum('status_hk', ['DIRTY', 'CLEANING', 'CLEAN', 'INSPECTED'])->default('CLEAN')->after('status_ketersediaan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kamar', function (Blueprint $table) {
            $table->dropColumn(['status_ketersediaan', 'status_hk']);
            $table->enum('status', ['TERSEDIA', 'DIPESAN', 'DITEMPATI', 'PERAWATAN'])->default('TERSEDIA')->after('lantai');
        });
    }
};
