<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AddLazyLoadingToImages
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return $response;
        }

        $content = $response->getContent();

        if (! is_string($content) || ! str_contains($content, '<img')) {
            return $response;
        }

        $content = preg_replace_callback('/<img\b[^>]*>/i', function (array $matches) {
            $imageTag = $matches[0];

            if (str_contains(strtolower($imageTag), ' loading=')) {
                return $imageTag;
            }

            return preg_replace('/<img\b/i', '<img loading="lazy" decoding="async"', $imageTag, 1);
        }, $content);

        $response->setContent($content);

        return $response;
    }
}
