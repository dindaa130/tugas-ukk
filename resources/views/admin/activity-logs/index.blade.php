@extends('layouts.app')
@section('content')
{{-- Tabel ini hanya menampilkan log aktivitas; pencatatan dilakukan otomatis oleh controller/model. --}}
<div class="actions" style="justify-content:space-between"><div><h1>Log aktivitas</h1><p class="muted">Perubahan akun, buku, dan peminjaman dicatat otomatis.</p></div></div>
<p><a class="button alt" href="{{ route('admin.books.index') }}">Kelola buku</a> <a class="button alt" href="{{ route('admin.loans.index') }}">Lihat peminjaman</a></p>
<div class="table-wrap"><table class="table"><thead><tr><th>Aktivitas</th><th>Detail</th><th>Dicatat oleh</th><th>Waktu</th></tr></thead><tbody>
@forelse($activityLogs as $activityLog)<tr><td>{{ $activityLog->activity }}</td><td>{{ $activityLog->description ?: '-' }}</td><td>{{ $activityLog->user?->name ?: 'Pengunjung' }}</td><td>{{ $activityLog->occurred_at->format('d/m/Y H:i') }}</td></tr>@empty<tr><td colspan="4">Belum ada aktivitas.</td></tr>@endforelse
</tbody></table></div>
@endsection