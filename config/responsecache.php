<?php

use App\ResponseCache\PublicResponseCacheProfile;
use Spatie\ResponseCache\Hasher\DefaultHasher;
use Spatie\ResponseCache\Replacers\CsrfTokenReplacer;
use Spatie\ResponseCache\Serializers\JsonSerializer;

return [
    'enabled' => env('RESPONSE_CACHE_ENABLED', true),

    'cache' => [
        'store' => env('RESPONSE_CACHE_DRIVER', 'file'),
        'lifetime_in_seconds' => (int) env('RESPONSE_CACHE_LIFETIME', 3600),
        'tag' => env('RESPONSE_CACHE_TAG', ''),
    ],

    'bypass' => [
        'header_name' => env('CACHE_BYPASS_HEADER_NAME'),
        'header_value' => env('CACHE_BYPASS_HEADER_VALUE'),
    ],

    'debug' => [
        'enabled' => env('APP_DEBUG', false),
        'cache_time_header_name' => env('RESPONSE_CACHE_HEADER_NAME', 'X-Cache-Time'),
        'cache_status_header_name' => env('RESPONSE_CACHE_STATUS_HEADER_NAME', 'X-Cache-Status'),
        'cache_age_header_name' => env('RESPONSE_CACHE_AGE_HEADER_NAME', 'X-Cache-Age'),
        'cache_key_header_name' => env('RESPONSE_CACHE_KEY_HEADER_NAME', 'X-Cache-Key'),
    ],

    'ignored_query_parameters' => [
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
        'gclid',
        'fbclid',
    ],

    'cache_profile' => PublicResponseCacheProfile::class,

    'hasher' => DefaultHasher::class,

    'serializer' => JsonSerializer::class,

    'replacers' => [
        CsrfTokenReplacer::class,
    ],
];
