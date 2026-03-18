<?php

namespace App\Service\GeoIp;

use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class IpLocateClient implements GeoIpClientInterface
{
    private const BASE_URL = 'https://www.iplocate.io/api/lookup/';

    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly float $timeoutSeconds = 2.0,
    ) {
    }

    public function getCountryForIp(string $ip): ?string
    {
        try {
            $response = $this->httpClient->request('GET', self::BASE_URL.$ip, [
                'timeout' => $this->timeoutSeconds,
            ]);

            if (200 !== $response->getStatusCode()) {
                return null;
            }

            $data = $response->toArray(false);

            return \is_string($data['country'] ?? null) ? $data['country'] : null;
        } catch (ExceptionInterface|\Throwable) {
            return null;
        }
    }
}


