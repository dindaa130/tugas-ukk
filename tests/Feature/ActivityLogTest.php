<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan perubahan buku tercatat dan halaman log tidak menyediakan aksi tulis.
     */
    public function test_book_changes_are_logged_automatically_and_activity_logs_are_read_only(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->post(route('admin.books.store'), [
            'title' => 'Laut Bercerita',
            'slug' => 'laut-bercerita',
            'author' => 'Leila S. Chudori',
            'category' => 'Novel',
            'stock' => 3,
        ])->assertRedirect(route('admin.books.index'));

        $book = Book::firstOrFail();
        $this->assertDatabaseHas('activity_logs', [
            'activity' => 'Buku ditambahkan',
            'description' => 'Laut Bercerita',
            'user_id' => $admin->id,
        ]);

        $this->put(route('admin.books.update', $book), [
            'title' => 'Laut Bercerita Edisi Baru',
            'slug' => 'laut-bercerita-edisi-baru',
            'author' => 'Leila S. Chudori',
            'category' => 'Novel',
            'stock' => 4,
        ])->assertRedirect(route('admin.books.index'));

        $book->refresh();
        $this->delete(route('admin.books.destroy', $book))->assertRedirect();

        $this->assertSame(3, ActivityLog::count());
        $this->assertDatabaseHas('activity_logs', [
            'activity' => 'Buku diperbarui',
            'description' => 'Laut Bercerita Edisi Baru',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'activity' => 'Buku dihapus',
            'description' => 'Laut Bercerita Edisi Baru',
        ]);

        $this->get(route('admin.activity-logs.index'))
            ->assertOk()
            ->assertSee('Perubahan akun, buku, dan peminjaman dicatat otomatis.')
            ->assertDontSee('Tambah aktivitas');
    }

    /**
     * Memastikan persetujuan akun oleh admin masuk ke log aktivitas.
     */
    public function test_admin_account_approvals_are_logged_automatically(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user', 'approval_status' => 'pending']);

        $this->actingAs($admin)
            ->patch(route('admin.users.approve', $user))
            ->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'activity' => 'Akun disetujui',
            'description' => $user->name,
            'user_id' => $admin->id,
        ]);
    }
}
