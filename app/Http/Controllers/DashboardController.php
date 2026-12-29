<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Bahan;
use App\Models\JenisSablon;
use App\Models\Pesanan;
use App\Models\Ukuran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $cabangId = $user->isOwner() ? $request->query('cabang_id') : $user->id_cabang;

        $baseQuery = Pesanan::query();
        if ($cabangId) {
            $baseQuery->where('id_cabang', $cabangId);
        }

        $cutoff = now()->addDays(3)->toDateString();
        $agg = (clone $baseQuery)->selectRaw(
            'COUNT(*) as total_pesanan,
             COALESCE(SUM(total_harga), 0) as total_omset,
             COALESCE(SUM(jumlah), 0) as total_pcs,
             COALESCE(SUM(CASE WHEN sisa_piutang > 0 THEN sisa_piutang ELSE 0 END), 0) as sisa_piutang,
             SUM(CASE WHEN sisa_piutang > 0 THEN 1 ELSE 0 END) as jumlah_piutang_invoice,
             SUM(CASE WHEN status_pesanan != \'Selesai\' AND deadline <= ? THEN 1 ELSE 0 END) as tenggat_kritis',
            [$cutoff]
        )->first();

        $totalOmset = (int) $agg->total_omset;
        $totalPesanan = (int) $agg->total_pesanan;
        $totalPcs = (int) $agg->total_pcs;
        $sisaPiutang = (int) $agg->sisa_piutang;
        $jumlahPiutangInvoice = (int) $agg->jumlah_piutang_invoice;
        $tenggatKritis = (int) $agg->tenggat_kritis;

        $stageOrder = ['Menunggu Bahan', 'Produksi Sablon', 'Selesai Sablon', 'Siap Diambil', 'Selesai'];
        $stageCounts = (clone $baseQuery)
            ->selectRaw('status_pesanan, COUNT(*) as total')
            ->groupBy('status_pesanan')
            ->pluck('total', 'status_pesanan');

        $tahapanProduksi = collect($stageOrder)->mapWithKeys(fn ($st) => [$st => (int) ($stageCounts[$st] ?? 0)]);

        $pesananAktif = Pesanan::with(['customer', 'cabang', 'bahan', 'jenisSablon'])
            ->when($cabangId, fn ($q) => $q->where('id_cabang', $cabangId))
            ->where('status_pesanan', '!=', 'Selesai')
            ->orderBy('deadline')
            ->orderBy('id_pesanan')
            ->get();

        // Order value by order month, including months without orders.
        $firstMonth = now()->startOfMonth()->subMonths(5);
        $monthKeyExpression = DB::connection()->getDriverName() === 'pgsql'
            ? "to_char(tanggal_pesan, 'YYYY-MM')"
            : 'substr(tanggal_pesan, 1, 7)';
        $monthlyTotals = (clone $baseQuery)
            ->whereDate('tanggal_pesan', '>=', $firstMonth->toDateString())
            ->whereDate('tanggal_pesan', '<=', now()->endOfMonth()->toDateString())
            ->selectRaw("{$monthKeyExpression} as bulan, SUM(total_harga) as total")
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $trenOmzet = collect(range(0, 5))->map(function ($offset) use ($firstMonth, $monthlyTotals) {
            $month = $firstMonth->copy()->addMonths($offset);
            return [
                'label' => $month->translatedFormat('M Y'),
                'total' => (int) ($monthlyTotals[$month->format('Y-m')] ?? 0),
            ];
        });

        $monthlyOrderCounts = (clone $baseQuery)
            ->whereDate('tanggal_pesan', '>=', $firstMonth->toDateString())
            ->whereDate('tanggal_pesan', '<=', now()->endOfMonth()->toDateString())
            ->selectRaw("{$monthKeyExpression} as bulan, COUNT(*) as total")
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $trenPesanan = collect(range(0, 5))->map(function ($offset) use ($firstMonth, $monthlyOrderCounts) {
            $month = $firstMonth->copy()->addMonths($offset);
            return [
                'label' => $month->translatedFormat('M'),
                'total' => (int) ($monthlyOrderCounts[$month->format('Y-m')] ?? 0),
            ];
        });

        $ringkasanPembayaran = [
            'terbayar' => max(0, $totalOmset - $sisaPiutang),
            'piutang' => $sisaPiutang,
        ];

        $kategoriCustomer = (clone $baseQuery)
            ->join('customer', 'pesanan.id_customer', '=', 'customer.id_customer')
            ->selectRaw('customer.kategori as kategori, COUNT(DISTINCT customer.id_customer) as total')
            ->groupBy('customer.kategori')
            ->pluck('total', 'kategori');

        $penggunaanBahan = (clone $baseQuery)
            ->join('bahan', 'pesanan.id_bahan', '=', 'bahan.id_bahan')
            ->selectRaw('bahan.nama_bahan as label, SUM(pesanan.jumlah) as total')
            ->groupBy('bahan.id_bahan', 'bahan.nama_bahan')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $jumlahKomponenMaster = [
            'Bahan' => Bahan::count(),
            'Ukuran' => Ukuran::count(),
            'Jenis sablon' => JenisSablon::count(),
        ];

        $pesananTerbaru = (clone $baseQuery)
            ->where('status_pesanan', '!=', 'Selesai')
            ->with(['customer', 'bahan'])
            ->orderByDesc('created_at')
            ->orderByDesc('id_pesanan')
            ->limit(3)
            ->get();

        $cabangs = $user->isOwner() ? Cabang::where('status_aktif', true)->get() : collect();
        $bebanCabang = $user->isOwner()
            ? Cabang::where('status_aktif', true)
                ->withCount('pesanan')
                ->withSum('pesanan', 'total_harga')
                ->orderByDesc('pesanan_sum_total_harga')
                ->get()
            : collect();

        return view('dashboard.index', compact(
            'user',
            'totalOmset',
            'totalPesanan',
            'totalPcs',
            'sisaPiutang',
            'jumlahPiutangInvoice',
            'tenggatKritis',
            'tahapanProduksi',
            'pesananAktif',
            'pesananTerbaru',
            'trenOmzet',
            'trenPesanan',
            'ringkasanPembayaran',
            'kategoriCustomer',
            'penggunaanBahan',
            'jumlahKomponenMaster',
            'cabangs',
            'bebanCabang',
            'cabangId'
        ));
    }
}
