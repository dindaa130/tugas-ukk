<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menyiapkan buku terbaru dan ringkasan statistik untuk halaman utama.
     */
    public function index(): View
    {
        $books = Book::query()->latest()->limit(4)->get();
        $stats = [
            'available_books' => Book::sum('stock'),
            'active_members' => User::query()->where('role', 'user')->count(),
            'new_books' => Book::query()->where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        return view('welcome', compact('books', 'stats'));
    }
}
