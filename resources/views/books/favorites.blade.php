@extends('layouts.app')
@section('content')
{{-- Menampilkan buku favorit pengguna atau pesan bila daftar masih kosong. --}}
<style>
.favorites-heading { margin-bottom:24px; }
.favorites-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:18px; }
.favorite-card { height:100%; padding:18px; background:var(--cream); border:1px solid var(--line); border-radius:8px; }
.favorite-card img { width:100%; height:180px; object-fit:cover; border-radius:5px; }
.favorite-card h2 { margin:12px 0 6px; font-size:21px; }
.favorites-empty { padding:32px; text-align:center; background:var(--cream); border:1px dashed var(--line); border-radius:8px; }
</style>
<div class="favorites-heading">
	<h1>Buku Favorit</h1>
	<p class="muted">Kumpulan buku yang telah Anda simpan.</p>
</div>
<div class="favorites-grid">
@forelse($books as $book)
	<a class="favorite-card" href="{{ route('book', $book) }}">
		<img src="{{ $book->image ?: asset('book-placeholder.svg') }}" alt="Sampul {{ $book->title }}">
		<h2>{{ $book->title }}</h2>
		<p class="muted">{{ $book->author }} · {{ $book->category }}</p>
	</a>
@empty
	<p class="muted favorites-empty">Belum ada buku favorit. Tambahkan buku dari halaman detail buku.</p>
@endforelse
</div>
@endsection
