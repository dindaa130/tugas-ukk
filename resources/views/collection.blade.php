<!DOCTYPE html>
<!-- Halaman contoh katalog buku dengan kolom pencarian dan kartu koleksi. -->
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Koleksi | Ruang Baca</title>
    <style>
        :root { --ink:#1d2925; --muted:#6d7973; --paper:#f5f1e8; --cream:#fffdf8; --green:#2f624b; --line:#d7d8ce; --coral:#d86d4f; }
        * { box-sizing:border-box; } body { margin:0; color:var(--ink); background:var(--paper); font-family:Georgia,serif; } a { color:inherit; text-decoration:none; }
        .shell { width:min(1160px,calc(100% - 40px)); margin:auto; } header { display:flex; justify-content:space-between; align-items:center; padding:27px 0; border-bottom:1px solid var(--line); } .brand { display:flex; align-items:center; gap:12px; font-size:22px; font-weight:bold; } .mark { display:grid; place-items:center; width:36px; height:36px; color:var(--cream); background:var(--green); border-radius:50%; } nav { display:flex; gap:28px; color:var(--muted); font:14px Arial,sans-serif; } nav a:nth-child(2) { color:var(--ink); font-weight:bold; } .login { padding:11px 18px; color:var(--cream); background:var(--ink); border-radius:4px; }
        main { padding:70px 0 90px; } .eyebrow { color:var(--coral); font:bold 12px Arial,sans-serif; letter-spacing:2px; text-transform:uppercase; } h1 { margin:14px 0; font-size:clamp(42px,6vw,70px); line-height:1; font-weight:normal; } .lead { max-width:600px; color:var(--muted); font:17px/1.6 Arial,sans-serif; } .toolbar { display:flex; gap:12px; margin:42px 0 30px; } input, select { padding:14px; border:1px solid var(--line); border-radius:4px; color:var(--ink); background:var(--cream); font:14px Arial,sans-serif; } input { flex:1; } .books { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; } .book { position:relative; min-height:330px; padding:20px; display:flex; flex-direction:column; justify-content:end; overflow:hidden; color:var(--cream); border-radius:5px; } .book img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; } .book:after { position:absolute; inset:0; content:''; background:linear-gradient(180deg,transparent 20%,rgba(15,24,20,.86)); } .book > *:not(img) { position:relative; z-index:1; } .label { margin-bottom:auto; color:#fffdf8cc; font:11px Arial,sans-serif; letter-spacing:1px; text-transform:uppercase; } h2 { margin:0 0 7px; font-size:23px; font-weight:normal; } .book p { margin:0; color:#fffdf8cc; font:12px Arial,sans-serif; } footer { padding:22px 0; border-top:1px solid var(--line); color:var(--muted); font:12px Arial,sans-serif; }
        @media(max-width:760px) { .shell{width:calc(100% - 28px)} header{padding:18px 0} nav{gap:12px} nav a:not(.login){display:none} main{padding:50px 0} .toolbar{flex-direction:column} .books{grid-template-columns:repeat(2,1fr)} } @media(max-width:430px){.books{grid-template-columns:1fr}}
    </style>
</head>
<body><div class="shell">
    <header><a class="brand" href="{{ route('home') }}"><span class="mark">R</span> Ruang Baca</a><nav><a href="{{ route('home') }}">Beranda</a><a href="{{ route('collection') }}">Koleksi</a><a href="{{ route('about') }}">Tentang</a><a class="login" href="{{ route('login') }}">Masuk</a></nav></header>
    <main><span class="eyebrow">Rak digital</span><h1>Semua cerita, satu tempat.</h1><p class="lead">Cari bacaan yang cocok untuk suasana hatimu. Klik salah satu buku untuk melihat detail dan sinopsisnya.</p>
        <form class="toolbar"><input type="search" placeholder="Cari judul atau penulis..."><select aria-label="Pilih kategori"><option>Semua kategori</option><option>Fiksi</option><option>Sastra</option><option>Sejarah</option></select></form>
        <div class="books">
            <a class="book" href="{{ route('book','laut-bercerita') }}"><img src="https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&w=600&q=85" alt="Laut dan buku untuk Laut Bercerita"><span class="label">Fiksi</span><h2>Laut Bercerita</h2><p>Leila S. Chudori</p></a>
            <a class="book" href="{{ route('book','filosofi-teras') }}"><img src="https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&w=600&q=85" alt="Tumpukan buku"><span class="label">Pengembangan diri</span><h2>Filosofi Teras</h2><p>Henry Manampiring</p></a>
            <a class="book" href="{{ route('book','bumi-manusia') }}"><img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=600&q=85" alt="Buku bersampul merah muda"><span class="label">Sastra</span><h2>Bumi Manusia</h2><p>Pramoedya Ananta Toer</p></a>
            <a class="book" href="{{ route('book','hikayat-jakarta') }}"><img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=600&q=85" alt="Rak buku"><span class="label">Sejarah</span><h2>Hikayat Jakarta</h2><p>Alwi Shahab</p></a>
        </div>
    </main><footer>Ruang Baca · Membaca lebih dekat, setiap hari.</footer>
</div></body></html>
