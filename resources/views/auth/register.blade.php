@extends('layouts.app')

@section('content')
{{-- Akun hasil formulir ini berstatus menunggu persetujuan admin sebelum dapat digunakan untuk masuk. --}}
    <style>
        .register-wrap { 
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            max-width: 980px;
            margin: 20px auto 0;
            background: #fffdf8;
            border: 1px solid var(--line);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(29, 41, 37, 0.07);
        }

        .register-visual {
            position: relative;
            min-height: 520px;
            background: linear-gradient(135deg, rgba(23, 33, 25, 0.70), rgba(40, 61, 47, 0.38));
            overflow: hidden;
        }

        .register-visual::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.18), transparent 22%),
                linear-gradient(180deg, rgba(0,0,0,0.10), rgba(0,0,0,0.18));
        }

        .book-cover {
            position: absolute;
            left: 50%;
            top: 50%;
            width: min(270px, 68%);
            min-height: 380px;
            padding: 18px 18px 26px;
            background:
                linear-gradient(180deg, rgba(255,255,255,0.08), rgba(0,0,0,0.08)),
                linear-gradient(180deg, #cb8a58 0%, #9f5a3d 100%);
            border-radius: 12px;
            box-shadow: 0 32px 40px rgba(21, 18, 12, 0.35);
            transform: translate(-50%, -50%) rotate(-8deg);
            border: 1px solid rgba(76, 44, 28, 0.35);
        }

        .book-cover::before {
            content: '';
            position: absolute;
            left: 18px;
            top: 14px;
            bottom: 14px;
            width: 9px;
            background: rgba(87, 47, 30, 0.22);
            border-radius: 999px;
        }

        .book-cover::after {
            content: '';
            position: absolute;
            right: 18px;
            top: 18px;
            bottom: 18px;
            width: 12px;
            background: rgba(255,255,255,0.14);
            border-radius: 4px;
            border-left: 1px solid rgba(255,255,255,0.35);
        }

        .book-cover .label {
            display: inline-block;
            margin: 12px 0 18px 22px;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(59, 34, 18, 0.18);
            color: #fff5ee;
            font: 700 10px Arial, sans-serif;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .book-cover h2 {
            margin: 0 0 12px 22px;
            color: #fffdf8;
            font-size: clamp(26px, 3vw, 38px);
            line-height: 0.95;
            font-weight: 800;
            letter-spacing: -1px;
            text-transform: uppercase;
            max-width: 150px;
        }

        .book-cover .author {
            margin-left: 22px;
            color: rgba(255, 246, 239, 0.82);
            font: 700 11px Arial, sans-serif;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .book-cover .ornament {
            position: absolute;
            left: 22px;
            bottom: 28px;
            width: 80px;
            height: 2px;
            background: rgba(255, 245, 236, 0.72);
            box-shadow: 0 8px 0 rgba(255, 245, 236, 0.38);
        }

        .register-form {
            padding: 42px 36px 32px;
        }

        .register-form h1 {
            margin: 0 0 10px;
            font-size: clamp(30px, 4vw, 42px);
            line-height: 1.1;
        }

        .register-form .muted {
            margin-bottom: 24px;
        }

        .form {
            max-width: 100%;
        }

        .form label {
            margin-top: 15px;
        }

        .form input {
            margin-top: 6px;
        }

        .register-form button {
            width: 100%;
            margin-top: 20px;
        }

        .register-form .subtle {
            margin-top: 18px;
            text-align: center;
        }

        @media (max-width: 760px) {
            .register-wrap {
                grid-template-columns: 1fr;
            }

            .register-visual {
                min-height: 260px;
            }

            .register-form {
                padding: 28px 20px 24px;
            }
        }
    </style>

    <div class="register-wrap">
        <div class="register-visual" aria-hidden="true">
            <div class="book-cover">
                <span class="label">Novel</span>
                <h2>Ruang Baca</h2>
                <div class="author">Perpustakaan</div>
                <span class="ornament"></span>
            </div>
        </div>

        <div class="register-form">
            <h1>Daftar sebagai peminjam</h1>
            <p class="muted">Buat akun baru untuk meminjam buku, melihat koleksi, dan mengecek riwayat peminjaman Anda.</p>
            <p class="muted">Setelah mendaftar, akun akan menunggu persetujuan admin sebelum dapat digunakan untuk masuk.</p>

            <form class="form" method="post" action="{{ route('register') }}">
                @csrf

                <label for="name">Nama lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required>

                <label for="email">Email siswa</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required>

                <label for="nisn">NISN</label>
                <input id="nisn" name="nisn" type="text" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" value="{{ old('nisn') }}" required>

                <label for="class">Kelas</label>
                <input id="class" name="class" type="text" maxlength="50" placeholder="Contoh: X IPA 1" value="{{ old('class') }}" required>

                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password" required>

                <label for="password_confirmation">Ulangi kata sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required>

                <button type="submit">Buat akun</button>
            </form>

            <p class="muted subtle">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
        </div>
    </div>
@endsection