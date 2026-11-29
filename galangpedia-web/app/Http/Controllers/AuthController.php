<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private const OTP_TTL_MINUTES = 5;      // masa berlaku OTP
    private const MAX_ATTEMPTS    = 5;      // salah input maksimal
    private const RESEND_SECONDS  = 60;     // jeda kirim ulang
    private const DEFAULT_ROLE    = 'user'; // isi kolom `role` untuk akun baru (ubah jika di tabelmu berbeda)

    /* ================= REGISTER ================= */

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        // Password langsung di-hash; akun BELUM dibuat sampai OTP benar.
        $this->issueOtp($data['email'], 'register', [
            'username'      => $data['username'],
            'password_hash' => Hash::make($data['password']),
        ]);

        $request->session()->put('otp', ['email' => $data['email'], 'purpose' => 'register']);

        return redirect()->route('otp.show');
    }

    /* ================= LOGIN ================= */

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $cred = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $cred['email'])->first();

        if (! $user || ! $this->passwordMatches($cred['password'], $user->password_hash)) {
            throw ValidationException::withMessages(['email' => 'Email atau password salah.']);
        }

        // Password benar -> belum login, kirim OTP dulu.
        $this->issueOtp($user->email, 'login');

        $request->session()->put('otp', ['email' => $user->email, 'purpose' => 'login']);

        return redirect()->route('otp.show');
    }

    /* ================= OTP ================= */

    public function showOtp(Request $request)
    {
        $ctx = $request->session()->get('otp');
        if (! $ctx) {
            return redirect()->route('login');
        }

        $last = $this->latestOtp($ctx);
        $wait = $last
            ? max(0, $last->created_at->timestamp + self::RESEND_SECONDS - now()->timestamp)
            : 0;

        return view('auth.otp', [
            'maskedEmail' => $this->maskEmail($ctx['email']),
            'purpose'     => $ctx['purpose'],
            'ttl'         => self::OTP_TTL_MINUTES,
            'wait'        => $wait,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $ctx = $request->session()->get('otp');
        if (! $ctx) {
            return redirect()->route('login');
        }

        $request->validate(['code' => ['required', 'digits:6']]);

        $otp = $this->latestOtp($ctx);

        if (! $otp || $otp->expires_at->isPast()) {
            throw ValidationException::withMessages(['code' => 'Kode OTP kedaluwarsa. Silakan kirim ulang.']);
        }

        if ($otp->attempts >= self::MAX_ATTEMPTS) {
            $otp->delete();
            throw ValidationException::withMessages(['code' => 'Terlalu banyak percobaan. Silakan kirim ulang kode.']);
        }

        if (! Hash::check($request->input('code'), $otp->code)) {
            $otp->increment('attempts');
            throw ValidationException::withMessages(['code' => 'Kode OTP salah.']);
        }

        // ---- OTP benar ----
        $payload = $otp->payload ?? [];
        $otp->delete();

        if ($ctx['purpose'] === 'register') {
            if (User::where('email', $ctx['email'])->exists()) {
                $request->session()->forget('otp');
                return redirect()->route('login')->with('status', 'Email sudah terdaftar, silakan masuk.');
            }

            $user = new User();
            $user->forceFill([
                'username'      => $payload['username'],
                'email'         => $ctx['email'],
                'password_hash' => $payload['password_hash'],   // sudah ter-hash
                'role'          => self::DEFAULT_ROLE,
                'created_at'    => now(),
            ])->save();
        } else {
            $user = User::where('email', $ctx['email'])->first();
            if (! $user) {
                $request->session()->forget('otp');
                return redirect()->route('login');
            }
        }

        $request->session()->forget('otp');
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('heroes.index'));
    }

    public function resendOtp(Request $request)
    {
        $ctx = $request->session()->get('otp');
        if (! $ctx) {
            return redirect()->route('login');
        }

        $last = $this->latestOtp($ctx);

        if ($last && $last->created_at->timestamp + self::RESEND_SECONDS > now()->timestamp) {
            throw ValidationException::withMessages(['code' => 'Tunggu sebentar sebelum meminta kode baru.']);
        }

        $this->issueOtp($ctx['email'], $ctx['purpose'], $last?->payload);

        return back()->with('status', 'Kode baru sudah dikirim ke email kamu.');
    }

    /* ================= LOGOUT ================= */

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /* ================= helper ================= */

    private function issueOtp(string $email, string $purpose, ?array $payload = null): void
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        EmailOtp::where('email', $email)->where('purpose', $purpose)->delete();

        $otp = EmailOtp::create([
            'email'      => $email,
            'purpose'    => $purpose,
            'code'       => Hash::make($code),          // OTP disimpan ter-hash
            'payload'    => $payload,
            'attempts'   => 0,
            'expires_at' => now()->addMinutes(self::OTP_TTL_MINUTES),
            'created_at' => now(),
        ]);

        try {
            Mail::to($email)->send(new OtpMail($code, $purpose, self::OTP_TTL_MINUTES));
        } catch (\Throwable $e) {
            report($e);
            $otp->delete();
            throw ValidationException::withMessages(['email' => 'Gagal mengirim email OTP. Periksa pengaturan MAIL di .env.']);
        }
    }

    // Akun lama dengan hash non-bcrypt tidak membuat error 500, cukup dianggap salah.
    private function passwordMatches(string $plain, ?string $hash): bool
    {
        if (! $hash) {
            return false;
        }

        try {
            return Hash::check($plain, $hash);
        } catch (\Throwable) {
            return false;
        }
    }

    private function latestOtp(array $ctx): ?EmailOtp
    {
        return EmailOtp::where('email', $ctx['email'])
            ->where('purpose', $ctx['purpose'])
            ->latest('id')
            ->first();
    }

    private function maskEmail(string $email): string
    {
        [$local, $domain] = explode('@', $email, 2);

        return substr($local, 0, 2) . str_repeat('*', max(strlen($local) - 2, 1)) . '@' . $domain;
    }
}
