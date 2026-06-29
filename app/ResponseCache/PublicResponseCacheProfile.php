<?php

namespace App\ResponseCache;

use Illuminate\Http\Request;
use Spatie\ResponseCache\CacheProfiles\CacheProfile;
use Symfony\Component\HttpFoundation\Response;

class PublicResponseCacheProfile implements CacheProfile
{
    public function enabled(Request $request): bool
    {
        return (bool) config('responsecache.enabled', true);
    }

    public function shouldCacheRequest(Request $request): bool
    {
        if (! $request->isMethod('GET') || $request->ajax() || $request->expectsJson()) {
            return false;
        }

        if (auth()->check()) {
            return false;
        }

        $sessionCookie = (string) config('session.cookie');

        if (
            ($sessionCookie !== '' && $request->cookies->has($sessionCookie))
            || $request->cookies->has('XSRF-TOKEN')
        ) {
            return false;
        }

        return ! $request->is(
            'admin',
            'admin/*',
            'pages',
            'pages/*',
            'cart',
            'cart/*',
            'checkout',
            'checkout/*',
            'payment',
            'payment/*',
            'wishlist-page',
            'wishlist-page/*',
            'user-login',
            'user-login/*',
            'login*',
            'logout*'
        );
    }

    public function shouldCacheResponse(Response $response): bool
    {
        if (! $response->isSuccessful()) {
            return false;
        }

        return str_contains((string) $response->headers->get('Content-Type'), 'text/html');
    }

    public function cacheLifetimeInSeconds(Request $request): int
    {
        return (int) config('responsecache.cache.lifetime_in_seconds', 3600);
    }

    public function useCacheNameSuffix(Request $request): string
    {
        return 'public-storefront';
    }
}
