<?php

use App\Services\ImageOptimizerService;

if (! function_exists('image_url')) {
    function image_url(array|string|null $path, string $size = 'medium'): string
    {
        return app(ImageOptimizerService::class)->url($path, $size);
    }
}
