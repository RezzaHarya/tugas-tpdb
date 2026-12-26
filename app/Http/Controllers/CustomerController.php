<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $customerQuery = Customer::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama', 'like', "%{$q}%")
                        ->orWhere('no_whatsapp', 'like', "%{$q}%");
                });
            });

        $customers = (clone $customerQuery)->withCount('pesanan')
            ->orderByDesc('id_customer')
            ->paginate(25)
            ->withQueryString();

        $customerCategoryChart = (clone $customerQuery)
            ->selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');
        $topCustomersChart = (clone $customerQuery)->withCount('pesanan')
            ->orderByDesc('pesanan_count')
            ->orderBy('nama')
            ->limit(5)
            ->get();

        $tahunAktif = (int) now()->year;
        $monthlyActiveRows = Pesanan::query()
            ->whereYear('tanggal_pesan', $tahunAktif)
            ->get(['tanggal_pesan', 'id_customer'])
            ->groupBy(fn ($order) => (int) $order->tanggal_pesan->format('n'))
            ->map(fn ($orders) => $orders->pluck('id_customer')->unique()->count());
        $pelangganAktifTahunan = collect(range(1, 12))->map(fn ($month) => (int) ($monthlyActiveRows[$month] ?? 0));
        $bulanAktif = (int) now()->month;
        $pelangganBulanIni = (int) ($pelangganAktifTahunan[$bulanAktif - 1] ?? 0);
        $pelangganBulanLalu = (int) Pesanan::query()
            ->whereYear('tanggal_pesan', now()->copy()->subMonth()->year)
            ->whereMonth('tanggal_pesan', now()->copy()->subMonth()->month)
            ->distinct('id_customer')
            ->count('id_customer');
        $perubahanPelanggan = $pelangganBulanIni - $pelangganBulanLalu;
        $persenPerubahanPelanggan = $pelangganBulanLalu > 0
            ? (int) round(($perubahanPelanggan / $pelangganBulanLalu) * 100)
            : null;

        return view('customer.index', compact(
            'customers', 'q', 'customerCategoryChart', 'topCustomersChart', 'tahunAktif',
            'pelangganAktifTahunan', 'pelangganBulanIni', 'pelangganBulanLalu',
            'perubahanPelanggan', 'persenPerubahanPelanggan'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'regex:/^[\pL\s\.\-\(\)\']+$/u'],
            'no_whatsapp' => ['required', 'regex:/^(08|628)[0-9]{8,12}$/', 'unique:customer,no_whatsapp'],
            'email' => ['nullable', 'email', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'kategori' => ['required', Rule::in(['Member', 'Non-Member'])],
        ], [
            'no_whatsapp.regex' => 'Nomor WhatsApp wajib diawali angka 08 atau 628 (10-14 digit).',
            'no_whatsapp.unique' => 'Nomor WhatsApp sudah terdaftar.',
        ]);

        Customer::create($validated);

        return redirect()->route('customer.index')->with('success', 'Data customer berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'regex:/^[\pL\s\.\-\(\)\']+$/u'],
            'no_whatsapp' => ['required', 'regex:/^(08|628)[0-9]{8,12}$/', Rule::unique('customer', 'no_whatsapp')->ignore($customer->id_customer, 'id_customer')],
            'email' => ['nullable', 'email', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'kategori' => ['required', Rule::in(['Member', 'Non-Member'])],
        ]);

        $customer->update($validated);

        return redirect()->route('customer.index')->with('success', 'Data customer berhasil diubah.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $customer = Customer::withCount('pesanan')->findOrFail($id);

        if ($customer->pesanan_count > 0) {
            return redirect()->route('customer.index')->with('error', 'Data tidak dapat dihapus karena customer masih memiliki pesanan.');
        }

        $customer->delete();

        return redirect()->route('customer.index')->with('success', 'Data customer berhasil dihapus.');
    }
}
