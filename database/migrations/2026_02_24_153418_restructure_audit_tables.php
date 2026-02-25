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
        // 1. Drop edit_histories
        Schema::dropIfExists('edit_histories');

        // 2. Rename audit_log to audit_logs if exists, otherwise create it
        if (Schema::hasTable('audit_log')) {
            Schema::rename('audit_log', 'audit_logs');
        }

        if (!Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('table_name');
                $table->unsignedBigInteger('record_id');
                $table->string('action_type'); // CREATE, UPDATE, DELETE, RESTORE
                $table->json('old_data')->nullable();
                $table->json('new_data')->nullable();
                $table->string('ip_address')->nullable();
                $table->string('user_agent')->nullable();
                $table->timestamps();
            });
        } else {
            // Modify existing table to match requirements
            Schema::table('audit_logs', function (Blueprint $table) {
                // Ensure columns exist or rename/change them
                if (!Schema::hasColumn('audit_logs', 'table_name')) {
                    $table->string('table_name')->after('user_id');
                }
                if (!Schema::hasColumn('audit_logs', 'record_id')) {
                    $table->unsignedBigInteger('record_id')->after('table_name');
                }
                if (!Schema::hasColumn('audit_logs', 'action_type')) {
                    $table->string('action_type')->after('record_id');
                }
                if (!Schema::hasColumn('audit_logs', 'old_data')) {
                    $table->json('old_data')->nullable()->after('action_type');
                }
                if (!Schema::hasColumn('audit_logs', 'new_data')) {
                    $table->json('new_data')->nullable()->after('old_data');
                }
                if (!Schema::hasColumn('audit_logs', 'ip_address')) {
                    $table->string('ip_address')->nullable()->after('new_data');
                }
                if (!Schema::hasColumn('audit_logs', 'user_agent')) {
                    $table->string('user_agent')->nullable()->after('ip_address');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        // Note: We don't recreate edit_histories because it's being deprecated
    }
};
