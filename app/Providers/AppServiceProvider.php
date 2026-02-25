<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Kamar;
use App\Models\TipeKamar;
use App\Models\Fasilitas;
use App\Models\Reservasi;
use App\Models\Pembayaran;
use App\Observers\AuditLogObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Super Admin Bypass (Gate::before)
        // This grants ALL permissions to users with the 'Super Admin' role
        Gate::before(function ($user, $ability) {
            if ($user->hasRole('Super Admin') || $user->hasPermission('*')) {
                return true;
            }
        });

        // 2. Generic Permission Check
        // If not Super Admin, check if the user's role has the specific permission
        Gate::define('permission', function ($user, $permissionName) {
            return $user->hasPermission($permissionName);
        });

        // NOTE: Laravel's @can('name') automatically looks for a Gate named 'name'.
        // However, we have dynamic permissions. 
        // We can either register ALL permissions as Gates (heavy query) 
        // OR rely on the fact that we are using specific strings like 'room.view'.
        
        // Let's implement a dynamic Gate using a callback that catches all checks
        // actually Laravel doesn't have a "catch all" Gate::define.
        // But we can iterate permissions if we want, OR just rely on manual Gate::check.
        // 
        // BETTER APPROACH for Laravel:
        // We load all permissions and define a Gate for each.
        // But to avoid DB query on every boot (console commands etc), we wrap it in a try-catch or check context.
        
        try {
            foreach (Permission::all() as $permission) {
                Gate::define($permission->nama_permission, function ($user) use ($permission) {
                    return $user->hasPermission($permission->nama_permission);
                });
            }
        } catch (\Exception $e) {
            // Permissions table might not exist yet during migration
        }

        // Register Audit Log Observer
        User::observe(AuditLogObserver::class);
        Role::observe(AuditLogObserver::class);
        Permission::observe(AuditLogObserver::class);
        Kamar::observe(AuditLogObserver::class);
        TipeKamar::observe(AuditLogObserver::class);
        Fasilitas::observe(AuditLogObserver::class);
        Reservasi::observe(AuditLogObserver::class);
        Pembayaran::observe(AuditLogObserver::class);
        Pembayaran::observe(\App\Observers\PembayaranObserver::class);
    }
}
