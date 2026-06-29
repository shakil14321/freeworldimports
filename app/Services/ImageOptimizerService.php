<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageOptimizerService
{
    private const SIZES = [
        'thumbnail' => 150,
        'medium' => 400,
        'large' => 800,
    ];

    public function url(array|string|null $path, string $size = 'medium'): string
    {
        $relativePath = $this->resolveSourcePath($path);

        if (! $relativePath) {
            return asset('images/no.jpg');
        }

        if (Str::startsWith($relativePath, ['http://', 'https://', '//'])) {
            return $relativePath;
        }

        $extension = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION));

        if (in_array($extension, ['svg', 'webp'], true)) {
            return asset($relativePath);
        }

        $optimizedPath = $this->optimizedPath($relativePath, $size);

        if ($this->generate($relativePath, $optimizedPath, $size)) {
            return Storage::disk('public')->url($optimizedPath);
        }

        return asset($relativePath);
    }

    private function resolveSourcePath(array|string|null $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (is_array($path)) {
            $path = Arr::first($path);
        }

        if (! is_string($path)) {
            return null;
        }

        $path = trim($path);

        if (Str::startsWith($path, '[')) {
            $decoded = json_decode($path, true);
            $path = is_array($decoded) ? (string) Arr::first($decoded) : $path;
        }

        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');

        $candidates = [
            $path,
            "images/product/{$path}",
            "images/category/{$path}",
            "images/slider/{$path}",
            "images/brand/{$path}",
            "images/Feature/{$path}",
            "images/add/{$path}",
            "images/footer/{$path}",
            "images/setting/{$path}",
            "images/supplier/{$path}",
            "images/blog/{$path}",
        ];

        foreach ($candidates as $candidate) {
            if (is_file(public_path($candidate))) {
                return $candidate;
            }
        }

        return null;
    }

    private function optimizedPath(string $relativePath, string $size): string
    {
        $size = array_key_exists($size, self::SIZES) ? $size : 'medium';
        $hash = sha1($relativePath);

        return "cache/images/{$size}/{$hash}.webp";
    }

    private function generate(string $relativePath, string $optimizedPath, string $size): bool
    {
        $sourcePath = public_path($relativePath);
        $targetPath = storage_path("app/public/{$optimizedPath}");

        if (! is_file($sourcePath)) {
            return false;
        }

        if (is_file($targetPath) && filemtime($targetPath) >= filemtime($sourcePath)) {
            return true;
        }

        Storage::disk('public')->makeDirectory(dirname($optimizedPath));

        $manager = new ImageManager(new Driver());
        $width = self::SIZES[$size] ?? self::SIZES['medium'];

        try {
            $image = $manager->read($sourcePath);
            $image->scaleDown(width: $width);
            $image->toWebp(quality: 75)->save($targetPath);

            return is_file($targetPath);
        } catch (\Throwable $exception) {
            report($exception);

            return false;
        }
    }
}
