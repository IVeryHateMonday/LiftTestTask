<?php

namespace App\Service\GeoIp;

use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

final class CachedGeoIpClient implements GeoIpClientInterface
{
    public function __construct(
        private readonly GeoIpClientInterface $inner,
        private readonly CacheInterface $cache,
        private readonly int $ttlSeconds = 3600,
    ) {
    }

    public function getCountryForIp(string $ip): ?string
    {
        $key = 'geoip_country_'.hash('sha256', $ip);

        $country = $this->cache->get($key, function (ItemInterface $item) use ($ip): ?string {
            $item->expiresAfter($this->ttlSeconds);
            return $this->inner->getCountryForIp($ip);
        });

        return $country;
    }
}


