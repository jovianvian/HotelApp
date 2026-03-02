<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;
        $currentUser = Auth::user();
        $query = User::with('role')->latest();

        // Security: Filter list based on who is viewing
        if ($currentUser->role->nama_level !== 'Super Admin') {
            // Others see everyone except Super Admin
            $query->whereHas('role', function($q) {
                $q->where('nama_level', '!=', 'Super Admin');
            });
        }

        if ($q) {
            $query->where(function($query) use ($q) {
                $query->where('nama_lengkap', 'like', "%$q%")
                      ->orWhere('username', 'like', "%$q%")
                      ->orWhere('email', 'like', "%$q%");
            });
        }

        $users = $query->paginate(10);
        $roles = Role::all();
        
        $deletedUsers = User::onlyTrashed()->with('role')->latest()->get();
        $historyUsers = AuditLog::where('table_name', 'users')->with('user')->latest()->get();

        if ($request->ajax()) {
            return view('modules.users.table', compact('users'));
        }

        return view('modules.users.index', compact('users', 'roles', 'deletedUsers', 'historyUsers'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->can('user.create')) abort(403, 'Akses ditolak.');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Security Check: Can current user create a user with this role?
        $targetRole = Role::find($validated['role_id']);
        if (Auth::user()->role->nama_level !== 'Super Admin') {
            if ($targetRole->nama_level === 'Super Admin') {
                abort(403, 'Anda tidak diperbolehkan membuat user dengan role ini.');
            }
        }

        $fotoPath = null;
        if ($request->hasFile('foto_profil')) {
            $fotoPath = $request->file('foto_profil')->store('users', 'public');
        }

        User::create([
            'nama_lengkap' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $validated['role_id'],
            'foto_profil' => $fotoPath,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        if (!Auth::user()->can('user.edit')) abort(403, 'Akses ditolak.');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $currentUser = Auth::user();

        // FRONT OFFICE SECURITY CHECK: FO can only create/edit/delete "Tamu"
        if ($currentUser) {
            // Check for edit/delete
            if (isset($user)) {
                if ($currentUser->hasRole('Front Office') && $user->role->nama_level !== 'Tamu') {
                    abort(403, 'Anda hanya diizinkan mengelola data Tamu.');
                }
            }
            
            // Check for store/update role_id
            if ($request->has('role_id')) {
                $requestedRole = Role::find($request->role_id);
                if ($currentUser->hasRole('Front Office') && $requestedRole && $requestedRole->nama_level !== 'Tamu') {
                    abort(403, 'Anda hanya diizinkan membuat akun dengan role Tamu.');
                }
            }
        }

        // Security Check: Can current user manage this user?
        if (!$currentUser->canManage($user)) {
            abort(403, 'Anda tidak memiliki akses untuk mengelola user ini.');
        }

        // Security Check: Can current user assign this new role?
        $targetRole = Role::find($validated['role_id']);
        if (!$currentUser->hasRole('Super Admin')) {
            if ($currentUser->hasRole('Front Office')) {
                if ($targetRole->nama_level !== 'Tamu') {
                    abort(403, 'Anda hanya diperbolehkan mengubah role menjadi Tamu.');
                }
            } elseif (in_array($targetRole->nama_level, ['Super Admin', 'Owner'])) {
                abort(403, 'Anda tidak diperbolehkan memberikan role ini.');
            }
        }

        $updateData = [
            'nama_lengkap' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
        ];

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $updateData['foto_profil'] = $request->file('foto_profil')->store('users', 'public');
        }

        $user->update($updateData);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if (!Auth::user()->can('user.delete')) abort(403, 'Akses ditolak.');
        // Soft Delete
        // Note: deleted_by column might not exist or handled by observer if we want to track who deleted.
        // But User model might not have deleted_by column unless added.
        // Assuming we rely on AuditLog for "who deleted".
        // Security Check: Can current user delete this user?
        if (!Auth::user()->canManage($user)) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus user ini.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }

    public function resetPassword(Request $request, User $user)
    {
        if (!Auth::user()->can('user.edit')) abort(403, 'Akses ditolak.');
        // Security Check: Can current user reset this user's password?
        if (!Auth::user()->canManage($user)) {
            abort(403, 'Anda tidak memiliki akses untuk mereset password user ini.');
        }

        $user->update([
            'password' => Hash::make('password123'), // Default password
        ]);

        return back()->with('success', 'Password user berhasil direset menjadi "password123".');
    }
}
