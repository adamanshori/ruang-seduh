<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Database\Factories\MenuFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    /** @use HasFactory<MenuFactory> */
    use HasFactory;

    use HasPublicImage;

    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'serving',
        'image',
        'is_best_seller',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_best_seller' => 'boolean',
        ];
    }
}
