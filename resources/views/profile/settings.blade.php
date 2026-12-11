@extends('layouts.app')
@section('content')
{{-- Perubahan kata sandi meminta kata sandi saat ini dan konfirmasi nilai baru. --}}
<div class="form">
	<h1>Pengaturan</h1>
	<p class="muted">Perbarui kata sandi akun Anda.</p>
	<form method="post" action="{{ route('settings.password') }}">
		@csrf
		@method('PUT')
		<label for="current_password">Kata sandi saat ini</label>
		<input id="current_password" name="current_password" type="password" required>
		<label for="password">Kata sandi baru</label>
		<input id="password" name="password" type="password" minlength="8" required>
		<label for="password_confirmation">Ulangi kata sandi baru</label>
		<input id="password_confirmation" name="password_confirmation" type="password" minlength="8" required>
		<button type="submit">Perbarui kata sandi</button>
	</form>
</div>
@endsection
