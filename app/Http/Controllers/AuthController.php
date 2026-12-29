<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'identity.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $identity = strtolower(trim($request->input('identity')));
        $throttleKey = 'login:' . $identity . '|' . $request->ip();
        // Keep login throttling off the Neon pooled PostgreSQL connection.
        $limiter = new \Illuminate\Cache\RateLimiter(Cache::store('file'));

        // Pembatasan maksimal 5 kali percobaan gagal dalam 15 menit (RPL.pdf 5.1.2.3.d)
        if ($limiter->tooManyAttempts($throttleKey, 5)) {
            $seconds = $limiter->availableIn($throttleKey);
            $minutes = (int) ceil($seconds / 60);
            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => "Terlalu banyak percobaan login gagal. Akun dikunci sementara selama {$minutes} menit."]);
        }

        $akun = Akun::where('username', $identity)
            ->orWhere('email', $identity)
            ->first();

        if (!$akun || !Hash::check($request->input('password'), $akun->password_hash)) {
            $limiter->hit($throttleKey, 900); // 15 menit = 900 detik
            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => 'Username/email atau kata sandi salah.']);
        }

        if (!$akun->isAktif()) {
            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => 'Akun Anda sedang dinonaktifkan oleh Owner.']);
        }

        $limiter->clear($throttleKey);
        Auth::login($akun, $request->boolean('remember'));
        $request->session()->regenerate();

        $intended = $request->session()->pull('url.intended');
        $target = ($intended && rtrim($intended, '/') !== rtrim(url('/'), '/'))
            ? $intended
            : route('dashboard');

        return redirect($target)
            ->with('success', "Masuk sebagai {$akun->nama}");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    public function showForgotPasswordForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
        ], [
            'username.required' => 'Username atau email wajib diisi.',
        ]);

        $identity = strtolower(trim($request->input('username')));
        $akun = Akun::where('username', $identity)
            ->orWhere('email', $identity)
            ->first();

        if ($akun) {
            $token = Str::random(64);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $akun->email],
                [
                    'token' => Hash::make($token),
                    'created_at' => now(),
                ]
            );
            $resetUrl = route('password.reset', ['token' => $token, 'email' => $akun->email]);
            // Pengiriman tautan reset via email SMTP (RPL.pdf 4.3.1).
            try {
                Mail::raw(
                    "Halo {$akun->nama},\n\nTautan reset kata sandi PrintCraft Anda:\n{$resetUrl}\n\nBerlaku 60 menit dan hanya bisa dipakai satu kali. Jika Anda tidak meminta reset ini, abaikan email ini.\n\n— PrintCraft Duta Media",
                    function ($message) use ($akun) {
                        $message->to($akun->email)->subject('Reset Kata Sandi PrintCraft');
                    }
                );
            } catch (\Throwable) {
                // Jangan catat alamat email atau tautan reset ke log.
                logger()->warning('Gagal mengirim email reset kata sandi.');
            }
        }

        // Sesuai RPL.pdf 4.3.1: pesan netral meskipun username tidak ditemukan
        return redirect()->route('password.request')
            ->with('status', 'Jika akun terdaftar, tautan reset kata sandi (berlaku 60 menit) telah dikirim ke email Anda.');
    }

    public function showResetPasswordForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/', 'confirmed'],
        ], [
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.regex' => 'Kata sandi harus kombinasi huruf dan angka.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $email = strtolower(trim($request->input('email')));

        $record = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (!$record || !Hash::check($request->input('token'), $record->token)) {
            return redirect()->route('login')->with('error', 'Tautan reset kata sandi tidak valid.');
        }

        // Masa berlaku tautan 60 menit (RPL.pdf 3.4.c) — aman untuk Carbon 3
        if (now()->greaterThan(\Illuminate\Support\Carbon::parse($record->created_at)->addMinutes(60))) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return redirect()->route('login')->with('error', 'Tautan reset kata sandi sudah kedaluwarsa (melebihi 60 menit).');
        }

        $akun = Akun::where('email', $email)->first();
        if (!$akun) {
            return redirect()->route('login')->with('error', 'Akun tidak ditemukan.');
        }

        $akun->update([
            'password_hash' => Hash::make($request->input('password')),
        ]);

        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return redirect()->route('login')->with('success', 'Kata sandi berhasil diperbarui. Silakan login.');
    }
}
