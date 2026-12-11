@extends('layouts.app')
@section('content')
{{-- Form memperbarui identitas dasar akun peminjam, bukan kata sandinya. --}}
<div class="form">
	<h1>Profil Saya</h1>
	<p class="muted">Perbarui informasi identitas peminjam Anda.</p>
	<form method="post" action="{{ route('profile.update') }}">
		@csrf
		@method('PUT')
		<label for="name">Nama lengkap</label>
		<input id="name" name="name" value="{{ old('name', $user->name) }}" required>
		<label for="nisn">NISN</label>
		<input id="nisn" name="nisn" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" value="{{ old('nisn', $user->nisn) }}" required>
		<label for="class">Kelas</label>
		<input id="class" name="class" value="{{ old('class', $user->class) }}" required>
		<button type="submit">Simpan profil</button>
	</form>
</div>
@endsection
