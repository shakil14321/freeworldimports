<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class VisitorTrackingService
{
    private ?bool $visitorsTableExists = null;
    private ?bool $supportsDailyTracking = null;

    public function track(Request $request): void
    {
        try {
            if (app()->runningInConsole() || ! $this->visitorsTableExists()) {
                return;
            }

            $ip = $this->realVisitorIp($request);

            if (! $ip) {
                return;
            }

            if ($this->supportsDailyTracking()) {
                $this->trackDailyVisitor($ip);
                return;
            }

            $this->trackLegacyVisitor($ip);
        } catch (\Throwable $exception) {
            Log::debug('Visitor tracking failed', [
                'ip' => $request->ip(),
                'message' => $exception->getMessage(),
            ]);
        }
    }

    private function realVisitorIp(Request $request): ?string
    {
        $ip = $request->header('CF-Connecting-IP')
            ?: $request->header('X-Real-IP')
            ?: $request->header('X-Forwarded-For')
            ?: $request->ip();

        if (! is_string($ip) || trim($ip) === '') {
            return null;
        }

        if (str_contains($ip, ',')) {
            $ip = trim(explode(',', $ip)[0]);
        }

        $ip = trim($ip);

        if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return null;
        }

        return $ip;
    }

    private function trackDailyVisitor(string $ip): void
    {
        $visitDate = now()->toDateString();
        $throttleKey = 'visitor-tracked:' . $visitDate . ':' . sha1($ip);

        if (! Cache::add($throttleKey, true, now()->addHours(6))) {
            return;
        }

        $data = $this->visitorLocation($ip);
        $payload = $this->basePayload($ip, $data);
        $timestamp = now();

        DB::table('visitors')->updateOrInsert(
            [
                'ip' => $ip,
                'visited_on' => $visitDate,
            ],
            fn (bool $exists) => $exists
                ? array_merge($payload, ['updated_at' => $timestamp])
                : array_merge($payload, [
                    'visited_on' => $visitDate,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ])
        );
    }

    private function trackLegacyVisitor(string $ip): void
    {
        $throttleKey = 'visitor-tracked:legacy:' . sha1($ip);

        if (! Cache::add($throttleKey, true, now()->addHours(6))) {
            return;
        }

        if (DB::table('visitors')->where('ip', $ip)->exists()) {
            return;
        }

        $timestamp = now();

        DB::table('visitors')->insert(array_merge(
            $this->basePayload($ip, $this->visitorLocation($ip)),
            [
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]
        ));
    }

    private function visitorLocation(string $ip): array
    {
        $existingLocation = $this->storedVisitorLocation($ip);

        if ($this->hasLocationData($existingLocation)) {
            return $existingLocation;
        }

        return $this->resolveVisitorLocation($ip);
    }

    private function storedVisitorLocation(string $ip): array
    {
        $record = DB::table('visitors')
            ->where('ip', $ip)
            ->latest('id')
            ->first($this->locationColumns());

        return $record ? (array) $record : [];
    }

    private function resolveVisitorLocation(string $ip): array
    {
        try {
            if (function_exists('geoip')) {
                return (array) geoip()->getLocation($ip);
            }
        } catch (\Throwable $exception) {
            Log::debug('GeoIP lookup failed', [
                'ip' => $ip,
                'message' => $exception->getMessage(),
            ]);
        }

        return [];
    }

    private function hasLocationData(array $data): bool
    {
        $isoCode = strtolower(trim((string) ($data['iso_code'] ?? '')));
        $country = strtolower(trim((string) ($data['country'] ?? '')));

        return $isoCode !== ''
            && $isoCode !== 'unknown'
            && $country !== ''
            && $country !== 'unknown';
    }

    private function basePayload(string $ip, array $data): array
    {
        return [
            'ip' => $ip,
            'iso_code' => $this->normalizeIsoCode($data['iso_code'] ?? null),
            'country' => $data['country'] ?? null,
            'city' => $data['city'] ?? null,
            'state' => $data['state'] ?? null,
            'state_name' => $data['state_name'] ?? null,
            'postal_code' => $data['postal_code'] ?? null,
            'lat' => $data['lat'] ?? null,
            'lon' => $data['lon'] ?? null,
            'timezone' => $data['timezone'] ?? null,
            'continent' => $data['continent'] ?? null,
            'currency' => $data['currency'] ?? null,
            'default' => $data['default'] ?? null,
            'cached' => $data['cached'] ?? null,
        ];
    }

    private function normalizeIsoCode(?string $isoCode): ?string
    {
        $isoCode = is_string($isoCode) ? trim($isoCode) : null;

        return $isoCode !== '' ? strtolower($isoCode) : null;
    }

    private function visitorsTableExists(): bool
    {
        return $this->visitorsTableExists ??= Schema::hasTable('visitors');
    }

    private function supportsDailyTracking(): bool
    {
        return $this->supportsDailyTracking ??= Schema::hasColumn('visitors', 'visited_on');
    }

    private function locationColumns(): array
    {
        return [
            'iso_code',
            'country',
            'city',
            'state',
            'state_name',
            'postal_code',
            'lat',
            'lon',
            'timezone',
            'continent',
            'currency',
            'default',
            'cached',
        ];
    }
}