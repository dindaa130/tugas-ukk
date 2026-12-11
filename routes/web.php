<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Admin\UserApprovalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/tentang', 'about')->name('about');

// Halaman masuk dan daftar hanya dapat dibuka oleh pengunjung yang belum masuk.
Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
// Rute katalog tersedia untuk pengunjung; pengajuan peminjaman memerlukan akun.
Route::get('/koleksi', [BookController::class, 'index'])->name('collection');
Route::get('/buku/{book}', [BookController::class, 'show'])->name('book');

// Fitur akun dan pengelolaan pinjaman hanya untuk pengguna yang sudah masuk.
Route::middleware('auth')->group(function (): void {
    Route::get('/buku/{book}/pinjam', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/buku/{book}/pinjam', [LoanController::class, 'store'])->name('loans.store');
    Route::get('/dashboard', [LoanController::class, 'dashboard'])->name('dashboard');
    Route::get('/peminjaman', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/peminjaman/sedang-dipinjam', [LoanController::class, 'borrowed'])->name('loans.borrowed');
    Route::get('/peminjaman/riwayat', [LoanController::class, 'history'])->name('loans.history');
    Route::get('/buku-favorit', [BookController::class, 'favorites'])->name('books.favorites');
    Route::post('/buku/{book}/favorit', [BookController::class, 'toggleFavorite'])->name('books.favorite.toggle');
    Route::patch('/peminjaman/{loan}/kembalikan', [LoanController::class, 'returnLoan'])->name('loans.return');
    Route::get('/profil-saya', [ProfileController::class, 'profile'])->name('profile.index');
    Route::put('/profil-saya', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::get('/pengaturan', [ProfileController::class, 'settings'])->name('settings.index');
    Route::put('/pengaturan/kata-sandi', [ProfileController::class, 'updatePassword'])->name('settings.password');
});

// Semua halaman administrasi memerlukan login dan pemeriksaan peran admin.
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/pengguna', [UserApprovalController::class, 'index'])->name('users.index');
    Route::patch('/pengguna/{user}/setujui', [UserApprovalController::class, 'approve'])->name('users.approve');
    Route::patch('/pengguna/{user}/tolak', [UserApprovalController::class, 'reject'])->name('users.reject');
    Route::get('/buku', [BookController::class, 'adminIndex'])->name('books.index');
    Route::get('/buku/tambah', [BookController::class, 'create'])->name('books.create');
    Route::post('/buku', [BookController::class, 'store'])->name('books.store');
    Route::get('/buku/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/buku/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/buku/{book}', [BookController::class, 'destroy'])->name('books.destroy');
    Route::get('/peminjaman', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/aktivitas', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/persetujuan', [UserApprovalController::class, 'index'])->name('user-approvals.index');
    Route::get('/persetujuan/{user}/edit', [UserApprovalController::class, 'edit'])->name('user-approvals.edit');
    Route::put('/persetujuan/{user}', [UserApprovalController::class, 'update'])->name('user-approvals.update');
});
