<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    // ... (rest of existing methods)

    /**
     * 1. Request Password Change (Generate OTP)
     */
    public function requestPasswordChange(Request $request)
    {
        $user = $request->user();
        $otp = rand(100000, 999999);

        // Store OTP
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => $otp,
                'created_at' => now()
            ]
        );

        // Simulate Sending Email (Log it or Flash it for dev)
        // In production: Mail::to($user->email)->send(new OtpMail($otp));
        
        return redirect()->route('profile.edit')
            ->with('otp_sent', true)
            ->with('status', 'Kode OTP telah dikirim ke email Anda. (Dev: ' . $otp . ')');
    }

    /**
     * 2. Verify OTP (Modified for Modal)
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric'
        ]);

        $user = $request->user();
        
        $record = DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->where('token', $request->otp)
            ->first();

        if (!$record) {
            return redirect()->route('profile.edit')
                ->with('otp_sent', true) // Re-open OTP modal
                ->withErrors(['otp' => 'Kode OTP salah.']);
        }

        if (Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
            return redirect()->route('profile.edit')
                ->with('otp_sent', true) // Re-open OTP modal
                ->withErrors(['otp' => 'Kode OTP kadaluwarsa.']);
        }

        // OTP Valid! Set session flag
        session(['password_verified_at' => now()]);

        // Clean up token
        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        return redirect()->route('profile.edit')
            ->with('otp_verified', true) // Open Change Password modal
            ->with('status', 'OTP diverifikasi. Silakan ganti password.');
    }

    /**
     * 3. Update Password (Modified for Modal)
     */
    public function updatePassword(Request $request)
    {
        // Check session flag again
        if (!session('password_verified_at') || Carbon::parse(session('password_verified_at'))->addMinutes(10)->isPast()) {
            return redirect()->route('profile.edit')->with('error', 'Sesi verifikasi habis.');
        }

        $request->validate([
            'password' => 'required|confirmed|min:8',
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password)
        ]);

        // Clear session
        session()->forget('password_verified_at');

        return redirect()->route('profile.edit')->with('status', 'password-updated');
    }


    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $user->fill($validated);

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $user->foto_profil = $request->file('foto_profil')->store('users', 'public');
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
