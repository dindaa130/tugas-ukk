@extends('layouts.app')
@section('content')
{{-- Tanggal pinjam ditetapkan otomatis saat pengajuan diterima. --}}
	<div class="form">
		<h1>Form peminjaman</h1>
		<p class="muted">Isi nama peminjam untuk buku <strong>{{ $book->title }}</strong>. Tanggal pinjam dicatat otomatis sesuai tanggal pengajuan.</p>
		<form method="post" action="{{ route('loans.store', $book) }}">
			@csrf
			<label for="borrower_name">Nama peminjam</label>
			<input id="borrower_name" name="borrower_name" value="{{ old('borrower_name', auth()->user()?->name) }}" required>
			<button type="submit">Simpan peminjaman</button>
		</form>
	</div>
@endsection