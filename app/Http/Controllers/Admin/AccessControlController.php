<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;

class AccessControlController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->withCount('users')->get();
        $permissions = Permission::all();
        return view('modules.roles.index', compact('roles', 'permissions'));
    }

    public function edit(Role $access_control)
    {
        $role = $access_control;
        
        // Group permissions by their prefix (e.g. 'user.view' -> 'user')
        $groupedPermissions = Permission::all()->groupBy(function($item) {
            // Check for wildcard
            if ($item->nama_permission === '*') return 'Semua Akses';
            
            // Otherwise, group by the part before the first dot
            $parts = explode('.', $item->nama_permission);
            return count($parts) > 1 ? $parts[0] : 'Umum';
        });

        return view('modules.roles.edit', compact('role', 'groupedPermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $access_control)
    {
        $role = $access_control;
        
        // Sync permissions
        // Expecting an array of permission IDs
        $role->permissions()->sync($request->permissions ?? []);

        return redirect()->route('admin.access-control.index')
            ->with('success', 'Hak akses berhasil diperbarui untuk role ' . $role->nama_level);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $access_control)
    {
        // Not needed for now
    }
}
