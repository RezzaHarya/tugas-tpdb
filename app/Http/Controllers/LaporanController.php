<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\PengadaanKaos;
use App\Models\Pesanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->buildReportData($request, paginate: true);

        return view('laporan.index', $data);
    }

    public function exportPdf(Request $request): Response
    {
        $data = $this->buildReportData($request, paginate: false);

        $pdf = Pdf::loadView('laporan.pdf', $data)
            ->setPaper('a4', 'landscape');

        $filename = sprintf('Laporan-PrintCraft-%04d-%02d.pdf', $data['tahun'], $data['bulan']);

        return $pdf->download($filename);
    }

    private function buildReportData(Request $request, bool $paginate): array
    {
        $user = $request->user();
        $isOwner = $user->isOwner();

        $bulan = $request->integer('bulan', (int) now()->month);
        $tahun = $request->integer('tahun', (int) now()->year);
        $cabangId = $isOwner ? ($request->filled('cabang') ? $request->integer('cabang') : null) : $user->id_cabang;

        $baseQuery = Pesanan::with(['customer', 'cabang', 'bahan', 'ukuran', 'jenisSablon', 'pembayaran'])
            ->whereMonth('tanggal_pesan', $bulan)
            ->whereYear('tanggal_pesan', $tahun);

        if ($cabangId) {
            $baseQuery->where('id_cabang', $cabangId);
        }

        $agg = (clone $baseQuery)
            ->selectRaw('COUNT(*) as total_pesanan, COALESCE(SUM(jumlah), 0) as total_kaos, COALESCE(SUM(total_harga), 0) as total_omzet, COALESCE(SUM(sisa_piutang), 0) as total_piutang, COALESCE(SUM(harga_dasar), 0) as estimasi_hpp')
            ->first();

        // D14 TPDB: pengeluaran = biaya pembelian kaos polos (pengadaan x harga beli) pada periode & cabang terpilih
        $pengeluaranQuery = PengadaanKaos::join('pesanan', 'pengadaan_kaos.id_pesanan', '=', 'pesanan.id_pesanan')
            ->join('harga_beli_kaos', 'pengadaan_kaos.id_harga_beli', '=', 'harga_beli_kaos.id_harga_beli')
            ->whereMonth('pesanan.tanggal_pesan', $bulan)
            ->whereYear('pesanan.tanggal_pesan', $tahun);
        if ($cabangId) {
            $pengeluaranQuery->where('pesanan.id_cabang', $cabangId);
        }
        $totalPengeluaran = (clone $pengeluaranQuery)
            ->selectRaw('COALESCE(SUM(pengadaan_kaos.jumlah * harga_beli_kaos.nilai_harga), 0) as total')
            ->value('total');
        $ringkasan = [
            'total_pesanan' => (int) $agg->total_pesanan,
            'total_kaos' => (int) $agg->total_kaos,
            'total_omzet' => (int) $agg->total_omzet,
            'total_piutang' => (int) $agg->total_piutang,
            'total_terbayar' => (int) $agg->total_omzet - (int) $agg->total_piutang,
            'estimasi_hpp' => (int) $agg->estimasi_hpp,
            'total_pengeluaran' => (int) $totalPengeluaran,
            'estimasi_laba' => (int) $agg->total_omzet - (int) $totalPengeluaran,
        ];

        $monthlyOmzetRows = Pesanan::query()
            ->whereYear('tanggal_pesan', $tahun)
            ->when($cabangId, fn ($query) => $query->where('id_cabang', $cabangId))
            ->get(['tanggal_pesan', 'total_harga'])
            ->groupBy(fn ($order) => (int) $order->tanggal_pesan->format('n'))
            ->map(fn ($orders) => (int) $orders->sum('total_harga'));
        $omzetTahunan = collect(range(1, 12))->map(fn ($month) => (int) ($monthlyOmzetRows[$month] ?? 0));
        $bulanSebelumnya = \Carbon\Carbon::create($tahun, $bulan, 1)->subMonth();
        $omzetBulanSebelumnya = (int) Pesanan::query()
            ->whereMonth('tanggal_pesan', $bulanSebelumnya->month)
            ->whereYear('tanggal_pesan', $bulanSebelumnya->year)
            ->when($cabangId, fn ($query) => $query->where('id_cabang', $cabangId))
            ->sum('total_harga');
        $omzetBulanTerpilih = (int) ($omzetTahunan[$bulan - 1] ?? 0);
        $perubahanOmzet = $omzetBulanTerpilih - $omzetBulanSebelumnya;
        $persenPerubahanOmzet = $omzetBulanSebelumnya > 0
            ? (int) round(($perubahanOmzet / $omzetBulanSebelumnya) * 100)
            : null;

        $pesananList = $paginate
            ? $baseQuery->orderByDesc('tanggal_pesan')->paginate(25)->withQueryString()
            : $baseQuery->orderByDesc('tanggal_pesan')->get();

        $cabangs = $isOwner ? Cabang::orderBy('nama_cabang')->get() : collect();
        $selectedCabang = $cabangId ? Cabang::find($cabangId) : null;

        return compact(
            'pesananList',
            'ringkasan',
            'bulan',
            'tahun',
            'cabangId',
            'selectedCabang',
            'cabangs',
            'isOwner',
            'omzetTahunan',
            'omzetBulanTerpilih',
            'omzetBulanSebelumnya',
            'perubahanOmzet',
            'persenPerubahanOmzet'
        );
    }
}
