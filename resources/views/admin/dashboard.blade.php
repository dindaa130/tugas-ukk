@extends('layouts.app')

@section('content')
<style>
	.admin-dashboard-heading { display:flex; align-items:center; justify-content:space-between; gap:20px; margin-bottom:26px; }
	.admin-dashboard-heading h1 { margin-bottom:6px; }
	.admin-dashboard-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); gap:16px; }
	.admin-dashboard-stat { padding:20px 22px; background:var(--cream); border:1px solid var(--line); border-radius:8px; box-shadow:0 5px 18px rgba(29,41,37,.04); }
	.admin-dashboard-stat-label { margin:0 0 8px; color:var(--muted); font:13px Arial,sans-serif; }
	.admin-dashboard-stat-value { display:block; color:var(--ink); font:32px Georgia,serif; }
	.admin-dashboard-stat-note { margin:8px 0 0; color:var(--muted); font:12px/1.45 Arial,sans-serif; }
	.admin-dashboard-section { margin-top:32px; }
	.admin-dashboard-section h2 { margin:0 0 6px; font-size:25px; }
	.admin-dashboard-books { display:grid; gap:12px; margin-top:16px; }
	.admin-dashboard-book { display:flex; align-items:center; gap:16px; padding:16px 18px; background:var(--cream); border:1px solid var(--line); border-radius:8px; }
	.admin-dashboard-book-rank { display:grid; place-items:center; flex:0 0 38px; height:38px; color:var(--green); background:#e4efdf; border-radius:50%; font:bold 14px Arial,sans-serif; }
	.admin-dashboard-book-info { flex:1; min-width:0; }
	.admin-dashboard-book-info h3 { margin:0 0 4px; font-size:18px; }
	.admin-dashboard-book-info p { margin:0; }
	.admin-dashboard-book-count { color:var(--muted); font:bold 13px Arial,sans-serif; white-space:nowrap; }
	.admin-dashboard-empty { padding:22px; color:var(--muted); background:var(--cream); border:1px dashed var(--line); border-radius:8px; font:14px/1.5 Arial,sans-serif; }
	@media(max-width:650px) {
		.admin-dashboard-heading { align-items:flex-start; flex-direction:column; }
		.admin-dashboard-book { align-items:flex-start; }
		.admin-dashboard-book-count { white-space:normal; }
	}
</style>

<div class="admin-dashboard-heading">
	<div>
		<h1>Dashboard</h1>
		<p class="muted">Ringkasan aktivitas perpustakaan untuk bulan ini.</p>
	</div>
	<a class="button alt" href="{{ route('admin.loans.index') }}">Kelola peminjaman</a>
</div>

<section class="admin-dashboard-stats" aria-label="Ringkasan perpustakaan">
	<article class="admin-dashboard-stat">
		<p class="admin-dashboard-stat-label">Sedang dipinjam</p>
		<strong class="admin-dashboard-stat-value">{{ $borrowedCount }}</strong>
	</article>
	<article class="admin-dashboard-stat">
		<p class="admin-dashboard-stat-label">Sudah dikembalikan</p>
		<strong class="admin-dashboard-stat-value">{{ $returnedCount }}</strong>
	</article>
	<article class="admin-dashboard-stat">
		<p class="admin-dashboard-stat-label">Peminjaman bulan ini</p>
		<strong class="admin-dashboard-stat-value">{{ $monthlyBorrowCount }}</strong>
	</article>
	<article class="admin-dashboard-stat">
		<p class="admin-dashboard-stat-label">Denda dibayar bulan ini</p>
		<strong class="admin-dashboard-stat-value">Rp {{ number_format($monthlyFineAmount, 0, ',', '.') }}</strong>
		<p class="admin-dashboard-stat-note">Berdasarkan pembayaran yang tercatat bulan ini.</p>
	</article>
</section>

<section class="admin-dashboard-section">
	<h2>Buku paling banyak dipinjam bulan ini</h2>
	<p class="muted">Diurutkan berdasarkan jumlah transaksi peminjaman yang dicatat pada bulan ini.</p>
	<div class="admin-dashboard-books">
		@forelse($popularBooks as $index => $loan)
			<article class="admin-dashboard-book">
				<span class="admin-dashboard-book-rank">{{ $index + 1 }}</span>
				<div class="admin-dashboard-book-info">
					<h3><a href="{{ route('book', $loan->book) }}">{{ $loan->book->title }}</a></h3>
					<p class="muted">{{ $loan->book->author }}</p>
				</div>
				<strong class="admin-dashboard-book-count">{{ $loan->loan_count }} kali dipinjam</strong>
			</article>
		@empty
			<div class="admin-dashboard-empty">Belum ada peminjaman buku pada bulan ini.</div>
		@endforelse
	</div>
</section>
@endsection
