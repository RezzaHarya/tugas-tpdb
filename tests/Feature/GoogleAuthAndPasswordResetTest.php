<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Cabang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class GoogleAuthAndPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private function createOwner(): Akun
    {
        return Akun::create([
            'nama' => 'Owner Pusat',
            'email' => 'owner@dutamedia.com',
            'username' => 'owner',
            'password_hash' => Hash::make('Password123'),
            'peran' => 'Owner',
            'id_cabang' => null,
            'status' => 'Aktif',
        ]);
    }

    private function createAdmin(array $overrides = []): Akun
    {
        $cabang = Cabang::create([
            'nama_cabang' => 'Cabang Sleman',
            'alamat' => 'Jl. Kaliurang',
            'no_telp' => '081234567890',
            'status_aktif' => true,
        ]);

        return Akun::create(array_merge([
            'nama' => 'Admin Sleman',
            'email' => 'admin@dutamedia.com',
            'username' => 'adminsleman',
            'password_hash' => Hash::make('Password123'),
            'peran' => 'Admin',
            'id_cabang' => $cabang->id_cabang,
            'status' => 'Aktif',
        ], $overrides));
    }

    private function mockGoogleUser(string $id, string $email, bool $verified = true): void
    {
        $googleUser = new SocialiteUser();
        $googleUser->map([
            'id' => $id,
            'email' => $email,
            'name' => 'Google User',
        ]);
        $googleUser->setRaw(['email_verified' => $verified]);

        $provider = Mockery::mock('Laravel\Socialite\Contracts\Provider');
        $provider->shouldReceive('user')->once()->andReturn($googleUser);

        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);
    }

    public function test_google_login_rejects_unconfigured_env_gracefully(): void
    {
        config(['services.google.client_id' => null, 'services.google.client_secret' => null]);

        $this->get(route('auth.google.redirect'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');
    }

    public function test_google_login_rejects_unlinked_account_and_never_creates_akun(): void
    {
        config(['services.google.client_id' => 'cid', 'services.google.client_secret' => 'csec']);
        $this->createAdmin(['email' => 'admin@dutamedia.com']);
        $this->mockGoogleUser('gid-unknown', 'admin@dutamedia.com');

        $this->withSession(['google_oauth_intent' => 'login'])
            ->get(route('auth.google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertGuest();
        $this->assertDatabaseCount('akun', 1);
    }

    public function test_logged_in_admin_can_link_google_and_then_login_with_it(): void
    {
        config(['services.google.client_id' => 'cid', 'services.google.client_secret' => 'csec']);
        $admin = $this->createAdmin();

        $this->mockGoogleUser('gid-admin-1', 'admin.personal@gmail.com');

        $this->actingAs($admin)
            ->withSession([
                'google_oauth_intent' => 'link',
                'google_oauth_user_id' => $admin->id_akun,
            ])
            ->get(route('auth.google.callback'))
            ->assertRedirect(route('profile.index'))
            ->assertSessionHas('success');

        $admin->refresh();
        $this->assertSame('gid-admin-1', $admin->google_id);
        $this->assertSame('admin.personal@gmail.com', $admin->google_email);

        auth()->logout();
        $this->mockGoogleUser('gid-admin-1', 'admin.personal@gmail.com');

        $this->withSession(['google_oauth_intent' => 'login'])
            ->get(route('auth.google.callback'))
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_google_login_blocks_inactive_linked_account(): void
    {
        config(['services.google.client_id' => 'cid', 'services.google.client_secret' => 'csec']);
        $this->createAdmin([
            'google_id' => 'gid-inactive',
            'google_email' => 'inactive@gmail.com',
            'status' => 'Nonaktif',
        ]);
        $this->mockGoogleUser('gid-inactive', 'inactive@gmail.com');

        $this->withSession(['google_oauth_intent' => 'login'])
            ->get(route('auth.google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_cannot_link_google_account_already_used_by_another_user(): void
    {
        config(['services.google.client_id' => 'cid', 'services.google.client_secret' => 'csec']);
        $owner = $this->createOwner();
        $admin = $this->createAdmin([
            'google_id' => 'gid-taken',
            'google_email' => 'taken@gmail.com',
        ]);

        $this->mockGoogleUser('gid-taken', 'taken@gmail.com');

        $this->actingAs($owner)
            ->withSession([
                'google_oauth_intent' => 'link',
                'google_oauth_user_id' => $owner->id_akun,
            ])
            ->get(route('auth.google.callback'))
            ->assertRedirect(route('profile.index'))
            ->assertSessionHas('error');

        $this->assertNull($owner->fresh()->google_id);
        $this->assertSame('gid-taken', $admin->fresh()->google_id);
    }

    public function test_owner_can_unlink_admin_google_and_admin_cannot(): void
    {
        $owner = $this->createOwner();
        $admin = $this->createAdmin([
            'google_id' => 'gid-admin',
            'google_email' => 'admin@gmail.com',
        ]);

        $this->actingAs($admin)
            ->delete(route('akun.google.unlink', $admin->id_akun))
            ->assertStatus(403);

        $this->actingAs($owner)
            ->delete(route('akun.google.unlink', $admin->id_akun))
            ->assertRedirect(route('akun.index'))
            ->assertSessionHas('success');

        $this->assertNull($admin->fresh()->google_id);
        $this->assertNull($admin->fresh()->google_email);
    }

    public function test_owner_reset_password_form_posts_without_method_mismatch(): void
    {
        $owner = $this->createOwner();
        $admin = $this->createAdmin();

        $response = $this->actingAs($owner)->get(route('akun.index'));
        $response->assertOk();
        $html = $response->getContent();
        $this->assertMatchesRegularExpression('/<form id="reset-form"[^>]*method="POST"/', $html);
        preg_match('/<form id="reset-form".*?<\/form>/s', $html, $resetForm);
        $this->assertNotEmpty($resetForm);
        $this->assertStringNotContainsString('_method', $resetForm[0]);

        $this->actingAs($owner)
            ->post(route('akun.reset-password', $admin->id_akun), ['password' => 'Baru12345'])
            ->assertRedirect(route('akun.index'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('Baru12345', $admin->fresh()->password_hash));
    }

    public function test_expired_password_reset_token_is_rejected(): void
    {
        $admin = $this->createAdmin();
        $token = 'token-expired-123';

        DB::table('password_reset_tokens')->insert([
            'email' => $admin->email,
            'token' => Hash::make($token),
            'created_at' => now()->subMinutes(65),
        ]);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $admin->email,
            'password' => 'Baru12345',
            'password_confirmation' => 'Baru12345',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertFalse(Hash::check('Baru12345', $admin->fresh()->password_hash));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $admin->email]);
    }
}
