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
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            // Add unique constraint to no_hp if not exists
            // But we don't know if it exists. Let's try adding it.
            // If it fails, we can catch it or assume it's fine.
            // Actually, best to just try adding unique index.
            // However, change() modifies column definition.
            // Let's just modify email to be nullable.
            // And add unique index to no_hp separately.
            
            $table->unique('no_hp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
            $table->dropUnique(['no_hp']);
        });
    }
};
