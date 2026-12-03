<?php

namespace App\Models\Concerns;

trait HasPublicImage
{
    public function imageUrl(?string $fallback = 'images/banner.jpeg'): string
    {
        $path = $this->image ?: $fallback;

        if (! $path) {
            return asset('images/banner.jpeg');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return asset('storage/'.$path);
    }

    public function imageFilesystemPath(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'images/')) {
            return public_path($this->image);
        }

        return storage_path('app/public/'.$this->image);
    }
}
