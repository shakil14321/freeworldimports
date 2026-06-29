<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Spatie\ResponseCache\Facades\ResponseCache;

class StorefrontCacheInvalidator
{
    private const CATALOG_CACHE_KEYS = [
        'category-tree',
        'product-price-range',
        'homepage-categories',
        'homepage-new-arrivals',
        'homepage-featured-products',
        'homepage-counting-offer',
        'homepage-hot-sale-products',
    ];

    private const MARKETING_CACHE_KEYS = [
        'storefront:homepage-special-deals-banner',
        'storefront:homepage-blog-banner',
        'storefront:homepage-blogs',
        'frontend:special-deals-banners',
    ];

    public function clearCatalog(): void
    {
        foreach (self::CATALOG_CACHE_KEYS as $key) {
            Cache::forget("storefront:{$key}");
        }

        $this->clearResponses();
    }

    public function clearMarketingContent(): void
    {
        foreach (self::MARKETING_CACHE_KEYS as $key) {
            Cache::forget($key);
        }

        $this->clearResponses();
    }

    public function clearResponses(): void
    {
        ResponseCache::clear();
    }
}
