<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AuditLogObserver
{
    /**
     * Handle the Model "created" event.
     */
    public function created(Model $model): void
    {
        $this->log($model, 'CREATE', null, $model->toArray());
    }

    /**
     * Handle the Model "updated" event.
     */
    public function updated(Model $model): void
    {
        // Only proceed if there are actual changes
        if ($model->isDirty()) {
            $original = [];
            $changes = [];

            foreach ($model->getDirty() as $key => $value) {
                // Skip timestamps if they are the only change
                if (in_array($key, ['updated_at', 'created_at'])) {
                    continue;
                }
                
                $original[$key] = $model->getOriginal($key);
                $changes[$key] = $value;
            }

            if (!empty($changes)) {
                $this->log($model, 'UPDATE', $original, $changes);
            }
        }
    }

    /**
     * Handle the Model "deleted" event.
     */
    public function deleted(Model $model): void
    {
        // Check if it's a soft delete
        $isForceDeleting = method_exists($model, 'isForceDeleting') && $model->isForceDeleting();
        $action = $isForceDeleting ? 'FORCE_DELETE' : 'DELETE';
        
        // If it's a soft delete, 'deleted_at' will be set, effectively an update.
        // But the event is 'deleted'.
        
        $this->log($model, $action, $model->toArray(), null);
    }

    /**
     * Handle the Model "restored" event.
     */
    public function restored(Model $model): void
    {
        $this->log($model, 'RESTORE', null, $model->toArray());
    }

    /**
     * Log the activity to the database.
     */
    protected function log(Model $model, string $action, ?array $oldData, ?array $newData): void
    {
        // Avoid infinite loops by ignoring the AuditLog model itself
        if ($model instanceof \App\Models\AuditLog) {
            return;
        }

        try {
            DB::table('audit_logs')->insert([
                'user_id' => Auth::id(), // Nullable (e.g., system actions, seeders)
                'table_name' => $model->getTable(),
                'record_id' => $model->getKey(),
                'action_type' => $action,
                'old_data' => $oldData ? json_encode($oldData) : null,
                'new_data' => $newData ? json_encode($newData) : null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Exception $e) {
            // Log error to file but don't stop execution
            Log::error('AuditLogObserver Error: ' . $e->getMessage());
        }
    }
}
