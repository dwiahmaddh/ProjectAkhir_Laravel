<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (password otomatis di-hash oleh cast 'hashed' pada model User)
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Blog',
                'password' => 'admin12345',
                'bio' => 'Penulis dan pengelola blog ini. Saya menulis tentang teknologi, pemrograman, dan dunia pendidikan dengan bahasa yang sederhana agar mudah dipahami siapa saja.',
                'photo' => 'assets/images/author.jpg',
            ]
        );

        $names = [
            'Teknologi' => 'Kabar dan ulasan seputar teknologi terkini.',
            'Pemrograman' => 'Belajar membuat aplikasi dan website.',
            'Pendidikan' => 'Tips belajar dan cerita dunia kampus.',
            'Gaya Hidup' => 'Kebiasaan sehari-hari yang bermanfaat.',
            'Tips & Trik' => 'Trik praktis untuk mempermudah pekerjaan.',
        ];
        $cat = [];
        foreach ($names as $name => $desc) {
            $cat[$name] = Category::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($name)],
                ['name' => $name, 'description' => $desc]
            );
        }

        $isi = "Dunia digital berkembang sangat cepat. Setiap hari ada alat, aplikasi, dan cara kerja baru yang membuat pekerjaan menjadi lebih mudah dan efisien.\n\nAgar tidak tertinggal, kita perlu membiasakan diri untuk terus belajar. Mulailah dari hal kecil, misalnya meluangkan waktu tiga puluh menit setiap hari untuk membaca atau mencoba sesuatu yang baru.\n\nYang terpenting adalah konsisten. Kemajuan besar hampir selalu berasal dari kebiasaan kecil yang dilakukan terus-menerus.";

        $posts = [
            ['Belajar Laravel dari Nol untuk Pemula', 'Pemrograman', 6, 'Langkah awal memahami Laravel, framework PHP yang populer untuk membangun aplikasi web modern.', 320, 20],
            ['Cara Efektif Belajar di Era Digital', 'Pendidikan', 1, 'Strategi sederhana agar belajar online tetap fokus dan hasilnya maksimal.', 210, 18],
            ['Mengenal Dasar-Dasar Database MySQL', 'Pemrograman', 2, 'Memahami tabel, relasi, dan query dasar yang wajib dikuasai pengembang web.', 185, 15],
            ['Tren Teknologi yang Layak Dipantau', 'Teknologi', 3, 'Beberapa perkembangan teknologi yang berpengaruh pada pekerjaan dan kehidupan sehari-hari.', 150, 12],
            ['Kebiasaan Kecil untuk Produktivitas Harian', 'Gaya Hidup', 4, 'Kebiasaan ringan yang terbukti membantu menjaga fokus dan energi sepanjang hari.', 96, 9],
            ['Trik Mengatur Waktu Saat Mengerjakan Tugas', 'Tips & Trik', 5, 'Cara membagi waktu agar tugas kuliah selesai tanpa begadang.', 64, 5],
        ];

        foreach ($posts as [$title, $category, $img, $excerpt, $views, $daysAgo]) {
            Post::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($title)],
                [
                    'category_id' => $cat[$category]->id,
                    'user_id' => $admin->id,
                    'title' => $title,
                    'excerpt' => $excerpt,
                    'content' => $isi,
                    'thumbnail' => "assets/images/post/post-{$img}.jpg",
                    'status' => 'published',
                    'published_at' => now()->subDays($daysAgo),
                    'views' => $views,
                ]
            );
        }

        // Satu artikel draft untuk menguji status Draft/Published
        Post::updateOrCreate(
            ['slug' => 'contoh-artikel-draft'],
            [
                'category_id' => $cat['Teknologi']->id,
                'user_id' => $admin->id,
                'title' => 'Contoh Artikel Draft',
                'excerpt' => 'Artikel ini belum dipublikasikan.',
                'content' => 'Isi artikel draft. Hanya terlihat di halaman admin.',
                'thumbnail' => null,
                'status' => 'draft',
                'published_at' => null,
                'views' => 0,
            ]
        );

        $first = Post::where('slug', 'belajar-laravel-dari-nol-untuk-pemula')->first();
        if ($first && $first->comments()->count() === 0) {
            Comment::create([
                'post_id' => $first->id,
                'name' => 'Rina',
                'email' => 'rina@example.com',
                'content' => 'Artikelnya mudah dipahami, terima kasih!',
                'status' => 'approved',
            ]);
        }
    }
}
