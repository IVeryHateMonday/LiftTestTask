<?php

namespace App\Tests\Smoke;

use App\Http\Attribute\MapUserRecordPayload;
use App\Http\Exception\InvalidJsonPayloadException;
use App\Kernel;
use PHPUnit\Framework\TestCase;

final class CoreClassesSmokeTest extends TestCase
{
    public function testKernelCanBeInstantiated(): void
    {
        $kernel = new Kernel('test', true);
        self::assertSame('test', $kernel->getEnvironment());
    }

    public function testAttributeAndExceptionClassesExist(): void
    {
        $reflection = new \ReflectionClass(MapUserRecordPayload::class);
        self::assertTrue($reflection->isFinal());

        $exception = new InvalidJsonPayloadException('invalid_json');
        self::assertSame('invalid_json', $exception->getMessage());
    }
}

