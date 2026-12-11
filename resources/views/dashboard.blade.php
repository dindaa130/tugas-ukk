@extends('layouts.app')

@section('content')
<style>
	.dashboard-heading { display:flex; align-items:center; justify-content:space-between; gap:20px; margin-bottom:26px; }
	.dashboard-heading h1 { margin-bottom:6px; }
	.dashboard-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); gap:16px; }
	.dashboard-stat { padding:20px 22px; background:var(--cream); border:1px solid var(--line); border-radius:8px; box-shadow:0 5px 18px rgba(29,41,37,.04); }
	.dashboard-stat-label { margin:0 0 8px; color:var(--muted); font:13px Arial,sans-serif; }
	.dashboard-stat-value { display:block; margin-bottom:12px; color:var(--ink); font:36px Georgia,serif; }
	.dashboard-stat a, .dashboard-section-heading a { color:var(--green); font:13px Arial,sans-serif; }
	.dashboard-section { margin-top:32px; }
	.dashboard-section-heading { display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:14px; }
	.dashboard-section-heading h2 { margin:0; font-size:25px; }
	.dashboard-list { display:grid; gap:12px; }
	.dashboard-loan { display:flex; align-items:center; justify-content:space-between; gap:20px; padding:17px 20px; background:var(--cream); border:1px solid var(--line); border-radius:8px; }
	.dashboard-loan h3 { margin:0 0 6px; font-size:19px; }
	.dashboard-loan h3 a:hover { color:var(--green); }
	.dashboard-loan p { margin:0; }
	.dashboard-loan-detail { text-align:right; color:var(--muted); font:13px/1.5 Arial,sans-serif; }
	.dashboard-status { display:inline-block; margin-bottom:5px; padding:6px 9px; border-radius:999px; font:bold 11px Arial,sans-serif; }
	.dashboard-status.borrowed { color:#8a4a28; background:#fbe5d6; }
	.dashboard-status.returned { color:var(--green); background:#e4efdf; }
	.dashboard-empty { padding:22px; color:var(--muted); background:var(--cream); border:1px dashed var(--line); border-radius:8px; font:14px/1.5 Arial,sans-serif; }
	@media(max-width:650px) {
		.dashboard-heading, .dashboard-section-heading { align-items:flex-start; flex-direction:column; }
		.dashboard-loan { align-items:flex-start; flex-direction:column; gap:10px; }
		.dashboard-loan-detail { text-align:left; }
	}
</style>

<div class="dashboard-heading">
	<div>
		<h1>Dashboard</h1>
		<p class="muted">Ringkasan peminjaman buku kamu.</p>
	</div>
	<a class="button alt" href="{{ route('collection') }}">Jelajahi koleksi</a>
</div>

<section class="dashboard-stats" aria-label="Ringkasan peminjaman">
	<article class="dashboard-stat">
		<p class="dashboard-stat-label">Sedang dipinjam</p>
		<strong class="dashboard-stat-value">{{ $borrowedCount }}</strong>
	</article>
	<article class="dashboard-stat">
		<p class="dashboard-stat-label">Sudah dikembalikan</p>
		<strong class="dashboard-stat-value">{{ $returnedCount }}</strong>
	</article>
	<article class="dashboard-stat">
		<p class="dashboard-stat-label">Total peminjaman</p>
		<strong class="dashboard-stat-value">{{ $totalCount }}</strong>
	</article>
</section>

<section class="dashboard-section">
	<div class="dashboard-section-heading">
		<h2>Buku yang sedang dipinjam</h2>
	</div>
	<div class="dashboard-list">
		@forelse($borrowedLoans as $loan)
			<article class="dashboard-loan">
				<div>
					<h3><a href="{{ route('book', $loan->book) }}">{{ $loan->book->title }}</a></h3>
					<p class="muted">Dipinjam {{ $loan->borrowed_at->format('d M Y') }}</p>
				</div>
				<div class="dashboard-loan-detail">
					<span class="dashboard-status borrowed">Sedang dipinjam</span>
					<p>Batas kembali {{ $loan->due_date?->format('d M Y') ?? $loan->borrowed_at->copy()->addDays(\App\Models\Loan::LOAN_PERIOD_DAYS)->format('d M Y') }}</p>
				</div>
			</article>
		@empty
			<div class="dashboard-empty">Saat ini tidak ada buku yang sedang dipinjam.</div>
		@endforelse
	</div>
</section>

<section class="dashboard-section">
	<div class="dashboard-section-heading">
		<h2>Baru dikembalikan</h2>
	</div>
	<div class="dashboard-list">
		@forelse($recentReturnedLoans as $loan)
			<article class="dashboard-loan">
				<div>
					<h3><a href="{{ route('book', $loan->book) }}">{{ $loan->book->title }}</a></h3>
					<p class="muted">Dikembalikan {{ $loan->returned_at?->format('d M Y') ?? 'Tanggal tidak tersedia' }}</p>
				</div>
				<span class="dashboard-status returned">Sudah dikembalikan</span>
			</article>
		@empty
			<div class="dashboard-empty">Belum ada buku yang dikembalikan.</div>
		@endforelse
	</div>
</section>
@endsection
