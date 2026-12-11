<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanStockTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan peminjaman mengurangi stok, membuat tenggat 3 hari, dan mengembalikan stok.
     */
    public function test_borrowing_a_book_reduces_stock_and_marks_it_as_borrowed_on_admin_stock_page(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $borrowedAt = now()->startOfDay();
        $book = Book::create([
            'title' => 'Laut Bercerita',
            'slug' => 'laut-bercerita',
            'author' => 'Leila S. Chudori',
            'category' => 'Novel',
            'stock' => 1,
        ]);

        $this->actingAs($user)->post(route('loans.store', $book), [
            'borrower_name' => $user->name,
            'borrowed_at' => $borrowedAt->copy()->subDay()->format('Y-m-d'),
        ])->assertRedirect(route('loans.borrowed'));

        $this->assertDatabaseHas('books', ['id' => $book->id, 'stock' => 0]);
        $this->assertDatabaseHas('loans', ['book_id' => $book->id, 'status' => 'borrowed']);
        $loan = Loan::firstOrFail();
        $this->assertTrue($loan->borrowed_at->isSameDay($borrowedAt));
        $this->assertTrue($loan->due_date->isSameDay($borrowedAt->copy()->addDays(3)));
        $this->assertDatabaseHas('activity_logs', [
            'activity' => 'Peminjaman dicatat',
            'description' => $user->name.' meminjam buku: Laut Bercerita',
            'user_id' => $user->id,
        ]);

        $this->actingAs($admin)->get(route('admin.books.index'))
            ->assertOk()
            ->assertSee('Laut Bercerita')
            ->assertSee('Habis dipinjam')
            ->assertSee('Sedang dipinjam');

        $this->actingAs($admin)->patch(route('loans.return', Loan::firstOrFail()))
            ->assertRedirect();

        $this->assertDatabaseHas('books', ['id' => $book->id, 'stock' => 1]);
        $this->assertDatabaseHas('activity_logs', [
            'activity' => 'Buku dikembalikan',
            'description' => $user->name.' mengembalikan buku: Laut Bercerita',
            'user_id' => $admin->id,
        ]);
    }

    public function test_borrowing_form_does_not_allow_setting_the_borrowing_date(): void
    {
        $book = Book::create([
            'title' => 'Laut Bercerita',
            'slug' => 'laut-bercerita',
            'author' => 'Leila S. Chudori',
            'category' => 'Novel',
            'stock' => 1,
        ]);

        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->get(route('loans.create', $book))
            ->assertOk()
            ->assertSee('Tanggal pinjam dicatat otomatis sesuai tanggal pengajuan.')
            ->assertDontSee('name="borrowed_at"', false)
            ->assertDontSee('type="date"', false);
    }

    public function test_guest_must_log_in_before_viewing_or_submitting_a_loan(): void
    {
        $book = Book::create([
            'title' => 'Laut Bercerita',
            'slug' => 'laut-bercerita',
            'author' => 'Leila S. Chudori',
            'category' => 'Novel',
            'stock' => 1,
        ]);

        $this->get(route('loans.create', $book))
            ->assertRedirect(route('login'));
        $this->post(route('loans.store', $book), ['borrower_name' => 'Pengunjung'])
            ->assertRedirect(route('login'));
        $this->get(route('book', $book))
            ->assertOk()
            ->assertSee('Masuk untuk meminjam');

        $this->assertDatabaseCount('loans', 0);
    }

    public function test_admin_cannot_view_or_submit_a_loan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $book = Book::create([
            'title' => 'Laut Bercerita',
            'slug' => 'laut-bercerita',
            'author' => 'Leila S. Chudori',
            'category' => 'Novel',
            'stock' => 1,
        ]);

        $this->actingAs($admin)
            ->get(route('loans.create', $book))
            ->assertForbidden();
        $this->post(route('loans.store', $book), ['borrower_name' => $admin->name])
            ->assertForbidden();
        $this->get(route('book', $book))
            ->assertOk()
            ->assertSee('Peminjaman hanya tersedia untuk akun pengguna.')
            ->assertDontSee('Pinjam buku ini');

        $this->assertDatabaseCount('loans', 0);
        $this->assertDatabaseHas('books', ['id' => $book->id, 'stock' => 1]);
    }

    public function test_admin_loan_page_shows_print_control_and_borrower_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $book = Book::create([
            'title' => 'Laut Bercerita',
            'slug' => 'laut-bercerita',
            'author' => 'Leila S. Chudori',
            'category' => 'Novel',
            'stock' => 0,
        ]);
        Loan::create([
            'user_id' => $user->id,
            'borrower_name' => $user->name,
            'book_id' => $book->id,
            'borrowed_at' => now()->startOfDay(),
            'due_date' => now()->addDays(Loan::LOAN_PERIOD_DAYS)->startOfDay(),
            'status' => 'borrowed',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.loans.index'))
            ->assertOk()
            ->assertSee('Cetak data')
            ->assertSee($user->name)
            ->assertSee('Laut Bercerita');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Denda dibayar bulan ini');
    }

    public function test_user_dashboard_summarizes_owned_loans_and_shows_book_titles(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $activeBook = Book::create([
            'title' => 'Buku Sedang Dipinjam',
            'slug' => 'buku-sedang-dipinjam',
            'author' => 'Penulis',
            'category' => 'Novel',
            'stock' => 0,
        ]);
        $returnedBookOne = Book::create([
            'title' => 'Buku Sudah Dikembalikan Satu',
            'slug' => 'buku-sudah-dikembalikan-satu',
            'author' => 'Penulis',
            'category' => 'Novel',
            'stock' => 1,
        ]);
        $returnedBookTwo = Book::create([
            'title' => 'Buku Sudah Dikembalikan Dua',
            'slug' => 'buku-sudah-dikembalikan-dua',
            'author' => 'Penulis',
            'category' => 'Novel',
            'stock' => 1,
        ]);
        $otherUserBook = Book::create([
            'title' => 'Buku Pengguna Lain',
            'slug' => 'buku-pengguna-lain',
            'author' => 'Penulis',
            'category' => 'Novel',
            'stock' => 0,
        ]);
        $today = now()->startOfDay();

        Loan::create([
            'user_id' => $user->id,
            'borrower_name' => $user->name,
            'book_id' => $activeBook->id,
            'borrowed_at' => $today,
            'due_date' => $today->copy()->addDays(Loan::LOAN_PERIOD_DAYS),
            'status' => 'borrowed',
        ]);
        foreach ([$returnedBookOne, $returnedBookTwo] as $book) {
            Loan::create([
                'user_id' => $user->id,
                'borrower_name' => $user->name,
                'book_id' => $book->id,
                'borrowed_at' => $today->copy()->subDays(5),
                'due_date' => $today->copy()->subDays(2),
                'returned_at' => $today->copy()->subDay(),
                'status' => 'returned',
            ]);
        }
        Loan::create([
            'user_id' => $otherUser->id,
            'borrower_name' => $otherUser->name,
            'book_id' => $otherUserBook->id,
            'borrowed_at' => $today,
            'due_date' => $today->copy()->addDays(Loan::LOAN_PERIOD_DAYS),
            'status' => 'borrowed',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSeeInOrder([
                'Sedang dipinjam',
                '<strong class="dashboard-stat-value">1</strong>',
                'Sudah dikembalikan',
                '<strong class="dashboard-stat-value">2</strong>',
                'Total peminjaman',
                '<strong class="dashboard-stat-value">3</strong>',
            ], false)
            ->assertSee('Buku Sedang Dipinjam')
            ->assertSee('Buku Sudah Dikembalikan Satu')
            ->assertSee('Buku Sudah Dikembalikan Dua')
            ->assertDontSee('Buku Pengguna Lain');
    }

    public function test_duplicate_active_loan_returns_a_validation_message_without_creating_another_loan(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $book = Book::create([
            'title' => 'Bumi Manusia',
            'slug' => 'bumi-manusia',
            'author' => 'Pramoedya Ananta Toer',
            'category' => 'Novel',
            'stock' => 2,
        ]);
        Loan::create([
            'user_id' => $user->id,
            'borrower_name' => $user->name,
            'book_id' => $book->id,
            'borrowed_at' => now()->startOfDay(),
            'due_date' => now()->addDays(Loan::LOAN_PERIOD_DAYS)->startOfDay(),
            'status' => 'borrowed',
        ]);

        $this->actingAs($user)
            ->from(route('loans.create', $book))
            ->post(route('loans.store', $book), ['borrower_name' => $user->name])
            ->assertRedirect(route('loans.create', $book))
            ->assertSessionHasErrors([
                'borrower_name' => 'Kamu masih meminjam buku ini. Kembalikan terlebih dahulu sebelum meminjam lagi.',
            ]);

        $this->assertDatabaseCount('loans', 1);
        $this->assertDatabaseHas('books', ['id' => $book->id, 'stock' => 2]);
    }

    /**
     * Memastikan peminjam mengirim ulasan sebelum pengembalian dan ulasan tampil di detail.
     */
    public function test_user_must_submit_a_review_when_returning_and_review_is_public_on_book_page(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $book = Book::create([
            'title' => 'Bumi Manusia',
            'slug' => 'bumi-manusia',
            'author' => 'Pramoedya Ananta Toer',
            'category' => 'Novel',
            'stock' => 1,
        ]);

        $this->actingAs($user)->post(route('loans.store', $book), [
            'borrower_name' => $user->name,
        ]);

        $loan = Loan::firstOrFail();
        $this->actingAs($user)->patch(route('loans.return', $loan), [
            'review' => 'Ceritanya kuat dan sangat berkesan.',
            'rating' => 5,
        ])->assertRedirect();

        $this->assertDatabaseHas('loans', [
            'id' => $loan->id,
            'status' => 'returned',
            'review' => 'Ceritanya kuat dan sangat berkesan.',
            'rating' => 5,
        ]);

        $this->get(route('book', $book))
            ->assertOk()
            ->assertSee('Ceritanya kuat dan sangat berkesan.')
            ->assertSee($user->name);
    }

    /**
     * Memastikan pendaftaran hanya menerima email pengguna, bukan alamat admin khusus.
     */
    public function test_users_can_register_with_any_personal_email_but_admin_email_is_reserved(): void
    {
        $this->post(route('register'), [
            'name' => 'Pengguna Pribadi',
            'email' => 'pengguna@gmail.com',
            'nisn' => '9876543210',
            'class' => 'XI IPS 2',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'email' => 'pengguna@gmail.com',
            'role' => 'user',
            'approval_status' => 'pending',
        ]);

        auth()->logout();

        $this->post(route('register'), [
            'name' => 'Coba Admin',
            'email' => 'admin@ruangbaca.test',
            'nisn' => '9876543211',
            'class' => 'XII IPA 1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors(['email']);
    }

    /**
     * Memastikan halaman pendaftaran bisa diakses tanpa membuat akun.
     */
    public function test_register_page_is_available_for_new_users(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Daftar')
            ->assertSee('Buat akun');
    }

    /**
     * Memastikan denda keterlambatan hanya dapat dilunasi dan dicatat oleh admin.
     */
    public function test_overdue_loan_requires_admin_to_receive_cash_fine(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $book = Book::create([
            'title' => 'Analisis Dunia',
            'slug' => 'analisis-dunia',
            'author' => 'Penulis',
            'category' => 'Umum',
            'stock' => 0,
        ]);

        $loan = Loan::create([
            'user_id' => $user->id,
            'borrower_name' => $user->name,
            'book_id' => $book->id,
            'borrowed_at' => now()->subDays(12)->startOfDay(),
            'due_date' => now()->subDays(5)->startOfDay(),
            'status' => 'borrowed',
        ]);

        $this->actingAs($user)->patch(route('loans.return', $loan), [
            'review' => 'Sudah selesai dibaca.',
            'rating' => 5,
        ])->assertStatus(422);

        $this->actingAs($admin)->patch(route('loans.return', $loan), [
            'cash_received' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('loans', [
            'id' => $loan->id,
            'status' => 'returned',
            'fine_amount' => 10000,
        ]);
        $this->assertDatabaseHas('books', ['id' => $book->id, 'stock' => 1]);
    }
}
