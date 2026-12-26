<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirectForLogin(Request $request): RedirectResponse
    {
        if (! $this->isConfigured()) {
            return redirect()->route('login')
                ->with('error', 'Login Google belum dikonfigurasi. Isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di file .env.');
        }

        $request->session()->put('google_oauth_intent', 'login');
        $request->session()->forget('google_oauth_user_id');

        return Socialite::driver('google')
            ->scopes(['openid', 'email', 'profile'])
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function redirectForLink(Request $request): RedirectResponse
    {
        if (! $this->isConfigured()) {
            return redirect()->route('profile.index')
                ->with('error', 'Login Google belum dikonfigurasi. Isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di file .env.');
        }

        $request->session()->put('google_oauth_intent', 'link');
        $request->session()->put('google_oauth_user_id', Auth::id());

        return Socialite::driver('google')
            ->scopes(['openid', 'email', 'profile'])
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        $intent = $request->session()->pull('google_oauth_intent');
        $linkUserId = $request->session()->pull('google_oauth_user_id');
        $fallbackRoute = $intent === 'link' ? 'profile.index' : 'login';

        if (! $this->isConfigured()) {
            return redirect()->route($fallbackRoute)
                ->with('error', 'Login Google belum dikonfigurasi.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route($fallbackRoute)
                ->with('error', 'Verifikasi Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        $googleId = (string) $googleUser->getId();
        $googleEmail = strtolower(trim((string) $googleUser->getEmail()));
        $emailVerified = (bool) ($googleUser->user['email_verified'] ?? $googleUser->user['verified_email'] ?? true);

        if ($googleId === '' || $googleEmail === '' || ! $emailVerified) {
            return redirect()->route($fallbackRoute)
                ->with('error', 'Akun Google tidak memiliki email terverifikasi yang valid.');
        }

        if ($intent === 'link') {
            if (! Auth::check() || (int) Auth::id() !== (int) $linkUserId) {
                return redirect()->route('login')
                    ->with('error', 'Sesi login berubah. Silakan masuk kembali untuk menghubungkan akun Google.');
            }

            /** @var Akun $akun */
            $akun = Auth::user();

            $sudahDipakai = Akun::where('google_id', $googleId)
                ->where('id_akun', '!=', $akun->id_akun)
                ->exists();

            if ($sudahDipakai) {
                return redirect()->route('profile.index')
                    ->with('error', 'Akun Google tersebut sudah tertaut ke akun lain.');
            }

            $akun->update([
                'google_id' => $googleId,
                'google_email' => $googleEmail,
            ]);

            return redirect()->route('profile.index')
                ->with('success', "Akun Google ({$googleEmail}) berhasil dihubungkan untuk login cepat.");
        }

        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        // Hanya izinkan login dengan akun Google yang sudah tertaut secara eksplisit.
        $akun = Akun::where('google_id', $googleId)->first();

        if (! $akun) {
            return redirect()->route('login')
                ->with('error', 'Akun Google ini belum terdaftar. Masuk menggunakan username/email terlebih dahulu, lalu hubungkan akun Google di menu Profil.');
        }

        if (! $akun->isAktif()) {
            return redirect()->route('login')
                ->with('error', 'Akun Anda sedang dinonaktifkan oleh Owner.');
        }

        Auth::login($akun);
        $request->session()->regenerate();

        $intended = $request->session()->pull('url.intended');
        $target = ($intended && rtrim($intended, '/') !== rtrim(url('/'), '/'))
            ? $intended
            : route('dashboard');

        return redirect($target)
            ->with('success', "Selamat datang kembali, {$akun->nama}!");
    }

    private function isConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }
}
