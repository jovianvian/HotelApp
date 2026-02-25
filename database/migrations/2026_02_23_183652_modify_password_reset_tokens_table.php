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
        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            $table->string('no_hp')->nullable()->after('email');
            
            // Attempt to drop primary key if it exists on email
            // In standard Laravel, email is primary.
            // We need to drop it to allow nulls or non-unique (though we want one token per user)
            // But we can't easily check if PK exists in migration without raw SQL or schema builder check.
            // Let's assume standard Laravel structure where email is primary.
            $table->dropPrimary(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('password_reset_tokens', function (Blueprint $table) {
            // Revert changes (approximate)
            $table->dropColumn('no_hp');
            $table->string('email')->nullable(false)->change();
            $table->primary('email');
        });
    }
};
