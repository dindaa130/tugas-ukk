<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BookController extends Controller
{
    /**
     * Menampilkan koleksi buku dan menerapkan pencarian judul atau penulis.
     */
    public function index(Request $request): View
    {
        $books = Book::query()->when($request->string('q')->toString(), function ($query, string $search): void {
            $query->where(fn ($query) => $query->where('title', 'like', "%{$search}%")->orWhere('author', 'like', "%{$search}%"));
        })->latest()->get();

        return view('books.index', compact('books'));
    }

    /**
     * Menampilkan detail buku beserta ulasan terbarunya.
     */
    public function show(Book $book): View
    {
        $book->load(['reviews' => fn ($query) => $query->latest('returned_at')]);

        return view('books.show', compact('book'));
    }

    /**
     * Menampilkan buku yang disimpan pengguna sebagai favorit.
     */
    public function favorites(Request $request): View
    {
        abort_unless($request->user()->role === 'user', 403, 'Favorit hanya tersedia untuk akun pengguna.');

        $books = $request->user()->favoriteBooks()->latest('book_user_favorites.created_at')->get();

        return view('books.favorites', compact('books'));
    }

    /**
     * Menambah atau menghapus buku dari daftar favorit pengguna.
     */
    public function toggleFavorite(Request $request, Book $book): RedirectResponse
    {
        abort_unless($request->user()->role === 'user', 403, 'Favorit hanya tersedia untuk akun pengguna.');

        $request->user()->favoriteBooks()->toggle($book->id);

        return back()->with(
            'success',
            $request->user()->favoriteBooks()->whereKey($book->id)->exists()
                ? 'Buku ditambahkan ke favorit.'
                : 'Buku dihapus dari favorit.'
        );
    }

    /**
     * Menampilkan daftar buku untuk dikelola oleh admin.
     */
    public function adminIndex(): View
    {
        $books = Book::query()
            ->withCount(['loans as borrowed_count' => fn ($query) => $query->where('status', 'borrowed')])
            ->latest()
            ->get();

        return view('admin.books.index', compact('books'));
    }

    /**
     * Menampilkan formulir kosong untuk menambahkan buku.
     */
    public function create(): View
    {
        return view('admin.books.form', ['book' => new Book, 'heading' => 'Tambah buku']);
    }

    /**
     * Memvalidasi dan menyimpan buku baru, lalu mencatat aktivitasnya.
     */
    public function store(Request $request): RedirectResponse
    {
        $book = Book::create($this->validated($request));
        ActivityLog::record('Buku ditambahkan', $book->title, $request->user());

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir berisi data buku yang akan diubah.
     */
    public function edit(Book $book): View
    {
        return view('admin.books.form', ['book' => $book, 'heading' => 'Edit buku']);
    }

    /**
     * Memvalidasi perubahan buku dan mencatat aktivitas pembaruan.
     */
    public function update(Request $request, Book $book): RedirectResponse
    {
        $book->update($this->validated($request, $book));
        ActivityLog::record('Buku diperbarui', $book->title, $request->user());

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * Mencatat aktivitas sebelum menghapus buku dari koleksi.
     */
    public function destroy(Request $request, Book $book): RedirectResponse
    {
        ActivityLog::record('Buku dihapus', $book->title, $request->user());
        $book->delete();

        return back()->with('success', 'Buku berhasil dihapus.');
    }

    /**
     * Memeriksa input buku dan menyimpan sampul yang diunggah bila tersedia.
     */
    private function validated(Request $request, ?Book $book = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'alpha_dash', 'max:255', 'unique:books,slug,'.$book?->id],
            'author' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'url', 'max:1000'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description' => ['nullable', 'string'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        unset($validated['image_file']);

        if ($request->hasFile('image_file')) {
            // Hapus sampul lama dari penyimpanan publik sebelum menggantinya.
            if ($book?->image && str_starts_with($book->image, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $book->image));
            }

            $validated['image'] = '/storage/'.$request->file('image_file')->store('books', 'public');
        }

        return $validated;
    }
}
