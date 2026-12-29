<?php

namespace App\Http\Controllers;

use App\Models\NotificationHistory;
use App\Models\Pesanan;
use App\Services\NotificationFeed;
use Illuminate\Http\Request;

class NotificationHistoryController extends Controller
{
    public function index(Request $request, NotificationFeed $feed)
    {
        $user = $request->user();
        $feed->sync($user);
        $notifications = NotificationHistory::where('id_akun', $user->id_akun)
            ->latest('id')->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function readAll(Request $request)
    {
        NotificationHistory::where('id_akun', $request->user()->id_akun)
            ->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai dibaca.');
    }

    public function read(Request $request, int $id)
    {
        $user = $request->user();
        $notification = NotificationHistory::where('id_akun', $user->id_akun)->findOrFail($id);
        if (! $notification->read_at) {
            $notification->update(['read_at' => now()]);
        }

        return redirect()->route('notifications.index')->with('success', 'Notifikasi ditandai dibaca.');
    }

    public function open(Request $request, int $id)
    {
        $user = $request->user();
        $notification = NotificationHistory::where('id_akun', $user->id_akun)->findOrFail($id);
        if (! $notification->read_at) {
            $notification->update(['read_at' => now()]);
        }

        $order = Pesanan::query()->when(! $user->isOwner(), fn ($q) => $q->where('id_cabang', $user->id_cabang))
            ->find($notification->id_pesanan);

        return $order
            ? redirect()->route('pesanan.show', $order->id_pesanan)
            : redirect()->route('notifications.index');
    }
}
