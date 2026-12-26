<?php

namespace App\Services;

use App\Models\Akun;
use App\Models\NotificationHistory;
use App\Models\PengadaanKaos;
use App\Models\Pesanan;

class NotificationFeed
{
    public function sync(Akun $user): void
    {
        $records = [];
        $orders = Pesanan::query();
        if (! $user->isOwner()) {
            $orders->where('id_cabang', $user->id_cabang);
        }

        $urgent = (clone $orders)->where('status_pesanan', '!=', 'Selesai')
            ->whereDate('deadline', '<=', now()->addDays(3)->toDateString())
            ->orderBy('deadline')->limit(50)->get();

        foreach ($urgent as $order) {
            $date = $order->deadline->toDateString();
            $records[] = $this->record($user, "deadline:{$order->id_pesanan}:{$date}", 'Tenggat pesanan',
                "{$order->nomor_pesanan} memiliki tenggat {$order->deadline->format('d M Y')}.",
                'deadline', $order->id_pesanan);
        }

        $payments = (clone $orders)->where('sisa_piutang', '>', 0)
            ->where('updated_at', '>=', now()->subDays(7))->latest('updated_at')->limit(30)->get();
        foreach ($payments as $order) {
            $records[] = $this->record($user, "piutang:{$order->id_pesanan}:{$order->sisa_piutang}", 'Sisa piutang',
                $order->nomor_pesanan.' memiliki sisa Rp '.number_format($order->sisa_piutang, 0, ',', '.').'.',
                'piutang', $order->id_pesanan);
        }

        $procurements = PengadaanKaos::query()
            ->whereHas('pesanan', function ($query) use ($user) {
                if (! $user->isOwner()) {
                    $query->where('id_cabang', $user->id_cabang);
                }
            })
            ->where('updated_at', '>=', now()->subDays(7))->latest('updated_at')->limit(30)->get();
        foreach ($procurements as $po) {
            $records[] = $this->record($user, "po:{$po->id_pengadaan}:{$po->status_pengadaan}", 'Status pengadaan',
                "{$po->nomor_po} · {$po->status_pengadaan}", 'pengadaan', $po->id_pesanan);
        }

        foreach (array_chunk($records, 100) as $chunk) {
            NotificationHistory::query()->insertOrIgnore($chunk);
        }
    }

    private function record(Akun $user, string $key, string $title, string $message, string $kind, int $orderId): array
    {
        return [
            'id_akun' => $user->id_akun,
            'event_key' => $key,
            'title' => $title,
            'message' => $message,
            'kind' => $kind,
            'id_pesanan' => $orderId,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
