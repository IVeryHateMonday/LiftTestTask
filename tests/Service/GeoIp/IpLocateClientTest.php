<?php

namespace App\Tests\Service\GeoIp;

use App\Service\GeoIp\IpLocateClient;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class IpLocateClientTest extends TestCase
{
    public function testReturnsCountryWhenApiRespondsSuccessfully(): void
    {
        $client = new MockHttpClient([
            new MockResponse('{"country":"United States"}', ['http_code' => 200]),
        ]);

        $service = new IpLocateClient($client);
        self::assertSame('United States', $service->getCountryForIp('8.8.8.8'));
    }

    public function testReturnsNullWhenApiFails(): void
    {
        $client = new MockHttpClient([
            new MockResponse('{"error":"boom"}', ['http_code' => 500]),
        ]);

        $service = new IpLocateClient($client);
        self::assertNull($service->getCountryForIp('8.8.8.8'));
    }
}

