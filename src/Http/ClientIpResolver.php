<?php

namespace App\Http;

use Symfony\Component\HttpFoundation\Request;

final class ClientIpResolver
{
    public function resolve(Request $request): string
    {
        $ip = $request->getClientIp();

        if (!\is_string($ip) || $ip === '') {
            return '0.0.0.0';
        }

        if (!\in_array($ip, ['127.0.0.1', '::1', '0.0.0.0'], true)) {
            return $ip;
        }

        $xff = $request->headers->get('X-Forwarded-For');
        if (\is_string($xff) && $xff !== '') {
            $firstIp = trim((string) explode(',', $xff)[0]);
            if (\filter_var($firstIp, \FILTER_VALIDATE_IP)) {
                return $firstIp;
            }
        }

        return $ip;
    }
}

