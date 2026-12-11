<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoanController extends Controller
{
    /**
     * Menampilkan formulir peminjaman untuk buku yang dipilih.
     */
    public function create(Request $request, Book $book): View
    {
        abort_unless($request->user()->role === 'user', 403, 'Peminjaman hanya tersedia untuk akun pengguna.');

        return view('loans.create', compact('book'));
    }

    /**
     * Menampilkan peminjaman milik pengguna atau seluruh peminjaman untuk admin.
     */
    public function index(Request $request): View
    {
        $loans = $request->user()->isAdmin()
            ? Loan::with(['user', 'book'])->latest()->get()
            : $request->user()->loans()->with('book')->latest()->get();

        return view($request->user()->isAdmin() ? 'admin.loans.index' : 'loans.index', compact('loans'));
    }

    /**
     * Menampilkan ringkasan peminjaman sebagai halaman awal pengguna.
     */
    public function dashboard(Request $request): View
    {
        if ($request->user()->isAdmin()) {
            $monthStart = Carbon::now()->startOfMonth();
            $monthEnd = Carbon::now()->endOfMonth();
            $borrowedCount = Loan::where('status', 'borrowed')->count();
            $returnedCount = Loan::where('status', 'returned')->count();
            $monthlyBorrowCount = Loan::whereBetween('borrowed_at', [$monthStart, $monthEnd])->count();
            $monthlyFineAmount = Loan::whereNotNull('fine_paid_at')
                ->whereBetween('fine_paid_at', [$monthStart, $monthEnd])
                ->sum('fine_amount');
            $popularBooks = Loan::query()
                ->select('book_id', DB::raw('COUNT(*) as loan_count'))
                ->with('book:id,slug,title,author')
                ->whereBetween('borrowed_at', [$monthStart, $monthEnd])
                ->groupBy('book_id')
                ->orderByDesc('loan_count')
                ->orderBy('book_id')
                ->limit(5)
                ->get();

            return view('admin.dashboard', compact(
                'borrowedCount',
                'returnedCount',
                'monthlyBorrowCount',
                'monthlyFineAmount',
                'popularBooks',
            ));
        }

        $user = $request->user();
        $borrowedLoans = $user->loans()->with('book')->where('status', 'borrowed')->latest()->get();
        $returnedCount = $user->loans()->where('status', 'returned')->count();
        $recentReturnedLoans = $user->loans()
            ->with('book')
            ->where('status', 'returned')
            ->latest('returned_at')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'borrowedLoans' => $borrowedLoans,
            'borrowedCount' => $borrowedLoans->count(),
            'returnedCount' => $returnedCount,
            'totalCount' => $borrowedLoans->count() + $returnedCount,
            'recentReturnedLoans' => $recentReturnedLoans,
        ]);
    }

    /**
     * Menampilkan pinjaman yang masih aktif milik pengguna.
     */
    public function borrowed(Request $request): View
    {
        $loans = $request->user()->loans()->with('book')->where('status', 'borrowed')->latest()->get();

        return view('loans.index', [
            'loans' => $loans,
            'pageTitle' => 'Peminjaman Buku',
            'pageDescription' => 'Daftar buku yang sedang dipinjam.',
        ]);
    }

    /**
     * Menampilkan riwayat buku yang sudah dikembalikan.
     */
    public function history(Request $request): View
    {
        $loans = $request->user()->loans()->with('book')->where('status', 'returned')->latest('returned_at')->get();

        return view('loans.index', [
            'loans' => $loans,
            'pageTitle' => 'Riwayat Peminjaman',
            'pageDescription' => 'Riwayat buku yang sudah dikembalikan.',
        ]);
    }

    /**
     * Membuat peminjaman dan mengurangi stok secara atomik agar stok tidak negatif.
     */
    public function store(Request $request, Book $book): RedirectResponse
    {
        abort_unless($request->user()->role === 'user', 403, 'Peminjaman hanya tersedia untuk akun pengguna.');

        $data = $request->validate([
            'borrower_name' => ['required', 'string', 'max:255'],
        ]);

        // Kunci baris buku selama transaksi agar dua peminjam tidak memakai stok yang sama.
        DB::transaction(function () use ($request, $book, $data): void {
            $book = Book::query()->lockForUpdate()->findOrFail($book->id);
            abort_unless($book->stock > 0, 422, 'Stok buku sedang habis.');
            if ($request->user()) {
                if ($request->user()->loans()->where('book_id', $book->id)->where('status', 'borrowed')->exists()) {
                    throw ValidationException::withMessages([
                        'borrower_name' => 'Kamu masih meminjam buku ini. Kembalikan terlebih dahulu sebelum meminjam lagi.',
                    ]);
                }
            }

            $borrowedAt = Carbon::today();
            $loan = Loan::create([
                'user_id' => $request->user()?->id,
                'borrower_name' => $data['borrower_name'],
                'book_id' => $book->id,
                'borrowed_at' => $borrowedAt,
                'due_date' => $borrowedAt->copy()->addDays(Loan::LOAN_PERIOD_DAYS),
                'status' => 'borrowed',
            ]);

            $book->decrement('stock');
            ActivityLog::record(
                'Peminjaman dicatat',
                $data['borrower_name'].' meminjam buku: '.$book->title,
                $request->user(),
            );
        });

        return redirect()->route('loans.borrowed')->with('success', 'Peminjaman berhasil dicatat.');
    }

    /**
     * Menyelesaikan pengembalian, mencatat ulasan, dan merekam pelunasan denda tunai.
     */
    public function returnLoan(Request $request, Loan $loan): RedirectResponse
    {
        abort_unless($request->user()->isAdmin() || $loan->user_id === $request->user()->id, 403);
        abort_if($loan->status === 'returned', 422, 'Buku sudah dikembalikan.');

        $returnedAt = Carbon::now();
        $fineAmount = $loan->calculateFine($returnedAt);

        if (! $request->user()->isAdmin() && $fineAmount > 0) {
            abort(422, 'Buku terlambat dikembalikan. Silakan bayar denda tunai Rp '.number_format($fineAmount, 0, ',', '.').' kepada petugas perpustakaan.');
        }

        $data = $request->validate([
            'review' => [$request->user()->isAdmin() ? 'nullable' : 'required', 'string', 'max:1000'],
            'rating' => [$request->user()->isAdmin() ? 'nullable' : 'required', 'integer', 'between:1,5'],
            'cash_received' => $fineAmount > 0
                ? ($request->user()->isAdmin() ? ['required', 'accepted'] : ['nullable'])
                : ['nullable'],
        ], [
            'review.required' => 'Tulis ulasan sebelum mengembalikan buku.',
            'rating.required' => 'Berikan rating bintang sebelum mengembalikan buku.',
            'cash_received.accepted' => 'Konfirmasi penerimaan denda tunai sebelum menyelesaikan pengembalian.',
        ]);

        $loan->update([
            'status' => 'returned',
            'returned_at' => $returnedAt,
            'review' => $data['review'] ?? null,
            'rating' => $data['rating'] ?? null,
            'fine_amount' => $fineAmount,
            'fine_paid_at' => $fineAmount > 0 && $request->user()->isAdmin() ? $returnedAt : null,
        ]);
        $loan->book()->increment('stock');
        ActivityLog::record(
            'Buku dikembalikan',
            $loan->borrower_name.' mengembalikan buku: '.$loan->book->title,
            $request->user(),
        );

        $message = $fineAmount > 0
            ? 'Buku dikembalikan dan denda tunai Rp '.number_format($fineAmount, 0, ',', '.').' telah dicatat dibayar.'
            : 'Buku berhasil dikembalikan.';

        return back()->with('success', $message);
    }
}
