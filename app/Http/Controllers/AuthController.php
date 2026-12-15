<?php

namespace App\Http\Controllers;

use App\Mail\TwoFactorOtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $ipThrottleKey = 'login-ip|' . $request->ip();
        if (RateLimiter::tooManyAttempts($ipThrottleKey, 15)) {
            $seconds = RateLimiter::availableIn($ipThrottleKey);
            return back()->withErrors([
                'username' => 'Terlalu banyak percobaan masuk dari perangkat ini. Silakan coba kembali dalam ' . $seconds . ' detik demi keamanan toko.',
            ])->withInput($request->only('username'));
        }

        $throttleKey = Str::transliterate(Str::lower($request->input('username')) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'username' => 'Terlalu banyak percobaan masuk yang salah. Silakan coba kembali dalam ' . $seconds . ' detik demi keamanan toko.',
            ])->withInput($request->only('username'));
        }

        $credentials = $request->only('password');
        $loginInput = $request->input('username');

        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials[$fieldType] = $loginInput;

        if (Auth::attempt($credentials, false)) {
            RateLimiter::clear($throttleKey);
            RateLimiter::clear($ipThrottleKey);
            $request->session()->regenerate();
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors(['username' => 'Akun Anda dinonaktifkan oleh pemilik toko.']);
            }

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali, ' . $user->name . ' (' . ucfirst($user->role) . ')');
        }

        RateLimiter::hit($throttleKey, 60);
        RateLimiter::hit($ipThrottleKey, 60);

        return back()->withErrors([
            'username' => 'Username atau kata sandi tidak cocok dengan data pengelola.',
        ])->withInput($request->only('username'));
    }

    // =========================================================
    // FITUR LUPA PASSWORD (VERIFIKASI OTP EMAIL)
    // =========================================================

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetOtp(Request $request)
    {
        $request->validate([
            'account' => 'required|string',
        ], [
            'account.required' => 'Masukkan username atau email pengelola yang terdaftar.',
        ]);

        $throttleKey = 'forgot-pwd|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'account' => 'Terlalu banyak permintaan reset sandi. Coba lagi dalam ' . $seconds . ' detik.',
            ])->withInput();
        }
        RateLimiter::hit($throttleKey, 60);

        $input = trim($request->input('account'));
        $fieldType = filter_var($input, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::where($fieldType, $input)->first();

        if (!$user) {
            return back()->withErrors([
                'account' => 'Username atau email tidak ditemukan dalam daftar pengelola toko.',
            ])->withInput();
        }

        if (!$user->is_active) {
            return back()->withErrors([
                'account' => 'Akun ini sedang dinonaktifkan oleh pemilik toko.',
            ])->withInput();
        }

        if (empty($user->email)) {
            return back()->withErrors([
                'account' => 'Akun ini belum memiliki alamat email terdaftar. Hubungi pemilik toko untuk reset manual.',
            ])->withInput();
        }

        $this->generateAndSendOtp($user);
        $request->session()->put('reset_password:user_id', $user->id);

        return redirect()->route('password.otp.reset')
            ->with('info', 'Kode OTP 6 digit telah dikirim ke email ' . $this->maskEmail($user->email) . '.');
    }

    public function showResetPassword(Request $request)
    {
        $userId = $request->session()->get('reset_password:user_id');
        if (!$userId) {
            return redirect()->route('password.otp.request')
                ->with('error', 'Masukkan username atau email Anda terlebih dahulu.');
        }

        $user = User::find($userId);
        if (!$user) {
            $request->session()->forget('reset_password:user_id');
            return redirect()->route('password.otp.request');
        }

        return view('auth.reset-password', [
            'maskedEmail' => $this->maskEmail($user->email),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'otp_code' => 'required|digits:6',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'otp_code.required' => 'Masukkan 6 digit kode OTP dari email Anda.',
            'otp_code.digits' => 'Kode OTP harus berupa 6 digit angka.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $userId = $request->session()->get('reset_password:user_id');
        if (!$userId) {
            return redirect()->route('password.otp.request')
                ->with('error', 'Sesi reset sandi telah berakhir. Silakan ulangi permintaan.');
        }

        $user = User::find($userId);
        if (!$user || !$user->is_active) {
            $request->session()->forget('reset_password:user_id');
            return redirect()->route('login')->with('error', 'Akun tidak ditemukan atau dinonaktifkan.');
        }

        if (!$user->two_factor_code || !$user->two_factor_expires_at || now()->gt($user->two_factor_expires_at)) {
            return back()->withErrors([
                'otp_code' => 'Kode OTP sudah kedaluwarsa (lebih dari 5 menit). Silakan klik Kirim Ulang Kode.',
            ]);
        }

        if ($request->input('otp_code') !== $user->two_factor_code) {
            return back()->withErrors([
                'otp_code' => 'Kode OTP yang Anda masukkan tidak sesuai. Periksa kembali email Anda.',
            ]);
        }

        $newPassword = $request->input('password');

        $user->forceFill([
            'password' => $newPassword,
            'encrypted_password' => Crypt::encryptString($newPassword),
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
        ])->save();

        $request->session()->forget('reset_password:user_id');

        return redirect()->route('login')
            ->with('success', 'Kata sandi berhasil diperbarui! Silakan masuk menggunakan kata sandi baru Anda.');
    }

    public function resendResetOtp(Request $request)
    {
        $userId = $request->session()->get('reset_password:user_id');
        if (!$userId) {
            return redirect()->route('password.otp.request');
        }

        $throttleKey = 'resend-reset-otp|' . $userId;
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'otp_code' => 'Tunggu ' . $seconds . ' detik sebelum meminta kirim ulang kode OTP.',
            ]);
        }
        RateLimiter::hit($throttleKey, 60);

        $user = User::find($userId);
        if ($user) {
            $this->generateAndSendOtp($user);
        }

        return back()->with('info', 'Kode OTP baru telah dikirim ke email Anda.');
    }

    public function logout(Request $request)
    {
        $isIdle = $request->query('reason') === 'idle' || $request->has('timeout');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($isIdle) {
            return redirect()->route('login')->with('info', 'Sesi Anda telah berakhir secara otomatis demi keamanan karena tidak ada aktivitas.');
        }

        return redirect()->route('login')->with('info', 'Anda telah berhasil keluar dari sistem pengelola.');
    }

    private function generateAndSendOtp(User $user): void
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->forceFill([
            'two_factor_code' => $code,
            'two_factor_expires_at' => now()->addMinutes(5),
        ])->save();

        Mail::to($user->email)->send(new TwoFactorOtpMail($code, $user->name));
    }

    private function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return $email;
        }
        $name = $parts[0];
        $visible = substr($name, 0, min(2, strlen($name)));
        return $visible . str_repeat('*', max(3, strlen($name) - 2)) . '@' . $parts[1];
    }
}
