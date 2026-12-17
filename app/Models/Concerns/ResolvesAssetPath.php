<?php
// app/Models/Concerns/ResolvesAssetPath.php
namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait ResolvesAssetPath
{
    protected function resolveFileUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return file_exists(public_path($path))
            ? asset($path)
            : asset('storage/' . $path);
    }
}