<?php

namespace App\Support;

class DeviceInfo
{
    /**
     * Build a short, readable label such as "Chrome on Windows" from a user agent.
     */
    public static function describe(?string $userAgent): string
    {
        if (! filled($userAgent)) {
            return 'Unknown device';
        }

        $ua = $userAgent;

        $client = match (true) {
            str_contains($ua, 'curl/') => 'curl',
            str_contains($ua, 'PostmanRuntime') => 'Postman',
            str_contains($ua, 'python-requests') || str_contains($ua, 'Python-urllib') => 'Python script',
            str_contains($ua, 'Go-http-client') => 'Go client',
            str_contains($ua, 'HeadlessChrome') => 'Headless Chrome',
            str_contains($ua, 'Edg/') => 'Edge',
            str_contains($ua, 'OPR/') || str_contains($ua, 'Opera') => 'Opera',
            str_contains($ua, 'Chrome/') => 'Chrome',
            str_contains($ua, 'Firefox/') => 'Firefox',
            str_contains($ua, 'Safari/') => 'Safari',
            (bool) preg_match('/bot|crawler|spider|scraper/i', $ua) => 'Bot / crawler',
            default => 'Unknown client',
        };

        $platform = match (true) {
            str_contains($ua, 'Windows NT 10') => 'Windows 10/11',
            str_contains($ua, 'Windows NT') => 'Windows',
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') => 'iOS',
            str_contains($ua, 'Mac OS X') => 'macOS',
            str_contains($ua, 'CrOS') => 'ChromeOS',
            str_contains($ua, 'Linux') => 'Linux',
            default => 'Unknown OS',
        };

        return $client.' on '.$platform;
    }
}
