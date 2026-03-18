<?php

namespace App\Service\GeoIp;

interface GeoIpClientInterface
{
    public function getCountryForIp(string $ip): ?string;
}


