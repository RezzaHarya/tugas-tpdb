<?php

namespace App\Http\Controllers;

use App\Models\DaftarMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Mengelola alur pendaftaran member online tanpa login (PC-003).
 */
class DaftarMemberController extends Controller
{
    public function create(): View
    {
        return view('member.form', [
            'potongan' => DaftarMember::ambilDaftarPotonganAktif(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->only(['nama', 'no_whatsapp', 'email', 'alamat']);

        if (! empty($data['no_whatsapp'])) {
            $data['no_whatsapp'] = preg_replace('/^62/', '0', trim((string) $data['no_whatsapp']));
        }

        if (isset($data['email'])) {
            $data['email'] = trim((string) $data['email']);
            if ($data['email'] === '') {
                $data['email'] = null;
            }
        }

        $validator = DaftarMember::validasiData($data);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        if (DaftarMember::nomorWhatsappTerdaftar($data['no_whatsapp'])) {
            return back()
                ->withErrors(['no_whatsapp' => 'Nomor WhatsApp sudah terdaftar sebagai member.'])
                ->withInput();
        }

        $memberData = DaftarMember::buatDataMember($data, DaftarMember::ambilKategoriMember());
        $idCustomer = DaftarMember::simpanMember($memberData);

        return redirect()->route('member.success')->with('member_id', $idCustomer);
    }

    public function berhasil(): View|RedirectResponse
    {
        $member = DaftarMember::find(session('member_id'));

        if (! $member) {
            return redirect()->route('member.create');
        }

        return view('member.berhasil', [
            'member' => $member,
            'potongan' => DaftarMember::ambilDaftarPotonganAktif(),
        ]);
    }
}
