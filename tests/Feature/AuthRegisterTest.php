<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRegisterTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan halaman pendaftaran menampilkan kolom identitas siswa.
     */
    public function test_peminjam_can_open_registration_page(): void
    {
        $this->get('/daftar')
            ->assertOk()
            ->assertSee('Daftar sebagai peminjam')
            ->assertSee('NISN')
            ->assertSee('Kelas');
    }

    /**
     * Memastikan akun baru menunggu persetujuan dan menyimpan data siswa.
     */
    public function test_registration_waits_for_admin_approval(): void
    {
        $this->post(route('register'), [
            'name' => 'Peminjam Baru',
            'email' => 'peminjam@example.com',
            'nisn' => '1234567890',
            'class' => 'X IPA 1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('login'));

        $this->assertGuest();

        $user = User::where('email', 'peminjam@example.com')->firstOrFail();

        $this->assertSame('user', $user->role);
        $this->assertSame('pending', $user->approval_status);
        $this->assertSame('1234567890', $user->nisn);
        $this->assertSame('X IPA 1', $user->class);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'activity' => 'Akun didaftarkan',
            'description' => 'Peminjam Baru mendaftar sebagai peminjam.',
        ]);
    }

    /**
     * Memastikan akun yang belum disetujui tidak dapat masuk.
     */
    public function test_pending_user_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'pending@example.com',
            'password' => 'password123',
            'approval_status' => 'pending',
        ]);

        $this->post(route('login'), [
            'email' => 'pending@example.com',
            'password' => 'password123',
        ])->assertSessionHasErrors(['email']);

        $this->assertGuest();
    }
}
