@extends('layouts.app')
@section('title', 'Riwayat notifikasi')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <p class="text-sm text-gray-500 mb-1">Notifikasi</p>
        <h1 class="font-display text-2xl font-bold">Riwayat notifikasi</h1>
    </div>
    <form method="POST" action="{{ route('notifications.read-all') }}">
        @csrf
        <button class="px-4 py-2 rounded-full text-white font-semibold text-sm" style="background:var(--color-brand)">Tandai semua dibaca</button>
    </form>
</div>
<div class="rounded-2xl border overflow-hidden bg-white divide-y" style="border-color:var(--color-border)">
    @forelse($notifications as $notification)
        <div class="flex flex-wrap items-center justify-between gap-3 p-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="font-semibold">{{ $notification->title }}</h2>
                    <span class="badge {{ $notification->read_at ? 'badge-neutral' : 'badge-brand' }}">{{ $notification->read_at ? 'Dibaca' : 'Belum dibaca' }}</span>
                </div>
                <p class="text-sm text-gray-600 mt-1">{{ $notification->message }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $notification->created_at->format('d M Y H:i') }}</p>
            </div>
            <div class="flex items-center gap-3">
                @if(! $notification->read_at)
                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                        @csrf
                        <button class="text-sm font-semibold text-accent-700">Tandai dibaca</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('notifications.open', $notification->id) }}">
                    @csrf
                    <button class="text-sm font-semibold text-gray-600">Buka detail</button>
                </form>
            </div>
        </div>
    @empty
        <p class="p-8 text-center text-sm text-gray-500">Belum ada riwayat notifikasi.</p>
    @endforelse
</div>
<div class="mt-4">{{ $notifications->links() }}</div>
@endsection
