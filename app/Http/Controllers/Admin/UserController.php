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
        $query = User::with('role')->latest();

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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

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
        // Soft Delete
        // Note: deleted_by column might not exist or handled by observer if we want to track who deleted.
        // But User model might not have deleted_by column unless added.
        // Assuming we rely on AuditLog for "who deleted".
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $user->update([
            'password' => Hash::make('password123'), // Default password
        ]);

        return back()->with('success', 'Password user berhasil direset menjadi "password123".');
    }
}
