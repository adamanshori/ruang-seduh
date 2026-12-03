<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        if (Menu::exists()) {
            return;
        }

        $menus = [
            [
                'name' => 'Kopi Susu Gula Aren',
                'category' => 'Kopi',
                'description' => 'Espresso, susu segar, dan gula aren asli. Manis legit dengan aroma karamel yang khas.',
                'price' => 22000,
                'serving' => 'Iced',
                'image' => 'images/menus/kopi-susu-gula-aren.jpg',
                'is_best_seller' => true,
            ],
            [
                'name' => 'Americano',
                'category' => 'Kopi',
                'description' => 'Double shot espresso dengan air panas atau es. Pahit bersih, cocok untuk pencinta kopi hitam.',
                'price' => 18000,
                'serving' => 'Hot & Iced',
                'image' => 'images/menus/americano.jpg',
                'is_best_seller' => false,
            ],
            [
                'name' => 'Cappuccino',
                'category' => 'Kopi',
                'description' => 'Perpaduan espresso, susu steamed, dan foam tebal yang lembut dengan latte art.',
                'price' => 24000,
                'serving' => 'Hot',
                'image' => 'images/menus/cappuccino.jpg',
                'is_best_seller' => true,
            ],
            [
                'name' => 'Caffe Latte',
                'category' => 'Kopi',
                'description' => 'Espresso dengan susu steamed yang creamy. Rasa kopinya lembut dan mudah dinikmati.',
                'price' => 25000,
                'serving' => 'Hot & Iced',
                'image' => 'images/menus/caffe-latte.jpg',
                'is_best_seller' => false,
            ],
            [
                'name' => 'V60 Single Origin',
                'category' => 'Kopi',
                'description' => 'Kopi seduh manual dari biji single origin pilihan. Rasa bersih dengan karakter buah dan floral.',
                'price' => 30000,
                'serving' => 'Hot',
                'image' => 'images/menus/v60-single-origin.jpg',
                'is_best_seller' => false,
            ],
            [
                'name' => 'Matcha Latte',
                'category' => 'Non-Kopi',
                'description' => 'Matcha premium dipadukan dengan susu segar. Segar, creamy, dan tidak terlalu manis.',
                'price' => 27000,
                'serving' => 'Iced',
                'image' => 'images/menus/matcha-latte.jpg',
                'is_best_seller' => true,
            ],
            [
                'name' => 'Chocolate Signature',
                'category' => 'Non-Kopi',
                'description' => 'Cokelat pekat racikan kami dengan susu. Kaya rasa dan cocok untuk semua usia.',
                'price' => 25000,
                'serving' => 'Hot & Iced',
                'image' => 'images/menus/chocolate-signature.jpg',
                'is_best_seller' => false,
            ],
            [
                'name' => 'Croissant Butter',
                'category' => 'Makanan',
                'description' => 'Croissant renyah berlapis dengan aroma butter yang wangi. Pas ditemani kopi pagi.',
                'price' => 20000,
                'serving' => '-',
                'image' => 'images/menus/croissant-butter.jpg',
                'is_best_seller' => false,
            ],
            [
                'name' => 'Chicken Rice Bowl',
                'category' => 'Makanan',
                'description' => 'Nasi hangat dengan ayam panggang berbumbu, sayuran segar, dan saus spesial.',
                'price' => 28000,
                'serving' => '-',
                'image' => 'images/menus/chicken-rice-bowl.jpg',
                'is_best_seller' => false,
            ],
            [
                'name' => 'Tiramisu Cake',
                'category' => 'Dessert',
                'description' => 'Kue lembut berlapis krim mascarpone dan kopi, ditaburi cokelat bubuk.',
                'price' => 32000,
                'serving' => '-',
                'image' => 'images/menus/tiramisu-cake.jpg',
                'is_best_seller' => false,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
