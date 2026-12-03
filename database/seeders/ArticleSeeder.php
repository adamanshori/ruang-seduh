<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        if (Article::exists()) {
            return;
        }

        $articles = [
            [
                'title' => 'Mengenal Seduh Manual V60 dan Karakter Rasanya',
                'slug' => 'mengenal-seduh-manual-v60-dan-karakter-rasanya',
                'category' => 'Edukasi',
                'excerpt' => 'Metode pour-over V60 menonjolkan kejernihan rasa dan aroma alami biji kopi single origin.',
                'content' => "Metode V60 merupakan salah satu teknik seduh manual yang paling digemari di Ruang Seduh. Dengan bentuk kerucut bersudut 60 derajat dan aliran air yang terkontrol, metode ini menghasilkan karakter rasa yang bersih, ringan, dan kompleks.\n\nBarista kami menyesuaikan ukuran gilingan, suhu air sekitar 90-93 derajat Celsius, serta rasio kopi dan air agar setiap cangkir mampu menampilkan catatan buah dan floral khas biji kopi Nusantara.",
                'image' => 'images/menus/v60-single-origin.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Cerita di Balik Kopi Susu Gula Aren Ruang Seduh',
                'slug' => 'cerita-di-balik-kopi-susu-gula-aren-ruang-seduh',
                'category' => 'Cerita Kopi',
                'excerpt' => 'Perpaduan espresso seimbang, susu segar, dan gula aren murni yang menjadi favorit pelanggan.',
                'content' => "Kopi Susu Gula Aren menjadi salah satu menu andalan di Ruang Seduh sejak hari pertama kami buka. Kuncinya terletak pada pemilihan gula aren asli yang dimasak perlahan hingga menghasilkan aroma karamel yang lembut.\n\nDipadukan dengan double shot espresso house blend kami dan susu segar dingin, minuman ini cocok dinikmati kapan saja, baik saat bekerja maupun bersantai bersama teman.",
                'image' => 'images/menus/kopi-susu-gula-aren.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Tips Menemukan Sudut Nyaman untuk Bekerja dari Kafe',
                'slug' => 'tips-menemukan-sudut-nyaman-untuk-bekerja-dari-kafe',
                'category' => 'Gaya Hidup',
                'excerpt' => 'Suasana hangat, pencahayaan alami, dan secangkir cappuccino membantu menjaga fokus sepanjang hari.',
                'content' => "Bekerja dari kedai kopi kini menjadi rutinitas banyak orang. Di Ruang Seduh, kami menata meja dan pencahayaan agar pengunjung tetap nyaman berlama-lama tanpa kehilangan suasana santai.\n\nCobalah datang pada pagi hari saat aroma croissant panggang baru saja memenuhi ruangan, ditemani secangkir cappuccino hangat untuk memulai hari dengan lebih produktif.",
                'image' => 'images/tentang.jpg',
                'is_published' => true,
                'published_at' => now()->subDay(),
            ],
        ];

        foreach ($articles as $article) {
            Article::create($article);
        }
    }
}
