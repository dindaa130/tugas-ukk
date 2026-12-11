<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Menyiapkan akun demo dan koleksi contoh saat database di-seed.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // updateOrCreate membuat seeding aman dijalankan berulang tanpa akun duplikat.
        User::updateOrCreate(['email' => 'admin@ruangbaca.test'], ['name' => 'Admin Perpustakaan', 'role' => 'admin', 'approval_status' => 'approved', 'password' => 'password']);
        User::updateOrCreate(['email' => 'user@ruangbaca.test'], ['name' => 'Pengguna Demo', 'role' => 'user', 'approval_status' => 'approved', 'password' => 'password']);

        // Daftar data buku demo; slug digunakan sebagai kunci agar data bisa diperbarui.
        foreach ([
            ['title' => 'Laut Bercerita', 'slug' => 'laut-bercerita', 'author' => 'Leila S. Chudori', 'category' => 'Fiksi', 'image' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&w=800&q=85', 'description' => 'Sebuah kisah tentang persahabatan, kehilangan, dan keberanian untuk terus mengingat.', 'stock' => 3],
            ['title' => 'Filosofi Teras', 'slug' => 'filosofi-teras', 'author' => 'Henry Manampiring', 'category' => 'Pengembangan diri', 'image' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=800&q=85', 'description' => 'Pengantar praktis untuk menjalani hidup dengan lebih tenang melalui filsafat Stoisisme.', 'stock' => 2],
            ['title' => 'Bumi Manusia', 'slug' => 'bumi-manusia', 'author' => 'Pramoedya Ananta Toer', 'category' => 'Sastra', 'image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=800&q=85', 'description' => 'Perjalanan Minke mencari kebebasan, identitas, dan keadilan di tengah zaman kolonial.', 'stock' => 4],
            ['title' => 'Hikayat Jakarta', 'slug' => 'hikayat-jakarta', 'author' => 'Alwi Shahab', 'category' => 'Sejarah', 'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=800&q=85', 'description' => 'Catatan hangat tentang wajah Jakarta dan kisah manusia yang membentuknya.', 'stock' => 2],
            ['title' => 'Negeri 5 Menara', 'slug' => 'negeri-5-menara', 'author' => 'Ahmad Fuadi', 'category' => 'Fiksi', 'image' => 'https://images.unsplash.com/photo-1516979187457-637abb4f9353?auto=format&fit=crop&w=800&q=85', 'description' => 'Perjalanan enam sahabat mengejar mimpi dari sebuah pesantren sederhana.', 'stock' => 3],
            ['title' => 'Sapiens', 'slug' => 'sapiens', 'author' => 'Yuval Noah Harari', 'category' => 'Sejarah', 'image' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=800&q=85', 'description' => 'Kisah besar perjalanan manusia dari masa pemburu hingga dunia modern.', 'stock' => 2],
            ['title' => 'Atomic Habits', 'slug' => 'atomic-habits', 'author' => 'James Clear', 'category' => 'Pengembangan diri', 'image' => 'https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=800&q=85', 'description' => 'Panduan membangun kebiasaan baik melalui perubahan kecil yang konsisten.', 'stock' => 4],
            ['title' => 'Pulang', 'slug' => 'pulang', 'author' => 'Leila S. Chudori', 'category' => 'Sastra', 'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=800&q=85', 'description' => 'Novel tentang kehilangan rumah, ingatan, dan arti pulang bagi seseorang.', 'stock' => 2],
            ['title' => 'Perahu Kertas', 'slug' => 'perahu-kertas', 'author' => 'Dee Lestari', 'category' => 'Fiksi', 'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=800&q=85', 'description' => 'Kisah Kugy dan Keenan dalam menemukan cinta, cita-cita, serta jalan hidup.', 'stock' => 3],
            ['title' => 'Laskar Pelangi', 'slug' => 'laskar-pelangi', 'author' => 'Andrea Hirata', 'category' => 'Fiksi', 'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=85', 'description' => 'Semangat anak-anak Belitung dalam mengejar pendidikan dan impian.', 'stock' => 4],
            ['title' => 'Fahrenheit 451', 'slug' => 'fahrenheit-451', 'author' => 'Ray Bradbury', 'category' => 'Sains fiksi', 'image' => 'https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?auto=format&fit=crop&w=800&q=85', 'description' => 'Dunia masa depan ketika buku dilarang dan rasa ingin tahu menjadi perlawanan.', 'stock' => 2],
            ['title' => 'The Alchemist', 'slug' => 'the-alchemist', 'author' => 'Paulo Coelho', 'category' => 'Filsafat', 'image' => 'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=800&q=85', 'description' => 'Perjalanan seorang penggembala mengikuti impian dan menemukan makna hidup.', 'stock' => 3],
        ] as $book) {
            Book::updateOrCreate(['slug' => $book['slug']], $book);
        }
    }
}
