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
            $table->timestamp('terakhir_dibersihkan')->nullable();
            $table->foreignId('dibersihkan_oleh')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kamar', function (Blueprint $table) {
            $table->dropForeign(['dibersihkan_oleh']);
            $table->dropColumn(['terakhir_dibersihkan', 'dibersihkan_oleh']);
        });
    }
};
