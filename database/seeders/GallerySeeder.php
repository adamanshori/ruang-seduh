<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        if (Gallery::exists()) {
            return;
        }

        $galleries = [
            [
                'title' => 'Sudut Hangat Ruang Seduh',
                'category' => 'Suasana',
                'description' => 'Area duduk nyaman dengan pencahayaan hangat untuk bersantai dan berdiskusi.',
                'image' => 'images/tentang.jpg',
                'is_featured' => true,
            ],
            [
                'title' => 'Bar Seduh Utama',
                'category' => 'Suasana',
                'description' => 'Tempat barista kami meracik setiap cangkir kopi dengan penuh ketelitian.',
                'image' => 'images/banner.jpeg',
                'is_featured' => true,
            ],
            [
                'title' => 'Latte Art Cappuccino',
                'category' => 'Seduhan',
                'description' => 'Foam susu lembut dan espresso pilihan yang dituangkan menjadi sajian klasik.',
                'image' => 'images/menus/cappuccino.jpg',
                'is_featured' => true,
            ],
            [
                'title' => 'Manual Brew V60',
                'category' => 'Seduhan',
                'description' => 'Proses penyeduhan kopi single origin secara manual untuk rasa yang bersih.',
                'image' => 'images/menus/v60-single-origin.jpg',
                'is_featured' => false,
            ],
            [
                'title' => 'Teman Kopi Pagi',
                'category' => 'Menu',
                'description' => 'Croissant butter renyah yang baru dipanggang setiap pagi.',
                'image' => 'images/menus/croissant-butter.jpg',
                'is_featured' => false,
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }
    }
}
