<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        /** @var Akun $akun */
        $akun = Auth::user()->loadMissing('cabang:id_cabang,nama_cabang');

        return view('profile.index', compact('akun'));
    }

    public function unlinkGoogle(): RedirectResponse
    {
        /** @var Akun $akun */
        $akun = Auth::user();

        if (! $akun->google_id) {
            return redirect()->route('profile.index')
                ->with('error', 'Akun Google belum tertaut.');
        }

        $akun->update([
            'google_id' => null,
            'google_email' => null,
        ]);

        return redirect()->route('profile.index')
            ->with('success', 'Tautan akun Google berhasil diputuskan.');
    }
}
