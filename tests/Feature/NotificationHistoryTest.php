<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\NotificationHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NotificationHistoryTest extends TestCase
{
    use RefreshDatabase;

    private function owner(string $username): Akun
    {
        return Akun::create([
            'nama' => $username,
            'email' => $username.'@example.com',
            'username' => $username,
            'password_hash' => Hash::make('password123'),
            'peran' => 'Owner',
            'status' => 'Aktif',
        ]);
    }

    private function notification(Akun $user): NotificationHistory
    {
        return NotificationHistory::create([
            'id_akun' => $user->id_akun,
            'event_key' => 'test:1',
            'title' => 'Tenggat pesanan',
            'message' => 'Pesanan mendekati tenggat.',
            'kind' => 'deadline',
        ]);
    }

    public function test_read_notifications_remain_in_the_users_history(): void
    {
        $user = $this->owner('owner1');
        $notification = $this->notification($user);

        $this->actingAs($user)->get(route('notifications.index'))->assertOk()->assertSee('Belum dibaca');
        $this->post(route('notifications.read-all'))->assertRedirect();
        $this->assertNotNull($notification->fresh()->read_at);
        $this->get(route('notifications.index'))->assertOk()->assertSee('Dibaca');
    }

    public function test_users_cannot_read_another_accounts_notification(): void
    {
        $user = $this->owner('owner1');
        $other = $this->owner('owner2');
        $notification = $this->notification($other);

        $this->actingAs($user)->post(route('notifications.read', $notification->id))->assertNotFound();
        $this->post(route('notifications.read-all'))->assertRedirect();
        $this->assertNull($notification->fresh()->read_at);
        $this->get(route('notifications.index'))->assertOk()->assertDontSee('Pesanan mendekati tenggat.');
    }
}
