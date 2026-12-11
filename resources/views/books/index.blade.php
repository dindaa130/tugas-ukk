@extends('layouts.app')
@section('content')
{{-- Menampilkan hasil pencarian koleksi; parameter q diisi dan diproses oleh BookController. --}}
<style>
.collection-page { max-width:1100px; margin:0 auto; }
.collection-heading { margin-bottom:24px; }
.collection-heading h1 { margin:0 0 8px; }
.collection-toolbar { display:flex; align-items:center; gap:10px; max-width:620px; margin:22px 0 28px; }
.collection-toolbar input { height:46px; flex:1; min-width:0; }
.collection-toolbar button { height:46px; flex:0 0 auto; }
.collection-grid {
	display:grid;
	grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
	gap:18px;
	align-items:stretch;
}
.collection-card {
	min-width:0;
	height:100%;
	padding:18px;
	display:flex;
	flex-direction:column;
	background:var(--cream);
	border:1px solid var(--line);
	border-radius:8px;
	box-shadow:0 5px 18px rgba(29,41,37,.05);
	transition:transform .2s ease,box-shadow .2s ease;
}
.collection-card:hover { transform:translateY(-4px); box-shadow:0 12px 24px rgba(29,41,37,.12); }
.collection-card .book-image { width:100%; height:180px; margin-bottom:2px; object-fit:cover; border-radius:5px; }
.collection-card h2 { margin:12px 0 6px; font-size:21px; line-height:1.15; }
.collection-card-meta { margin:0 0 10px; }
.collection-card-description { margin:0 0 12px; line-height:1.5; }
.collection-card-stock { margin-top:auto; padding-top:8px; }
.collection-card-link { display:inline-block; margin-top:10px; color:var(--coral); font:bold 13px Arial,sans-serif; }
.collection-empty { grid-column:1/-1; padding:32px; text-align:center; background:var(--cream); border:1px dashed var(--line); border-radius:8px; }
@media(max-width:760px){
.collection-toolbar { max-width:none; }
.collection-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
.collection-card { padding:12px; }
.collection-card .book-image { height:150px; }
.collection-card h2 { font-size:18px; }
.collection-card-description { font-size:13px; }
}
@media(max-width:430px){
.collection-toolbar { align-items:stretch; flex-direction:column; }
.collection-toolbar button { width:100%; }
.collection-grid { grid-template-columns:1fr; }
.collection-card .book-image { height:210px; }
}
</style>
<div class="collection-page">
	<div class="collection-heading">
		<h1>Koleksi buku</h1>
		<p class="muted">Pilih buku yang ingin kamu baca dan pinjam.</p>
	</div>
	<form class="collection-toolbar" method="get">
		<input name="q" value="{{ request('q') }}" placeholder="Cari judul atau penulis">
		<button type="submit">Cari</button>
	</form>
	<div class="collection-grid">
		@forelse($books as $book)
			<a class="collection-card" href="{{ route('book', $book) }}">
				<img class="book-image" src="{{ $book->image ?: asset('book-placeholder.svg') }}" alt="Sampul {{ $book->title }}">
				<h2>{{ $book->title }}</h2>
				<p class="muted collection-card-meta">{{ $book->author }} · {{ $book->category }}</p>
				<p class="collection-card-description">{{ \Illuminate\Support\Str::limit($book->description, 105) }}</p>
				<p class="muted collection-card-stock">Stok tersedia: {{ $book->stock }}</p>
				<span class="collection-card-link">Baca cuplikan dan pinjam →</span>
			</a>
		@empty
			<p class="muted collection-empty">Buku tidak ditemukan.</p>
		@endforelse
	</div>
</div>
@endsection