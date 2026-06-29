<?php

namespace App\Providers;

use App\Services\StorefrontCacheService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class PerformanceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(StorefrontCacheService::class);
    }

    public function boot(StorefrontCacheService $storefront): void
    {
        DB::listen(function ($query) {
            if ($query->time <= 100) {
                return;
            }

            Log::warning('Slow query detected', [
                'sql' => $query->sql,
                'bindings' => $query->bindings,
                'time_ms' => $query->time,
                'path' => request()->path(),
            ]);
        });

        View::composer([
            'front_end.layouts.master',
            'front_end.layouts.header',
            'front_end.layouts.footer',
            'front_end.layouts.mobile',
        ], function ($view) use ($storefront) {
            $view->with([
                'storefrontSettings' => $storefront->settings(),
                'storefrontMeta' => $storefront->metaTag(),
                'storefrontQuickContact' => $storefront->quickContact(),
                'storefrontMenuTree' => $storefront->menuTree(),
                'storefrontCategoryTree' => $storefront->categoryTree(),
                'storefrontCategoryOptions' => $storefront->categoryOptions(),
                'storefrontFooterFeeds' => $storefront->footerFeeds(),
                'storefrontFooterPartners' => $storefront->footerPartners(),
                'storefrontCartCount' => $storefront->cartCount(),
                'storefrontWishlistCount' => $storefront->wishlistCount(),
            ]);
        });

        View::composer('front_end.layouts.sidebar', function ($view) use ($storefront) {
            $view->with([
                'storefrontPriceRange' => $storefront->productPriceRange(),
                'storefrontProductSideBanners' => $storefront->sideProductBanners(),
            ]);
        });

        View::composer('front_end.pages.product', function ($view) use ($storefront) {
            $view->with([
                'storefrontProductMainBanners' => $storefront->productMainBanners(),
                'storefrontPriceRange' => $storefront->productPriceRange(),
            ]);
        });
    }
}
