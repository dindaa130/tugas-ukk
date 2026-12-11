<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_summarizes_fines_and_most_borrowed_books_for_the_current_month(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $borrower = User::factory()->create(['role' => 'user']);
        $popularBook = Book::create([
            'title' => 'Buku Populer Bulan Ini',
            'slug' => 'buku-populer-bulan-ini',
            'author' => 'Penulis Populer',
            'category' => 'Novel',
            'stock' => 0,
        ]);
        $secondBook = Book::create([
            'title' => 'Buku Kedua',
            'slug' => 'buku-kedua',
            'author' => 'Penulis Kedua',
            'category' => 'Novel',
            'stock' => 0,
        ]);
        $thirdBook = Book::create([
            'title' => 'Buku Ketiga',
            'slug' => 'buku-ketiga',
            'author' => 'Penulis Ketiga',
            'category' => 'Novel',
            'stock' => 0,
        ]);
        $lastMonthBook = Book::create([
            'title' => 'Buku Bulan Lalu',
            'slug' => 'buku-bulan-lalu',
            'author' => 'Penulis Lama',
            'category' => 'Novel',
            'stock' => 1,
        ]);
        $monthStart = now()->startOfMonth();
        $borrowedAt = $monthStart->copy()->addDay();

        Loan::create([
            'user_id' => $borrower->id,
            'borrower_name' => $borrower->name,
            'book_id' => $popularBook->id,
            'borrowed_at' => $borrowedAt,
            'due_date' => $borrowedAt->copy()->addDays(Loan::LOAN_PERIOD_DAYS),
            'returned_at' => $borrowedAt->copy()->addDays(4),
            'status' => 'returned',
            'fine_amount' => 12500,
            'fine_paid_at' => $borrowedAt->copy()->addDays(4),
        ]);
        foreach ([$popularBook, $secondBook, $thirdBook] as $book) {
            Loan::create([
                'user_id' => $borrower->id,
                'borrower_name' => $borrower->name,
                'book_id' => $book->id,
                'borrowed_at' => $borrowedAt,
                'due_date' => $borrowedAt->copy()->addDays(Loan::LOAN_PERIOD_DAYS),
                'status' => 'borrowed',
            ]);
        }
        Loan::create([
            'user_id' => $borrower->id,
            'borrower_name' => $borrower->name,
            'book_id' => $lastMonthBook->id,
            'borrowed_at' => $monthStart->copy()->subDay(),
            'due_date' => $monthStart->copy()->subDay()->addDays(Loan::LOAN_PERIOD_DAYS),
            'returned_at' => $monthStart->copy()->subDay(),
            'status' => 'returned',
            'fine_amount' => 9000,
            'fine_paid_at' => $monthStart->copy()->subDay(),
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSeeInOrder([
                'Sedang dipinjam',
                '<strong class="admin-dashboard-stat-value">3</strong>',
                'Sudah dikembalikan',
                '<strong class="admin-dashboard-stat-value">2</strong>',
                'Peminjaman bulan ini',
                '<strong class="admin-dashboard-stat-value">4</strong>',
                'Denda dibayar bulan ini',
                '<strong class="admin-dashboard-stat-value">Rp 12.500</strong>',
            ], false)
            ->assertSee('Buku paling banyak dipinjam bulan ini')
            ->assertSeeInOrder([
                'Buku Populer Bulan Ini',
                '2 kali dipinjam',
                'Buku Kedua',
                '1 kali dipinjam',
                'Buku Ketiga',
            ])
            ->assertDontSee('Buku Bulan Lalu');

        $this->actingAs($admin)
            ->get(route('admin.loans.index'))
            ->assertOk()
            ->assertSee('Data peminjaman');
    }
}
