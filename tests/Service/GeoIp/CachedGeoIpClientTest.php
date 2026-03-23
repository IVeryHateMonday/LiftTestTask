<?php

namespace App\Tests\Service\GeoIp;

use App\Service\GeoIp\CachedGeoIpClient;
use App\Service\GeoIp\GeoIpClientInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

final class CachedGeoIpClientTest extends TestCase
{
    public function testReturnsCachedValueAndCallsInnerOnlyOnce(): void
    {
        $innerCalls = 0;
        $inner = new class($innerCalls) implements GeoIpClientInterface {
            public function __construct(private int &$innerCalls)
            {
            }

            public function getCountryForIp(string $ip): ?string
            {
                $this->innerCalls++;
                return $ip === 'none' ? null : 'Ukraine';
            }
        };

        $cache = new class implements CacheInterface {
            /** @var array<string, mixed> */
            private array $storage = [];

            /**
             * @param array<string, mixed>|null $metadata
             */
            public function get(string $key, callable $callback, ?float $beta = null, ?array &$metadata = null): mixed
            {
                if (!array_key_exists($key, $this->storage)) {
                    $item = new class implements ItemInterface {
                        public function getKey(): string { return 'k'; }
                        public function get(): mixed { return null; }
                        public function isHit(): bool { return false; }
                        public function set(mixed $value): static { return $this; }
                        public function expiresAt(?\DateTimeInterface $expiration): static { return $this; }
                        public function expiresAfter(int|\DateInterval|null $time): static { return $this; }
                        public function tag(string|iterable $tags): static { return $this; }
                        /** @return array<string, mixed> */
                        public function getMetadata(): array { return []; }
                    };
                    $this->storage[$key] = $callback($item, false);
                }

                return $this->storage[$key];
            }

            public function delete(string $key): bool
            {
                unset($this->storage[$key]);
                return true;
            }
        };

        $client = new CachedGeoIpClient($inner, $cache, 10);
        self::assertSame('Ukraine', $client->getCountryForIp('8.8.8.8'));
        self::assertSame('Ukraine', $client->getCountryForIp('8.8.8.8'));
        self::assertSame(1, $innerCalls);
    }
}

