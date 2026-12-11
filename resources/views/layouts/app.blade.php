<!doctype html>
<!-- Layout bersama: menu dan navigasi menyesuaikan status masuk serta peran pengguna. -->
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $title ?? 'Ruang Baca' }}</title><style>:root{--ink:#1d2925;--muted:#6d7973;--paper:#f5f1e8;--cream:#fffdf8;--green:#2f624b;--line:#d7d8ce;--coral:#d86d4f}*{box-sizing:border-box}body{margin:0;color:var(--ink);background:var(--paper);font-family:Georgia,serif}a{color:inherit;text-decoration:none}.shell{width:min(1100px,calc(100% - 32px));margin:auto}header{display:flex;justify-content:space-between;align-items:center;padding:22px 0;border-bottom:1px solid var(--line)}.brand{font-size:22px;font-weight:bold}.mark{display:inline-grid;place-items:center;width:34px;height:34px;margin-right:8px;color:var(--cream);background:var(--green);border-radius:50%}nav{display:flex;align-items:center;gap:16px;font:13px Arial,sans-serif;color:var(--muted)}nav a:hover{color:var(--ink)}main{padding:48px 0 70px}h1{font-size:42px;font-weight:normal;margin:0 0 10px}h2{font-weight:normal}.muted{color:var(--muted);font:14px/1.5 Arial,sans-serif}.button,button{display:inline-block;padding:11px 16px;border:0;border-radius:4px;color:var(--cream);background:var(--ink);font:14px Arial,sans-serif;cursor:pointer}.button.alt{color:var(--ink);background:var(--sage,#dce7d7)}.button.danger{background:var(--coral)}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px}.card{padding:22px;background:var(--cream);border:1px solid var(--line);border-radius:5px}.book-image{width:100%;height:180px;object-fit:cover;border-radius:4px}.card h2{margin:14px 0 5px;font-size:23px}.form{max-width:560px}.form label{display:block;margin:15px 0 6px;font:13px Arial,sans-serif;font-weight:bold}.form input,.form textarea,.form select{width:100%;padding:12px;border:1px solid var(--line);border-radius:4px;background:#fff;font:14px Arial,sans-serif}.form textarea{min-height:100px}.form button{margin-top:18px}.notice{padding:12px 14px;margin-bottom:18px;background:#e4efdf;border:1px solid #c5d9bd;font:14px Arial,sans-serif}.error{color:#a6402d;font:13px Arial,sans-serif}.table-wrap{overflow:auto}.table{width:100%;border-collapse:collapse;background:var(--cream);font:14px Arial,sans-serif}.table th,.table td{padding:14px;text-align:left;border-bottom:1px solid var(--line)}.inline{display:inline}.actions{display:flex;gap:8px;align-items:center}@media(max-width:650px){header{align-items:flex-start;gap:15px;flex-direction:column}nav{flex-wrap:wrap}h1{font-size:34px}}
</style>
<style>
.app-layout { min-height:100vh; }
.app-layout.authenticated { display:grid; grid-template-columns:250px minmax(0,1fr); }
.sidebar {
    position:sticky; top:0; z-index:10; height:100vh; overflow-y:auto;
    display:flex; flex-direction:column; padding:22px 16px;
    color:#dce9df;
    background:
        radial-gradient(circle at 20% 8%, rgba(255,255,255,.10), transparent 22%),
        linear-gradient(180deg, #264d3a 0%, #1d3a2d 100%);
    box-shadow:8px 0 24px rgba(29,41,37,.08);
}
.sidebar-brand {
    display:flex; align-items:center; gap:11px;
    margin:2px 8px 26px; color:#fffdf8;
    font-size:19px; font-weight:bold; letter-spacing:.2px;
}
.sidebar-brand .mark {
    width:40px; height:40px; margin:0;
    color:#264d3a; background:#f1cf85;
    box-shadow:0 7px 18px rgba(0,0,0,.15);
}
.sidebar-nav { display:flex; flex-direction:column; align-items:stretch; gap:5px; font:13px Arial,sans-serif; }
.sidebar-section {
    margin:16px 12px 7px; color:rgba(220,233,223,.58);
    font:bold 10px Arial,sans-serif; letter-spacing:1.5px; text-transform:uppercase;
}
.sidebar-nav a {
    position:relative; display:flex; align-items:center; justify-content:flex-start; gap:12px;
    width:100%; min-height:46px; padding:10px 12px;
    color:rgba(255,255,255,.72); border-radius:9px;
    transition:.18s ease;
}
.sidebar-nav a:hover { color:#fff; background:rgba(255,255,255,.08); transform:translateX(2px); }
.sidebar-nav a.active { color:#1d2925; background:#f1cf85; box-shadow:0 8px 18px rgba(13,35,25,.18); }
.sidebar-nav a.active::after {
    content:'';
    position:absolute; right:10px; width:5px; height:5px;
    background:#264d3a; border-radius:50%;
}
.sidebar-icon {
    display:grid; place-items:center; width:20px; height:20px;
    flex:0 0 20px;
}
.sidebar-icon svg { width:19px; height:19px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
.sidebar-account {
    display:flex; align-items:center; gap:10px;
    margin-top:auto; padding:14px 8px 2px;
    border-top:1px solid rgba(255,255,255,.12);
}
.sidebar-avatar {
    display:grid; place-items:center; width:38px; height:38px;
    flex:0 0 38px; color:#264d3a; background:#e9eddf;
    border:2px solid rgba(255,255,255,.22); border-radius:50%;
    font:bold 14px Arial,sans-serif;
}
.sidebar-account-info { min-width:0; flex:1; }
.sidebar-account strong {
    display:block; overflow:hidden; margin-bottom:3px;
    color:#fff; font:13px Arial,sans-serif; text-overflow:ellipsis; white-space:nowrap;
}
.sidebar-account .muted { overflow:hidden; margin:0; color:rgba(255,255,255,.58); font-size:11px; text-overflow:ellipsis; white-space:nowrap; }
.sidebar-account .inline { display:block; flex:0 0 auto; }
.sidebar-account button {
    width:38px; height:38px; padding:0;
    display:grid; place-items:center;
    color:#fff; background:rgba(255,255,255,.10);
    border:1px solid rgba(255,255,255,.12); border-radius:9px;
}
.sidebar-account button svg { width:18px; height:18px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
.app-layout.authenticated main { min-width:0; padding:42px 40px 70px; background:var(--paper); }
.app-layout.authenticated .app-content { max-width:1100px; margin:auto; }
.guest-shell { width:min(1100px,calc(100% - 32px)); margin:auto; }
.sidebar.student-sidebar {
    color:#dce5f3;
    background:linear-gradient(180deg,#1e2a4a 0%,#182238 100%);
    box-shadow:8px 0 24px rgba(20,30,55,.12);
}
.student-sidebar .sidebar-brand {
    height:50px;
    margin:0 4px 18px;
    padding:5px 8px;
    color:#fff;
}
.student-sidebar .sidebar-brand .mark {
    width:38px;
    height:38px;
    color:#fff;
    background:linear-gradient(135deg,#3974df,#4d96ff);
    box-shadow:0 8px 18px rgba(45,116,225,.28);
}
.student-sidebar .sidebar-brand small {
    display:block;
    margin-top:2px;
    color:#9ba9c4;
    font:10px Arial,sans-serif;
}
.student-sidebar .sidebar-nav { gap:4px; }
.student-sidebar .sidebar-section {
    margin:18px 10px 6px;
    color:#7f8fab;
    font-size:9px;
}
.student-sidebar .sidebar-nav a {
    min-height:48px;
    padding:10px 12px;
    color:#b9c4da;
    border-radius:8px;
}
.student-sidebar .sidebar-nav a:hover {
    color:#fff;
    background:rgba(255,255,255,.055);
    transform:none;
}
.student-sidebar .sidebar-nav a.active {
    color:#fff;
    background:linear-gradient(90deg,#2d6fd3 0%,#3979dc 100%);
    box-shadow:0 8px 18px rgba(38,103,199,.22);
}
.student-sidebar .sidebar-nav a.active::after { display:none; }
.student-sidebar .sidebar-account {
    margin:0;
    padding:14px 6px 2px;
    border-top:1px solid rgba(170,190,225,.10);
}
.student-sidebar .sidebar-avatar {
    color:#fff;
    background:linear-gradient(135deg,#4a86e8,#8b70d6);
    border:0;
}
.student-sidebar .sidebar-account strong { color:#eef3ff; }
.student-sidebar .sidebar-account .muted { color:#8796b3; }
.student-sidebar .sidebar-account button {
    width:36px;
    height:36px;
    color:#aab7cf;
    background:rgba(255,255,255,.035);
    border:1px solid rgba(170,190,225,.10);
}
@media(max-width:760px){
.app-layout.authenticated { grid-template-columns:210px minmax(0,1fr); }
.sidebar { padding:16px 12px; }
.sidebar-brand { justify-content:flex-start; margin:0 4px 24px; }
.sidebar-section { display:none; }
.sidebar-nav { align-items:stretch; }
.sidebar-nav a { justify-content:flex-start; width:100%; min-height:48px; padding:10px 12px; }
.sidebar-nav a.active::after { right:10px; }
.sidebar-account { justify-content:center; padding:12px 0 2px; }
.sidebar-avatar { width:42px; height:42px; }
.sidebar-account-info,.sidebar-account .inline { display:none; }
.app-layout.authenticated main { padding:28px 12px 50px; }
}
</style>
</head><body>
{{-- Pengguna yang masuk mendapat sidebar; tautan admin hanya tersedia untuk akun admin. --}}
@auth
<div class="app-layout authenticated">
<aside class="sidebar {{ auth()->user()->isAdmin() ? '' : 'student-sidebar' }}">
<a class="sidebar-brand" href="{{ route('home') }}">
<span class="mark">R</span>
<span>Ruang Baca
@if(! auth()->user()->isAdmin())
<small>Perpustakaan Digital</small>
@endif
</span>
</a>
<nav class="sidebar-nav">
@if(! auth()->user()->isAdmin())
<span class="sidebar-section">Menu Utama</span>
@endif
<a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard','loans.*') ? 'active' : '' }}" title="Dashboard">
<span class="sidebar-icon"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="3" width="7" height="7" rx="1"></rect><rect x="3" y="14" width="7" height="7" rx="1"></rect><rect x="14" y="14" width="7" height="7" rx="1"></rect></svg></span>
<span>Dashboard</span>
</a>
<a href="{{ route('collection') }}" class="{{ request()->routeIs('collection','book') ? 'active' : '' }}" title="Koleksi">
<span class="sidebar-icon"><svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"></path></svg></span>
<span>Koleksi</span>
</a>
@if(! auth()->user()->isAdmin())
<a href="{{ route('books.favorites') }}" class="{{ request()->routeIs('books.favorites') ? 'active' : '' }}" title="Buku Favorit">
<span class="sidebar-icon"><svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78Z"></path></svg></span><span>Buku Favorit</span>
</a>
<a href="{{ route('loans.borrowed') }}" class="{{ request()->routeIs('loans.borrowed') ? 'active' : '' }}" title="Peminjaman Buku">
<span class="sidebar-icon"><svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"></path><path d="M7 6v12M17 6v12"></path></svg></span><span>Peminjaman Buku</span>
</a>
<a href="{{ route('loans.history') }}" class="{{ request()->routeIs('loans.history') ? 'active' : '' }}" title="Riwayat Peminjaman">
<span class="sidebar-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2M3 12h3"></path></svg></span><span>Riwayat Peminjaman</span>
</a>
@endif
@if(auth()->user()->isAdmin())
<span class="sidebar-section">Administrasi</span>
<a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*','admin.user-approvals.*') ? 'active' : '' }}" title="Persetujuan">
<span class="sidebar-icon"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><path d="M20 8v6M17 11h6"></path></svg></span><span>Persetujuan</span>
</a>
<a href="{{ route('admin.books.index') }}" class="{{ request()->routeIs('admin.books.*') ? 'active' : '' }}" title="Kelola Buku">
<span class="sidebar-icon"><svg viewBox="0 0 24 24"><path d="M12 20H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v7"></path><path d="M12 3v17M16 18l2 2 4-4"></path></svg></span><span>Kelola Buku</span>
</a>
<a href="{{ route('admin.loans.index') }}" class="{{ request()->routeIs('admin.loans.*') ? 'active' : '' }}" title="Kelola Peminjaman">
<span class="sidebar-icon"><svg viewBox="0 0 24 24"><path d="M7 3h10v18H7z"></path><path d="M4 7h3M4 12h3M4 17h3M10 7h4M10 11h4M10 15h4"></path></svg></span><span>Kelola Peminjaman</span>
</a>
<a href="{{ route('admin.activity-logs.index') }}" class="{{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}" title="Aktivitas">
<span class="sidebar-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg></span><span>Aktivitas</span>
</a>
@endif
</nav>
<div class="sidebar-account">
<div class="sidebar-avatar">{{ str(auth()->user()->name)->substr(0, 1)->upper() }}</div>
<div class="sidebar-account-info"><strong>{{ auth()->user()->name }}</strong><p class="muted">{{ auth()->user()->nisn ?: auth()->user()->email }}</p></div>
<form class="inline" action="{{ route('logout') }}" method="post">@csrf<button type="submit" title="Keluar" aria-label="Keluar"><svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><path d="M16 17l5-5-5-5M21 12H9"></path></svg></button></form>
</div>
</aside>
<main>
<div class="app-content">
@if (session('success'))<div class="notice">{{ session('success') }}</div>@endif
@if ($errors->any())<div class="notice error">{{ $errors->first() }}</div>@endif
@yield('content')
</div>
</main>
</div>
@else
{{-- Pengunjung yang belum masuk menggunakan navigasi sederhana tanpa menu akun. --}}
<div class="guest-shell">
<header><a class="brand" href="{{ route('home') }}"><span class="mark">R</span>Ruang Baca</a><nav><a href="{{ route('collection') }}">Koleksi</a><a class="button" href="{{ route('login') }}">Masuk</a></nav></header>
<main>@if (session('success'))<div class="notice">{{ session('success') }}</div>@endif
@if ($errors->any())<div class="notice error">{{ $errors->first() }}</div>@endif
@yield('content')</main>
</div>
@endauth
<script>
// Jika sampul gagal dimuat, ganti satu kali agar gambar pengganti tidak memicu perulangan.
document.addEventListener('error', function (event) {
    if (event.target instanceof HTMLImageElement && !event.target.dataset.fallbackApplied) {
        event.target.dataset.fallbackApplied = '1';
        event.target.src = '{{ asset('book-placeholder.svg') }}';
    }
}, true);
</script>
</body></html>