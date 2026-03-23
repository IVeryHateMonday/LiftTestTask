<?php

namespace App\Tests\Http;

use App\Http\ClientIpResolver;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

final class ClientIpResolverTest extends TestCase
{
    public function testResolvesForwardedIpForLocalProxy(): void
    {
        $request = Request::create('/');
        $request->server->set('REMOTE_ADDR', '127.0.0.1');
        $request->headers->set('X-Forwarded-For', '8.8.8.8, 127.0.0.1');

        $resolver = new ClientIpResolver();
        self::assertSame('8.8.8.8', $resolver->resolve($request));
    }

    public function testReturnsFallbackWhenIpIsMissing(): void
    {
        $request = Request::create('/');
        $request->server->remove('REMOTE_ADDR');

        $resolver = new ClientIpResolver();
        self::assertSame('0.0.0.0', $resolver->resolve($request));
    }
}

