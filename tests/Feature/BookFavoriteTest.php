<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookFavoriteTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_see_or_use_favorite_features(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $book = Book::create([
            'title' => 'Bumi Manusia',
            'slug' => 'bumi-manusia',
            'author' => 'Pramoedya Ananta Toer',
            'category' => 'Novel',
            'stock' => 1,
        ]);

        $this->actingAs($admin)
            ->get(route('book', $book))
            ->assertOk()
            ->assertDontSee('Tambah ke favorit')
            ->assertDontSee('Hapus dari favorit');

        $this->post(route('books.favorite.toggle', $book))->assertForbidden();
        $this->get(route('books.favorites'))->assertForbidden();
        $this->assertDatabaseMissing('book_user_favorites', [
            'user_id' => $admin->id,
            'book_id' => $book->id,
        ]);
    }

    public function test_user_can_still_add_a_book_to_favorites(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $book = Book::create([
            'title' => 'Bumi Manusia',
            'slug' => 'bumi-manusia',
            'author' => 'Pramoedya Ananta Toer',
            'category' => 'Novel',
            'stock' => 1,
        ]);

        $this->actingAs($user)
            ->get(route('book', $book))
            ->assertOk()
            ->assertSee('Tambah ke favorit');

        $this->post(route('books.favorite.toggle', $book))->assertRedirect();
        $this->assertDatabaseHas('book_user_favorites', [
            'user_id' => $user->id,
            'book_id' => $book->id,
        ]);
    }
}
