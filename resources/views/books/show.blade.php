@extends('layouts.app')
@section('content')
{{-- Detail buku menampilkan ulasan; peminjaman hanya tersedia untuk pengguna terdaftar. --}}
	<article class="card" style="max-width:800px">
		@if ($book->image)
			<img class="book-image" style="height:300px" src="{{ $book->image }}" alt="{{ $book->title }}">
		@endif
		<p class="muted">{{ $book->category }}</p>
		<h1>{{ $book->title }}</h1>
		<p class="muted">Oleh {{ $book->author }} · Stok tersedia {{ $book->stock }}</p>
		<h2>Cuplikan bacaan</h2>
		<p>{{ $book->description ?: 'Belum ada cuplikan untuk buku ini.' }}</p>
		@if ($book->stock > 0)
			@auth
				@if (auth()->user()->role === 'user')
					<a class="button" href="{{ route('loans.create', $book) }}">Pinjam buku ini</a>
				@else
					<p class="muted">Peminjaman hanya tersedia untuk akun pengguna.</p>
				@endif
			@else
				<a class="button" href="{{ route('login') }}">Masuk untuk meminjam</a>
			@endauth
		@else
			<p class="muted">Stok sedang habis.</p>
		@endif
		@auth
			@if (auth()->user()->role === 'user')
				<form method="post" action="{{ route('books.favorite.toggle', $book) }}" style="display:inline;margin-left:8px">
					@csrf
					<button type="submit">{{ auth()->user()->favoriteBooks()->whereKey($book->id)->exists() ? 'Hapus dari favorit' : 'Tambah ke favorit' }}</button>
				</form>
			@endif
		@endauth
		<h2>Ulasan pembaca</h2>
		@if ($book->reviews->isNotEmpty())
			{{-- Nilai rata-rata dan jumlah ulasan diringkas sebelum daftar ulasan ditampilkan. --}}
			<p class="muted">{{ number_format($book->reviews->avg('rating'), 1, ',', '.') }} / 5 · {{ $book->reviews->count() }} ulasan</p>
			@foreach ($book->reviews as $review)
				<blockquote><p style="color:var(--coral);letter-spacing:2px">@for($star = 1; $star <= 5; $star++){{ $star <= $review->rating ? '★' : '☆' }}@endfor</p><p>“{{ $review->review }}”</p><footer>{{ $review->user?->name ?? $review->borrower_name }}</footer></blockquote>
			@endforeach
		@else
			<p class="muted">Belum ada ulasan untuk buku ini.</p>
		@endif
	</article>
@endsection