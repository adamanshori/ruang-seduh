<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Database\Factories\CompanyProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    /** @use HasFactory<CompanyProfileFactory> */
    use HasFactory;

    use HasPublicImage;

    protected $fillable = [
        'company_name',
        'tagline',
        'about_story',
        'vision',
        'mission',
        'opening_hours_weekday',
        'opening_hours_weekend',
        'address',
        'phone',
        'email',
        'instagram',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public static function current(): ?self
    {
        return static::where('is_active', true)->latest('id')->first()
            ?? static::latest('id')->first();
    }

    /**
     * @return list<string>
     */
    public function missionLines(): array
    {
        $lines = preg_split('/\r\n|\r|\n/', trim((string) $this->mission)) ?: [];

        return array_values(array_filter(array_map('trim', $lines)));
    }
}
