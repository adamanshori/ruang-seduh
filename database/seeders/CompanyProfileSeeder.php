<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        if (CompanyProfile::exists()) {
            return;
        }

        CompanyProfile::create([
            'company_name' => 'Ruang Seduh',
            'tagline' => 'Tempat singgah untuk secangkir kopi dan obrolan hangat.',
            'about_story' => "Ruang Seduh lahir dari kecintaan pada kopi dan keinginan menghadirkan tempat yang nyaman untuk bertemu, bekerja, atau sekadar beristirahat. Kami memilih biji kopi dengan teliti dan menyeduhnya dengan sepenuh hati.\n\nSetiap menu kami racik dengan bahan segar, supaya setiap kunjungan terasa hangat dan berkesan.",
            'vision' => 'Menjadi kedai kopi yang dikenal karena kualitas seduhan dan suasananya yang hangat.',
            'mission' => "Menyajikan kopi dan hidangan berkualitas\nMelayani dengan ramah dan tulus\nMenjaga kenyamanan setiap pengunjung",
            'opening_hours_weekday' => 'Senin - Jumat: 08.00 - 22.00 WIB',
            'opening_hours_weekend' => 'Sabtu - Minggu: 09.00 - 23.00 WIB',
            'address' => "Jl. Cinda No. 12\nJakarta, Indonesia",
            'phone' => '0812-3456-7890',
            'email' => 'halo@ruangseduh.test',
            'instagram' => '@ruangseduh',
            'image' => 'images/tentang.jpg',
            'is_active' => true,
        ]);
    }
}
