<?php

namespace Database\Factories;

use App\Models\CompanyProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CompanyProfile>
 */
class CompanyProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_name' => 'Ruang Seduh',
            'tagline' => 'Tempat singgah untuk secangkir kopi dan obrolan hangat.',
            'about_story' => fake()->paragraphs(2, true),
            'vision' => fake()->sentence(),
            'mission' => "Menyajikan kopi berkualitas\nMelayani dengan ramah\nMenjaga kenyamanan pengunjung",
            'opening_hours_weekday' => 'Senin - Jumat: 08.00 - 22.00 WIB',
            'opening_hours_weekend' => 'Sabtu - Minggu: 09.00 - 23.00 WIB',
            'address' => fake()->address(),
            'phone' => '0812-3456-7890',
            'email' => 'halo@ruangseduh.test',
            'instagram' => '@ruangseduh',
            'image' => 'images/tentang.jpg',
            'is_active' => true,
        ];
    }
}
