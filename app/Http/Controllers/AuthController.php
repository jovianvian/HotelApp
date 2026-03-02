<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationMail;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\AuditLog;
use App\Models\Role;
use App\Helpers\FonnteHelper;
use Carbon\Carbon;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // ------------------- LOGIN -------------------
    public function showLogin()
    {
        return view('login');
    }

    // ------------------- REGISTRATION VERIFICATION -------------------
    public function showVerificationNotice(Request $request)
    {
        $userId = $request->session()->get('verify_user_id');
        if (!$userId) return redirect()->route('login');

        $user = User::find($userId);
        if (!$user) return redirect()->route('login');

        $method = $request->session()->get('verification_method', 'email');
        return view('auth.verify-registration', compact('user', 'method'));
    }

    public function verifyRegistrationOtp(Request $request)
    {
        $request->validate(['otp' => 'required|numeric']);

        $userId = $request->session()->get('verify_user_id');
        if (!$userId) return redirect()->route('login')->with('error', 'Sesi verifikasi tidak valid.');

        $user = User::find($userId);
        if (!$user) return redirect()->route('login');
        
        // Find record
        $record = null;
        if ($user->no_hp) {
            $record = DB::table('password_reset_tokens')->where('no_hp', $user->no_hp)->where('token', $request->otp)->first();
        }

        if (!$record) return back()->withErrors(['otp' => 'Kode OTP salah.']);
        
        if (Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
            return back()->withErrors(['otp' => 'Kode OTP kadaluwarsa.']);
        }

        // Mark as verified
        $user->no_hp_verified_at = now();
        $user->save();

        // Cleanup
        DB::table('password_reset_tokens')->where('no_hp', $user->no_hp)->delete();
        $request->session()->forget(['verify_user_id', 'verification_method']);

        return redirect()->route('login')->with('success', 'Akun WhatsApp Anda berhasil diverifikasi. Silakan login.');
    }

    public function verifyEmailLink(Request $request, $token)
    {
        $record = DB::table('password_reset_tokens')->where('token', $token)->whereNotNull('email')->first();
        if (!$record) return redirect()->route('login')->with('error', 'Tautan verifikasi tidak valid atau sudah digunakan.');
        
        if (Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
            return redirect()->route('login')->with('error', 'Tautan verifikasi sudah kadaluwarsa.');
        }

        $user = User::where('email', $record->email)->first();
        if ($user) {
            $user->email_verified_at = now();
            $user->save();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            return redirect()->route('login')->with('success', 'Email berhasil diverifikasi! Silakan login sekarang.');
        }

        return redirect()->route('login')->with('error', 'Akun tidak ditemukan.');
    }

    public function resendVerificationOtp(Request $request)
    {
        $userId = $request->session()->get('verify_user_id');
        if (!$userId) return redirect()->route('login');

        $user = User::find($userId);
        if (!$user) return redirect()->route('login');

        $method = $request->session()->get('verification_method', 'email'); 

        if ($method === 'email' && $user->email) {
            $token = Str::random(60);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                ['token' => $token, 'created_at' => now(), 'no_hp' => null]
            );
            $link = route('verification.verify_email', ['token' => $token]);
            try { Mail::to($user->email)->send(new \App\Mail\VerificationEmailLinkMail($link)); } catch (\Exception $e) {}
            return back()->with('success', "Tautan verifikasi baru telah dikirim ke Email.");
        } elseif ($method === 'whatsapp' && $user->no_hp) {
            $otp = random_int(100000, 999999);
             DB::table('password_reset_tokens')->updateOrInsert(
                ['no_hp' => $user->no_hp],
                ['token' => $otp, 'created_at' => now(), 'email' => null]
            );
             $message = "Halo {$user->nama_lengkap}, Kode verifikasi ulang Anda adalah: *{$otp}*.";
             FonnteHelper::sendWhatsApp($user->no_hp, $message);
             return back()->with('success', "Kode OTP WA baru telah dikirim.");
        }

        return back()->with('error', 'Gagal mengirim ulang verifikasi.');
    }

    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'login' => 'required', // Changed from email to login
            'password' => 'required'
        ]);

        $loginType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'no_hp';
        
        $credentials = [
            $loginType => $request->login,
            'password' => $request->password
        ];

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if (is_null($user->email_verified_at) && is_null($user->no_hp_verified_at)) {
                Auth::logout();
                return back()->with('error', 'Akun Anda belum diverifikasi. Silakan cek Email/WhatsApp Anda.')->withInput($request->only('login'));
            }

            $request->session()->regenerate();
            
            // Log Activity
            AuditLog::create([
                'user_id' => Auth::id(),
                'table_name' => 'users',
                'record_id' => Auth::id(),
                'action_type' => 'LOGIN',
                'old_data' => null,
                'new_data' => null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email/Nomor HP atau password salah.',
        ])->withInput($request->only('login'));
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            AuditLog::create([
                'user_id' => Auth::id(),
                'table_name' => 'users',
                'record_id' => Auth::id(),
                'action_type' => 'LOGOUT',
                'old_data' => null,
                'new_data' => null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // ...

    // ------------------- REGISTRATION -------------------
    public function showRegister()
    {
        return view('register');
    }

    public function registerPost(Request $request)
    {
        $method = $request->verification_method;

        $rules = [
            'nama_lengkap' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users',
            'password' => 'required|min:8|confirmed',
            'verification_method' => 'required|in:email,whatsapp',
            'g-recaptcha-response' => 'required|captcha'
        ];

        if ($method === 'email') {
            $rules['email'] = 'required|email|unique:users';
            $rules['no_hp'] = 'nullable|string|max:20|unique:users';
        } else {
            $rules['no_hp'] = 'required|string|max:20|unique:users';
            $rules['email'] = 'nullable|email|unique:users';
        }

        $request->validate($rules, [
            'g-recaptcha-response.required' => 'Silakan selesaikan CAPTCHA.',
            'g-recaptcha-response.captcha' => 'Verifikasi CAPTCHA gagal, silakan coba lagi.'
        ]);

        // Default Role: Tamu
        $tamuRole = Role::where('nama_level', 'Tamu')->first();

        $user = User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'email' => $request->email, // Can be null
            'no_hp' => $request->no_hp, // Can be null
            'password' => Hash::make($request->password),
            'role_id' => $tamuRole ? $tamuRole->id : null,
            'status_aktif' => 'AKTIF', // Can be 'NONAKTIF' until verified if desired
        ]);

        // Do NOT log the user in
        // Store session for verification page
        $request->session()->put('verify_user_id', $user->id);
        $request->session()->put('verification_method', $method);

        // Send Verification OTP / Link
        if ($method === 'email') {
            $token = Str::random(60);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                ['token' => $token, 'created_at' => now(), 'no_hp' => null]
            );
            
            // Send Real Email with Link
            $link = route('verification.verify_email', ['token' => $token]);
            try {
                \Log::info("Attempting to send email link to: " . $user->email);
                Mail::to($user->email)->send(new \App\Mail\VerificationEmailLinkMail($link));
                \Log::info("Email sent successfully.");
            } catch (\Exception $e) {
                \Log::error('Mail Error: ' . $e->getMessage());
            }

        } else {
            $otp = random_int(100000, 999999);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['no_hp' => $user->no_hp],
                ['token' => $otp, 'created_at' => now(), 'email' => null]
            );
            
            // Send WhatsApp
            $message = "Halo {$user->nama_lengkap}, Kode verifikasi pendaftaran Anda adalah: *{$otp}*.";
            \Log::info("Attempting to send WhatsApp to: " . $user->no_hp);
            FonnteHelper::sendWhatsApp($user->no_hp, $message);
        }

        // Log Activity
        \App\Models\AuditLog::create([
            'table_name' => 'users',
            'record_id' => $user->id,
            'action_type' => 'CREATE',
            'new_data' => $user->toArray(),
            'user_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('verification.notice')->with('method', $method);
    }

    // ------------------- PASSWORD RESET (Perpustakaan Style) -------------------
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $method = $request->input('method', 'email');

        if ($method === 'whatsapp') {
            $request->validate(['whatsapp' => 'required']);
            
            // In HotelApp, no_hp is in users table directly
            $user = User::where('no_hp', $request->whatsapp)->first();

            if (!$user) return back()->with('error', 'Nomor WhatsApp tidak ditemukan.');

            $otp = rand(100000, 999999);
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            DB::table('password_reset_tokens')->insert([
                'email' => $user->email,
                'token' => $otp, // Store OTP as token
                'created_at' => now()
            ]);

            // Kirim WA via Fonnte
            $message = "Halo {$user->nama_lengkap}, Kode OTP reset password Anda adalah: *{$otp}*. Jangan berikan kode ini kepada siapapun.";
            $fonnte = FonnteHelper::sendWhatsApp($request->whatsapp, $message);

            if ($fonnte && isset($fonnte['status']) && $fonnte['status']) {
                return redirect()->route('password.otp', ['email' => $user->email])
                    ->with('success', 'Kode OTP berhasil dikirim ke WhatsApp.');
            } else {
                // Fallback
                return redirect()->route('password.otp', ['email' => $user->email])
                    ->with('warning', 'Gagal mengirim WA (API Error).');
            }

        } else {
            $request->validate(['email' => 'required|email']);
            $user = User::where('email', $request->email)->first();

            if (!$user) return back()->with('error', 'Email tidak ditemukan.');

            $token = Str::random(60);
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            DB::table('password_reset_tokens')->insert([
                'email' => $request->email,
                'token' => $token,
                'created_at' => now()
            ]);

            // Real Email Send
            $link = route('password.reset', ['token' => $token]) . '?email=' . urlencode($user->email);
            try {
                \Log::info("Attempting to send reset password link to: " . $user->email);
                Mail::to($user->email)->send(new \App\Mail\ResetPasswordEmailMail($link));
                \Log::info("Password reset email sent successfully.");
            } catch (\Exception $e) {
                \Log::error('Mail Error (Reset Password): ' . $e->getMessage());
                return back()->with('error', 'Gagal mengirim email reset: ' . $e->getMessage());
            }
            
            return back()->with('success', 'Tautan pemulihan kata sandi telah dikirim ke Email Anda. Silakan cek kotak masuk atau folder spam untuk melanjutkan.');
        }
    }

    public function showOtpForm(Request $request)
    {
        return view('auth.verify-otp', ['email' => $request->email]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|numeric',
            'password' => 'required|confirmed|min:8'
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->otp) // OTP matches token column
            ->first();

        if (!$record) return back()->with('error', 'Kode OTP salah.');
        // Laravel default password_reset_tokens doesn't have expires_at, check created_at
        if (Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->with('error', 'Kode OTP kadaluwarsa.');
        }

        $user = User::where('email', $request->email)->first();
        $user->update(['password' => Hash::make($request->password)]);
        
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect('/login')->with('success', 'Password berhasil direset.');
    }

    public function showResetPasswordForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function resetPasswordHandler(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
            'token' => 'required'
        ]);

        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$resetRecord) return back()->with('error', 'Token invalid.');
        if (Carbon::parse($resetRecord->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->with('error', 'Token expired.');
        }

        $user = User::where('email', $request->email)->first();
        $user->update(['password' => Hash::make($request->password)]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect('/login')->with('success', 'Password berhasil direset.');
    }
}
