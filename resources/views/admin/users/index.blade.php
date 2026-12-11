@extends('layouts.app')
@section('content')
{{-- Daftar pertama berisi pendaftaran tertunda/ditolak; daftar kedua berisi akun yang telah disetujui. --}}
<h1>Persetujuan pengguna</h1>
<p class="muted">Setujui atau tolak akun pengguna yang baru melakukan pendaftaran.</p>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr><th>Nama</th><th>NISN</th><th>Kelas</th><th>Email</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->nisn ?: '-' }}</td>
                <td>{{ $user->class ?: '-' }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->isPending() ? 'Menunggu persetujuan' : 'Ditolak' }}</td>
                <td>
                    @if($user->isPending())
                    <form class="inline" method="post" action="{{ route('admin.users.approve', $user) }}">
                        @csrf @method('PATCH')
                        <button type="submit">Setujui</button>
                    </form>
                    @endif
                    @if(!$user->isPending() || $user->approval_status === 'pending')
                    <form class="inline" method="post" action="{{ route('admin.users.reject', $user) }}">
                        @csrf @method('PATCH')
                        <button class="danger" type="submit">Tolak</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6">Tidak ada pendaftaran yang menunggu atau ditolak.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<h2 style="margin-top:32px">Pengguna aktif</h2>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Nama</th><th>NISN</th><th>Kelas</th><th>Email</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($approvedUsers as $user)
            <tr><td>{{ $user->name }}</td><td>{{ $user->nisn ?: '-' }}</td><td>{{ $user->class ?: '-' }}</td><td>{{ $user->email }}</td><td>Disetujui</td></tr>
            @empty
            <tr><td colspan="5">Belum ada pengguna yang disetujui.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
