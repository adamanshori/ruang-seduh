<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageUploadService
{
    public function replace(?UploadedFile $file, string $directory, ?string $currentPath = null, ?string $defaultPath = null): ?string
    {
        if (! $file) {
            return $currentPath ?? $defaultPath;
        }

        $newPath = $file->store('uploads/'.trim($directory, '/'), 'public');

        if ($currentPath && $currentPath !== $newPath) {
            $this->delete($currentPath);
        }

        return $newPath;
    }

    public function delete(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'uploads/')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
