<!DOCTYPE html>
<!-- Halaman utama menampilkan pencarian, statistik koleksi, dan buku pilihan. -->
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ruang Baca | Perpustakaan</title>
    <style>
        :root { --ink: #26775c; --muted: #6d7973; --paper: #f5f1e8; --cream: #c1dac2; --sage: #dce7d7; --green: #2f624b; --line: #d7d8ce; --coral: #d86d4f; }
        * { box-sizing: border-box; }
        body { margin: 0; color: var(--ink); background: var(--paper); font-family: Georgia, 'Times New Roman', serif; }
        a { color: inherit; text-decoration: none; }
        .shell { width: min(1160px, calc(100% - 40px)); margin: 0 auto; }
        header { display: flex; align-items: center; justify-content: space-between; padding: 27px 0; border-bottom: 1px solid var(--line); }
        .brand { display: flex; align-items: center; gap: 12px; font-size: 22px; font-weight: bold; }
        .brand-mark { display: grid; place-items: center; width: 36px; height: 36px; color: var(--cream); background: var(--green); border-radius: 50%; font-size: 17px; }
        nav { display: flex; align-items: center; gap: 30px; color: var(--muted); font-family: Arial, sans-serif; font-size: 14px; }
        nav a:first-child { color: var(--ink); font-weight: bold; }
        .login { padding: 11px 18px; color: var(--cream); background: var(--ink); border-radius: 4px; }
        .hero { display: grid; grid-template-columns: 1.08fr .92fr; gap: 70px; align-items: center; padding: 78px 0 70px; }
        .eyebrow { margin: 0 0 17px; color: var(--coral); font: bold 12px Arial, sans-serif; letter-spacing: 2px; text-transform: uppercase; }
        h1 { max-width: 590px; margin: 0; font-size: clamp(42px, 6vw, 76px); line-height: .98; letter-spacing: -2px; font-weight: normal; }
        .intro { max-width: 480px; margin: 25px 0 30px; color: var(--muted); font: 17px/1.65 Arial, sans-serif; }
        .search { display: flex; max-width: 510px; padding: 6px; background: var(--cream); border: 1px solid var(--line); border-radius: 5px; }
        .search input { min-width: 0; flex: 1; padding: 13px 14px; border: 0; outline: 0; color: var(--ink); background: transparent; font: 15px Arial, sans-serif; }
        .search button { padding: 0 19px; border: 0; border-radius: 3px; color: var(--cream); background: var(--coral); font: bold 14px Arial, sans-serif; cursor: pointer; }
        .hero-art { position: relative; min-height: 340px; padding: 38px; background: var(--sage); border-radius: 44% 8px 44% 8px; overflow: hidden; }
        .hero-art:before, .hero-art:after { position: absolute; content: ''; border: 1px solid rgba(47, 98, 75, .23); border-radius: 50%; }
        .hero-art:before { width: 290px; height: 290px; top: -75px; right: -30px; }
        .hero-art:after { width: 180px; height: 180px; bottom: -60px; left: -35px; }
        .quote { position: relative; z-index: 1; max-width: 280px; margin-top: 66px; color: var(--green); font-size: 28px; line-height: 1.2; }
        .quote small { display: block; margin-top: 20px; color: var(--muted); font: 12px Arial, sans-serif; letter-spacing: 1px; text-transform: uppercase; }
        .section-head { display: flex; align-items: end; justify-content: space-between; margin-bottom: 22px; }
        h2 { margin: 0; font-size: 30px; font-weight: normal; }
        .section-head a { color: var(--coral); font: 14px Arial, sans-serif; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 70px; }
        .stat { padding: 22px; background: var(--cream); border: 1px solid var(--line); border-radius: 4px; }
        .stat strong { display: block; margin-bottom: 8px; color: var(--green); font-size: 30px; font-weight: normal; }
        .stat span { color: var(--muted); font: 13px Arial, sans-serif; }
        .books { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; padding-bottom: 80px; }
        .book { position: relative; min-height: 285px; padding: 18px; display: flex; flex-direction: column; justify-content: end; overflow: hidden; border-radius: 4px; color: #fffdf8; }
        .book-image { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .book:after { position: absolute; inset: 0; content: ''; background: linear-gradient(180deg, rgba(15, 24, 20, .05) 25%, rgba(15, 24, 20, .8) 100%); }
        .book > *:not(.book-image) { position: relative; z-index: 1; }
        .book-label { margin-bottom: auto; color: rgba(255, 253, 248, .8); font: 11px Arial, sans-serif; letter-spacing: 1px; text-transform: uppercase; }
        .book h3 { margin: 0 0 7px; font-size: 21px; line-height: 1.1; font-weight: normal; }
        .book p { margin: 0; color: rgba(255, 253, 248, .8); font: 12px Arial, sans-serif; }
        footer { padding: 22px 0; border-top: 1px solid var(--line); color: var(--muted); font: 12px Arial, sans-serif; }
        @media (max-width: 760px) { .shell { width: min(100% - 28px, 560px); } header { padding: 18px 0; } nav { gap: 12px; } nav a:not(.login) { display: none; } .hero { grid-template-columns: 1fr; gap: 32px; padding: 52px 0; } .hero-art { min-height: 250px; } .quote { margin-top: 34px; } .stats { margin-bottom: 50px; } .books { grid-template-columns: repeat(2, 1fr); padding-bottom: 50px; } }
        @media (max-width: 420px) { .books { grid-template-columns: 1fr; } .stats { gap: 8px; } .stat { padding: 15px 10px; } .stat strong { font-size: 24px; } .search button { padding: 0 12px; } }
    </style>
</head>
<body>
    <div class="shell">
        <header>
            <a class="brand" href="{{ url('/') }}"><span class="brand-mark">R</span> Ruang Baca</a>
            <nav>
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('collection') }}">Koleksi</a>
                <a href="{{ route('about') }}">Tentang</a>
                @auth<a class="login" href="{{ route('dashboard') }}">Dashboard</a>@else<a class="login" href="{{ route('login') }}">Masuk</a>@endauth
            </nav>
        </header>
        <main>
            <!-- Bagian pembuka berisi pencarian yang mengarahkan ke halaman koleksi. -->
            <section class="hero" id="tentang">
                <div>
                    <p class="eyebrow">Perpustakaan untuk semua</p>
                    <h1>Temukan cerita yang ingin kamu bawa pulang.</h1>
                    <p class="intro">Jelajahi koleksi pilihan, simpan bacaan favorit, dan nikmati pengalaman membaca yang lebih dekat.</p>
                    <form class="search" action="{{ route('collection') }}" method="get">
                        <input type="search" name="q" placeholder="Cari judul, penulis, atau topik..." aria-label="Cari koleksi">
                        <button type="submit">Cari</button>
                    </form>
                </div>
                <div class="hero-art"><p class="quote">"Sebuah buku adalah mimpi yang kau pegang di tangan."<small>Neil Gaiman</small></p></div>
            </section>
            <section id="koleksi">
                <!-- Statistik dihitung oleh HomeController; buku pilihan diambil dari koleksi terbaru. -->
                <div class="section-head"><h2>Perpustakaan hari ini</h2><a href="{{ route('collection') }}"></a></div>
                <div class="stats"><div class="stat"><strong>{{ number_format($stats['available_books'], 0, ',', '.') }}</strong><span>Buku tersedia</span></div><div class="stat"><strong>{{ number_format($stats['active_members'], 0, ',', '.') }}</strong><span>Anggota aktif</span></div><div class="stat"><strong>{{ number_format($stats['new_books'], 0, ',', '.') }}</strong><span>Buku baru bulan ini</span></div></div>
                <div class="section-head"><h2>Pilihan untukmu</h2><a href="{{ route('collection') }}">Jelajahi pilihan -></a></div>
                <div class="books">
                    @forelse ($books as $book)
                        <a class="book" href="{{ route('book', $book) }}">
                            <img class="book-image" src="{{ $book->image ?: asset('book-placeholder.svg') }}" alt="Sampul {{ $book->title }}">
                            <span class="book-label">{{ $book->category }}</span>
                            <h3>{{ $book->title }}</h3>
                            <p>{{ $book->author }}</p>
                        </a>
                    @empty
                        <p class="muted">Belum ada buku di koleksi.</p>
                    @endforelse
                </div>
            </section>
        </main>
        <footer id="masuk">Ruang Baca &middot; Membaca lebih dekat, setiap hari.</footer>
    </div>
</body>
</html>
