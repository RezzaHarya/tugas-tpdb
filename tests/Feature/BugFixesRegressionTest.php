<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Bahan;
use App\Models\Cabang;
use App\Models\Customer;
use App\Models\PengadaanKaos;
use App\Models\Pesanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BugFixesRegressionTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): Akun
    {
        return Akun::where('username', 'owner')->firstOrFail();
    }

    public function test_partial_arrival_keeps_order_waiting_and_over_order_after_arrival_is_blocked(): void
    {
        $this->seed();
        $owner = $this->owner();
        $order = Pesanan::where('nomor_pesanan', 'ORD-2026-103')->firstOrFail();
        $firstPo = $order->pengadaanKaos()->firstOrFail();
        $firstPo->update(['jumlah' => 20]);

        $secondPo = PengadaanKaos::create([
            'nomor_po' => 'PO-TEST-002',
            'id_pesanan' => $order->id_pesanan,
            'id_harga_beli' => $firstPo->id_harga_beli,
            'pemasok' => 'Vendor Kedua',
            'jumlah' => 30,
            'tanggal_pengadaan' => now()->toDateString(),
            'status_pengadaan' => 'Dipesan ke Vendor',
        ]);

        $this->actingAs($owner)
            ->patch(route('pengadaan.status', $firstPo->id_pengadaan), ['status_pengadaan' => 'Tiba di Cabang'])
            ->assertRedirect();
        $this->assertSame('Menunggu Bahan', $order->fresh()->status_pesanan);

        // PO yang sudah tiba tetap dihitung sebagai jumlah yang sudah dipesan
        $this->actingAs($owner)
            ->post(route('pengadaan.store'), [
                'id_pesanan' => $order->id_pesanan,
                'id_harga_beli' => $firstPo->id_harga_beli,
                'pemasok' => 'Vendor Ketiga',
                'jumlah' => 1,
                'tanggal_pengadaan' => now()->toDateString(),
            ])
            ->assertSessionHas('error');
        $this->assertSame(2, $order->pengadaanKaos()->count());

        $this->actingAs($owner)
            ->patch(route('pengadaan.status', $secondPo->id_pengadaan), ['status_pengadaan' => 'Tiba di Cabang'])
            ->assertRedirect();
        $this->assertSame('Produksi Sablon', $order->fresh()->status_pesanan);

        // Setelah seluruh kaos tiba, penambahan PO baru tetap ditolak
        $this->actingAs($owner)
            ->post(route('pengadaan.store'), [
                'id_pesanan' => $order->id_pesanan,
                'id_harga_beli' => $firstPo->id_harga_beli,
                'pemasok' => 'Vendor Keempat',
                'jumlah' => 1,
                'tanggal_pengadaan' => now()->toDateString(),
            ])
            ->assertSessionHas('error');
        $this->assertSame(2, $order->pengadaanKaos()->count());
    }

    public function test_laporan_shows_pengadaan_expenditure_in_page_and_pdf(): void
    {
        $this->seed();
        $owner = $this->owner();
        $order = Pesanan::where('nomor_pesanan', 'ORD-2026-103')->firstOrFail();
        $params = [
            'bulan' => $order->tanggal_pesan->month,
            'tahun' => $order->tanggal_pesan->year,
            'cabang' => $order->id_cabang,
        ];

        $response = $this->actingAs($owner)->get(route('laporan.index', $params));
        $response->assertOk()
            ->assertSee('Pengeluaran pengadaan')
            ->assertSee('2.300.000');

        $ringkasan = $response->viewData('ringkasan');
        $this->assertSame(2_300_000, $ringkasan['total_pengeluaran']);
        $this->assertSame($ringkasan['total_omzet'] - 2_300_000, $ringkasan['estimasi_laba']);

        $this->actingAs($owner)
            ->get(route('laporan.pdf', $params))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_wop_preview_and_pdf_render_all_purchase_orders(): void
    {
        $this->seed();
        $owner = $this->owner();
        $order = Pesanan::where('nomor_pesanan', 'ORD-2026-103')->firstOrFail();
        $po = $order->pengadaanKaos()->firstOrFail();

        PengadaanKaos::create([
            'nomor_po' => 'PO-TEST-WOP',
            'id_pesanan' => $order->id_pesanan,
            'id_harga_beli' => $po->id_harga_beli,
            'pemasok' => 'Vendor Tambahan',
            'jumlah' => 10,
            'tanggal_pengadaan' => now()->toDateString(),
            'status_pengadaan' => 'Dalam Pengiriman',
        ]);

        $this->actingAs($owner)
            ->get(route('wop.preview', $order->id_pesanan))
            ->assertOk()
            ->assertSee($po->nomor_po)
            ->assertSee('PO-TEST-WOP')
            ->assertSee('Vendor Tambahan');

        $this->actingAs($owner)
            ->get(route('wop.pdf', $order->id_pesanan))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_master_search_and_unique_updates_work(): void
    {
        $this->seed();
        $owner = $this->owner();

        $potonganResponse = $this->actingAs($owner)
            ->get(route('master.index', ['tab' => 'potongan', 'q' => '8']))
            ->assertOk()
            ->assertSee('8%');
        $this->assertCount(1, $potonganResponse->viewData('potongans'));
        $this->assertSame(8, (int) $potonganResponse->viewData('potongans')->first()->persentase_potongan);

        $bahan = Bahan::where('nama_bahan', 'Cotton Combed 24s')->firstOrFail();
        $this->actingAs($owner)
            ->put(route('master.bahan.update', $bahan->id_bahan), [
                'nama_bahan' => 'Cotton Combed 24s',
                'gramasi' => $bahan->gramasi,
                'nilai_harga' => 35000,
            ])
            ->assertRedirect(route('master.index', ['tab' => 'bahan']))
            ->assertSessionHas('success');

        $this->actingAs($owner)
            ->put(route('master.bahan.update', $bahan->id_bahan), [
                'nama_bahan' => 'Cotton Combed 30s',
                'gramasi' => $bahan->gramasi,
                'nilai_harga' => 35000,
            ])
            ->assertSessionHasErrors('nama_bahan');

        $sablon = \App\Models\JenisSablon::where('nama_sablon', 'Sablon DTF Premium')->firstOrFail();
        $this->actingAs($owner)
            ->put(route('master.sablon.update', $sablon->id_jenis_sablon), [
                'nama_sablon' => 'Sablon DTF Premium',
                'area_cetak' => $sablon->area_cetak,
                'tarif' => 15000,
            ])
            ->assertRedirect(route('master.index', ['tab' => 'sablon']))
            ->assertSessionHas('success');
    }

    public function test_cabang_status_toggle_and_modal_field(): void
    {
        $this->seed();
        $owner = $this->owner();

        $this->actingAs($owner)
            ->get(route('cabang.index'))
            ->assertOk()
            ->assertSee('c-status-aktif', false)
            ->assertSee('Status');

        $cabang = Cabang::where('nama_cabang', 'Cabang Solo')->firstOrFail();
        $this->actingAs($owner)
            ->put(route('cabang.update', $cabang->id_cabang), [
                'nama_cabang' => $cabang->nama_cabang,
                'alamat' => $cabang->alamat,
                'no_telp' => $cabang->no_telp,
                'status_aktif' => '0',
            ])
            ->assertRedirect(route('cabang.index'))
            ->assertSessionHas('success');
        $this->assertFalse($cabang->fresh()->status_aktif);

        $this->actingAs($owner)
            ->post(route('cabang.store'), [
                'nama_cabang' => 'Cabang Baru',
                'alamat' => 'Jl. Baru No. 1',
                'no_telp' => '081234567890',
            ])
            ->assertRedirect(route('cabang.index'))
            ->assertSessionHas('success');
        $this->assertTrue(Cabang::where('nama_cabang', 'Cabang Baru')->firstOrFail()->status_aktif);
    }

    public function test_invoice_pdf_redirects_when_customer_data_incomplete(): void
    {
        $this->seed();
        $owner = $this->owner();
        $order = Pesanan::where('nomor_pesanan', 'ORD-2026-101')->firstOrFail();
        Customer::where('id_customer', $order->id_customer)->update(['email' => null]);

        $this->actingAs($owner)
            ->get(route('invoice.pdf', $order->id_pesanan))
            ->assertRedirect(route('customer.index', ['q' => $order->customer->nama]))
            ->assertSessionHas('error');
    }
}
