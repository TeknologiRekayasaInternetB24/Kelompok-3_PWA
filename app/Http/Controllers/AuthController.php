<?php

namespace App\Http\Controllers;

use App\Mail\TwoFactorOtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        // Validasi kredensial tanpa langsung membuat sesi login permanen
        if (Auth::validate($credentials)) {
            $user = User::where($fieldType, $loginInput)->first();

            if (!$user->is_active) {
                return back()->withErrors(['username' => 'Akun Anda dinonaktifkan oleh pemilik toko.']);
            }

            if (empty($user->email)) {
                return back()->withErrors(['username' => 'Akun pengelola ini belum memiliki alamat email untuk menerima kode OTP.']);
            }

            RateLimiter::clear($throttleKey);
            RateLimiter::clear($ipThrottleKey);

            // Generate 6 digit OTP & simpan ke database (berlaku 5 menit)
            $this->generateAndSendOtp($user);

            // Simpan ID user sementara di session untuk tahap verifikasi OTP
            $request->session()->put('2fa:user:id', $user->id);

            return redirect()->route('otp.verify')
                ->with('info', 'Kode verifikasi 6 digit telah dikirim ke email ' . $this->maskEmail($user->email) . '.');
        }

        RateLimiter::hit($throttleKey, 60);
        RateLimiter::hit($ipThrottleKey, 60);

        return back()->withErrors([
            'username' => 'Username atau kata sandi tidak cocok dengan data pengelola.',
        ])->withInput($request->only('username'));
    }

    public function showVerifyOtp(Request $request)
    {
        if (!$request->session()->has('2fa:user:id')) {
            return redirect()->route('login')->with('error', 'Silakan masukkan username dan kata sandi terlebih dahulu.');
        }

        $user = User::find($request->session()->get('2fa:user:id'));
        if (!$user) {
            $request->session()->forget('2fa:user:id');
            return redirect()->route('login');
        }

        return view('auth.verify-otp', [
            'maskedEmail' => $this->maskEmail($user->email),
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp_code' => 'required|digits:6',
        ], [
            'otp_code.required' => 'Masukkan 6 digit kode verifikasi dari email Anda.',
            'otp_code.digits' => 'Kode verifikasi harus berupa 6 digit angka.',
        ]);

        $userId = $request->session()->get('2fa:user:id');
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Sesi verifikasi berakhir. Silakan masuk kembali.');
        }

        $user = User::find($userId);
        if (!$user || !$user->is_active) {
            $request->session()->forget('2fa:user:id');
            return redirect()->route('login')->with('error', 'Akun tidak ditemukan atau telah dinonaktifkan.');
        }

        if (!$user->two_factor_code || !$user->two_factor_expires_at || now()->gt($user->two_factor_expires_at)) {
            return back()->withErrors(['otp_code' => 'Kode OTP sudah kedaluwarsa (lebih dari 5 menit). Silakan klik Kirim Ulang Kode.']);
        }

        if ($request->input('otp_code') !== $user->two_factor_code) {
            return back()->withErrors(['otp_code' => 'Kode OTP yang Anda masukkan tidak sesuai. Periksa kembali email Anda.']);
        }

        // Bersihkan kode OTP & sesi sementara, lalu login penuh
        $user->forceFill([
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
        ])->save();

        $request->session()->forget('2fa:user:id');
        Auth::login($user, false);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'))
            ->with('success', 'Selamat datang kembali, ' . $user->name . ' (' . ucfirst($user->role) . ')');
    }

    public function resendOtp(Request $request)
    {
        $userId = $request->session()->get('2fa:user:id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $throttleKey = 'resend-otp|' . $userId;
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors(['otp_code' => 'Tunggu ' . $seconds . ' detik sebelum meminta kirim ulang kode OTP.']);
        }
        RateLimiter::hit($throttleKey, 60);

        $user = User::find($userId);
        if ($user) {
            $this->generateAndSendOtp($user);
        }

        return back()->with('info', 'Kode verifikasi baru telah dikirim ke email Anda.');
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