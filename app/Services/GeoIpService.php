<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class GeoIpService
{
    /**
     * Look up the country, region, city and ISP for an IP address.
     * Results are cached so repeat attackers do not trigger repeat lookups.
     *
     * @return array{country: ?string, region: ?string, city: ?string, isp: ?string}
     */
    public function lookup(?string $ip, ?Request $request = null): array
    {
        $empty = ['country' => null, 'region' => null, 'city' => null, 'isp' => null];

        if (! filled($ip) || filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return $empty;
        }

        if (! self::isPublic($ip)) {
            return ['country' => 'Local network', 'region' => null, 'city' => null, 'isp' => null];
        }

        $cached = Cache::get('geo:'.$ip);
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $response = Http::timeout(2)
                ->connectTimeout(1)
                ->get("http://ip-api.com/json/{$ip}", ['fields' => 'status,country,regionName,city,isp']);

            if ($response->ok() && $response->json('status') === 'success') {
                $data = [
                    'country' => $response->json('country'),
                    'region' => $response->json('regionName'),
                    'city' => $response->json('city'),
                    'isp' => $response->json('isp'),
                ];

                Cache::put('geo:'.$ip, $data, 86400);

                return $data;
            }
        } catch (Throwable) {
            // Fall through to the header based fallback below.
        }

        $fallback = [
            'country' => $request?->header('CF-IPCountry'),
            'region' => null,
            'city' => null,
            'isp' => null,
        ];

        Cache::put('geo:'.$ip, $fallback, 300);

        return $fallback;
    }

    public static function isPublic(string $ip): bool
    {
        return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
    }
}
