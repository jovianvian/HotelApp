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
        Schema::create('override_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->unsignedBigInteger('reservasi_id');
            $table->string('action'); // e.g., 'FORCE_CANCEL', 'APPLY_DISCOUNT'
            $table->text('reason'); // Wajib
            $table->decimal('total_before', 15, 2)->default(0);
            $table->decimal('total_after', 15, 2)->default(0);
            $table->decimal('impact_amount', 15, 2)->default(0); // Selisih
            
            $table->timestamps();

            $table->foreign('manager_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('reservasi_id')->references('id')->on('reservasi')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('override_logs');
    }
};
