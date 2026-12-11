@extends('layouts.app')

@section('content')
{{-- Tampilan pinjaman dan riwayat; denda hanya muncul setelah jatuh tempo atau saat sudah tercatat dibayar. --}}
<style>
	.loan-heading { display: flex; align-items: end; justify-content: space-between; gap: 20px; margin-bottom: 26px; }
	.loan-heading h1 { margin-bottom: 6px; }
	.loan-count { padding: 10px 14px; color: var(--green); background: #e4efdf; border: 1px solid #c5d8c3; border-radius: 999px; font: bold 13px Arial, sans-serif; white-space: nowrap; }
	.loan-list { display: grid; gap: 14px; }
	.loan-item { display: grid; grid-template-columns: minmax(180px, 1.2fr) minmax(150px, .7fr) minmax(280px, 1fr); gap: 22px; align-items: center; padding: 22px; background: var(--cream); border: 1px solid var(--line); border-radius: 8px; box-shadow: 0 5px 18px rgba(29, 41, 37, .05); }
	.loan-book { display: flex; gap: 14px; align-items: center; }
	.loan-book-mark { display: grid; place-items: center; flex: 0 0 42px; height: 54px; color: var(--cream); background: var(--green); border-radius: 4px 9px 9px 4px; font: bold 20px Georgia, serif; }
	.loan-book h2 { margin: 0 0 5px; font-size: 21px; }
	.loan-date { color: var(--muted); font: 13px Arial, sans-serif; }
	.loan-status { display: inline-flex; width: fit-content; padding: 7px 10px; border-radius: 999px; font: bold 12px Arial, sans-serif; }
	.loan-status.borrowed { color: #8a4a28; background: #fbe5d6; }
	.loan-status.returned { color: var(--green); background: #e4efdf; }
	.stars { margin-top: 8px; color: var(--coral); letter-spacing: 2px; }
	.loan-review { color: var(--muted); font: 14px/1.5 Arial, sans-serif; }
	.loan-review strong { display: block; margin-bottom: 5px; color: var(--ink); font-family: Georgia, serif; font-size: 15px; }
	.return-form { padding: 16px; background: #f5f1e8; border: 1px solid var(--line); border-radius: 6px; }
	.return-form label { display: block; margin-bottom: 7px; color: var(--ink); font: bold 12px Arial, sans-serif; }
	.return-form textarea { display: block; width: 100%; margin: 10px 0; padding: 10px; border: 1px solid var(--line); border-radius: 4px; resize: vertical; font: 13px/1.45 Arial, sans-serif; }
	.star-rating { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 2px; }
	.star-rating input { position: absolute; opacity: 0; pointer-events: none; }
	.star-rating label { margin: 0; color: #c4c7b9; font-size: 25px; line-height: 1; cursor: pointer; }
	.star-rating label:hover, .star-rating label:hover ~ label, .star-rating input:checked ~ label { color: var(--coral); }
	.return-form button { margin-top: 2px; }
	.empty-loans { padding: 36px; text-align: center; background: var(--cream); border: 1px dashed var(--line); border-radius: 8px; }
	.fine-box { margin-top: 8px; padding: 10px; border-radius: 6px; background: #fff3cd; border: 1px solid #d9c27a; color: #70580a; font: 13px/1.45 Arial, sans-serif; }
	.cash-note { margin-top: 8px; color: #70580a; font: 12px Arial, sans-serif; }
	@media (max-width: 760px) { .loan-heading { align-items: start; flex-direction: column; } .loan-item { grid-template-columns: 1fr; gap: 15px; } }
</style>

<div class="loan-heading">
	<div><h1>{{ $pageTitle ?? 'Peminjaman saya' }}</h1><p class="muted">{{ $pageDescription ?? 'Kelola buku yang sedang kamu baca dan bagikan pengalamanmu setelah selesai.' }}</p></div>
	<span class="loan-count">{{ $loans->count() }} riwayat</span>
</div>

<div class="loan-list">
	@forelse($loans as $loan)
		<article class="loan-item">
			<div class="loan-book">
				<span class="loan-book-mark">{{ str($loan->book->title)->substr(0, 1)->upper() }}</span>
				<div><h2>{{ $loan->book->title }}</h2><span class="loan-date">Dipinjam {{ $loan->borrowed_at->format('d M Y') }}</span><br><span class="loan-date">Batas kembali {{ $loan->due_date?->format('d M Y') ?? $loan->borrowed_at->copy()->addDays(\App\Models\Loan::LOAN_PERIOD_DAYS)->format('d M Y') }}</span></div>
			</div>
			<div>
				<span class="loan-status {{ $loan->status === 'borrowed' ? 'borrowed' : 'returned' }}">{{ $loan->status === 'borrowed' ? 'Sedang dipinjam' : 'Sudah dikembalikan' }}</span>
				@if ($loan->status === 'returned' && $loan->rating)
					<div class="stars" aria-label="Rating {{ $loan->rating }} dari 5">@for($star = 1; $star <= 5; $star++){{ $star <= $loan->rating ? '★' : '☆' }}@endfor</div>
				@endif
				@if ($loan->status === 'returned' && $loan->fine_amount > 0)
					{{-- Untuk transaksi selesai, status pembayaran berasal dari fine_paid_at. --}}
					<div class="fine-box">Denda: Rp {{ number_format($loan->fine_amount, 0, ',', '.') }} — {{ $loan->fine_paid_at ? 'Sudah dibayar tunai' : 'Belum dibayar tunai' }}</div>
				@elseif ($loan->status === 'borrowed' && $loan->isOverdue())
					<div class="fine-box">Terkena denda Rp {{ number_format($loan->calculateFine(), 0, ',', '.') }}. Bayar tunai kepada petugas perpustakaan, lalu petugas akan memproses pengembalian.</div>
				@endif
			</div>
			@if ($loan->status === 'borrowed')
				@if (! $loan->isOverdue())
					<form class="return-form" method="post" action="{{ route('loans.return', $loan) }}">
						@csrf @method('PATCH')
						<label>Bagaimana pengalamanmu?</label>
						<div class="star-rating" aria-label="Pilih rating bintang">
							@for($star = 5; $star >= 1; $star--)
								<input id="rating-{{ $loan->id }}-{{ $star }}" type="radio" name="rating" value="{{ $star }}" required>
								<label for="rating-{{ $loan->id }}-{{ $star }}" title="{{ $star }} bintang">★</label>
							@endfor
						</div>
						<textarea name="review" rows="3" maxlength="1000" required placeholder="Tulis ulasan singkat tentang buku ini..."></textarea>
						<button type="submit">Kembalikan &amp; simpan ulasan</button>
					</form>
				@else
					<div class="return-form"><strong>Menunggu petugas perpustakaan</strong><p class="cash-note">Bayar denda tunai terlebih dahulu, lalu petugas akan mencatat pengembalian.</p></div>
				@endif
			@else
				<div class="loan-review"><strong>Ulasanmu</strong>{{ $loan->review ?: 'Tidak ada ulasan.' }}</div>
			@endif
		</article>
	@empty
		<div class="empty-loans"><h2>Belum ada peminjaman</h2><p class="muted">Buku yang kamu pinjam akan muncul di sini.</p><a class="button" href="{{ route('collection') }}">Jelajahi koleksi</a></div>
	@endforelse
</div>
@endsection