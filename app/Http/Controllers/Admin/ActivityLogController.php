<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    // ------------------- LOG ACTIVITY -------------------
    public function index(Request $request)
    {
        $user = Auth::user();
        // Super Admin and Admin can see all logs
        $isSuperAdmin = in_array($user->role->nama_level, ['Super Admin', 'Admin']); 

        $q = $request->q;
        
        $query = AuditLog::with('user');

        // Filter if not authorized to see all
        if (!$isSuperAdmin) {
            $query->where('user_id', $user->id);
        }

        if ($q) {
            $query->where(function($subQuery) use ($q) {
                $subQuery->whereHas('user', function($userQuery) use ($q) {
                    $userQuery->where('nama_lengkap', 'like', "%$q%")
                              ->orWhere('email', 'like', "%$q%");
                })
                ->orWhere('action_type', 'like', "%$q%")
                ->orWhere('ip_address', 'like', "%$q%")
                ->orWhere('table_name', 'like', "%$q%");
            });
        }
            
        $logs = $query->latest()->paginate(20);

        if ($request->ajax()) {
            return view('modules.logs.table', compact('logs', 'isSuperAdmin'));
        }
            
        return view('modules.logs.index', compact('logs', 'isSuperAdmin'));
    }
}
