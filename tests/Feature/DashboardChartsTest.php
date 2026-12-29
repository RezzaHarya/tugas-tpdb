<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Pesanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardChartsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_uses_scoped_monthly_totals_and_three_latest_orders(): void
    {
        $this->seed();
        $admin = Akun::where('username', 'adminpusat')->firstOrFail();
        $order = Pesanan::where('id_cabang', $admin->id_cabang)->firstOrFail();
        for ($i = 1; $i <= 4; $i++) {
            $copy = $order->replicate();
            $copy->nomor_pesanan = 'TEST-'.$i;
            $copy->tanggal_pesan = now()->toDateString();
            $copy->created_at = now()->addMinutes($i);
            $copy->save();
        }

        $completed = $order->replicate();
        $completed->nomor_pesanan = 'TEST-SELESAI';
        $completed->status_pesanan = 'Selesai';
        $completed->created_at = now()->addMinutes(10);
        $completed->save();

        $response = $this->actingAs($admin)->get(route('dashboard'));
        $response->assertOk()->assertSee('Grafik omzet')->assertSee('Distribusi pesanan')
            ->assertSee('Show more');
        $latest = $response->viewData('pesananTerbaru');
        $this->assertCount(3, $latest);
        $this->assertSame(['TEST-4', 'TEST-3', 'TEST-2'], $latest->pluck('nomor_pesanan')->all());
        $this->assertTrue($latest->every(fn ($item) => (int) $item->id_cabang === (int) $admin->id_cabang));
        $this->assertCount(6, $response->viewData('trenOmzet'));
        $this->assertGreaterThanOrEqual(4 * $order->total_harga, $response->viewData('trenOmzet')->last()['total']);
        $this->get(route('pesanan.index', ['urut' => 'terbaru']))->assertOk()->assertSee('TEST-1')->assertSee('TEST-SELESAI');
    }
}
