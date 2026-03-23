<?php

namespace App\Tests\Application\Mapper;

use App\Application\Mapper\UserRequestMapper;
use PHPUnit\Framework\TestCase;

final class UserRequestMapperTest extends TestCase
{
    public function testFromArrayMapsFieldsAndFiltersNonStringPhones(): void
    {
        $mapper = new UserRequestMapper();

        $dto = $mapper->fromArray([
            'firstName' => 'John',
            'lastName' => 'Doe',
            'phoneNumbers' => ['+380971234567', 123, null, '+380631234567'],
        ]);

        self::assertSame('John', $dto->firstName);
        self::assertSame('Doe', $dto->lastName);
        self::assertSame(['+380971234567', '+380631234567'], $dto->phoneNumbers);
    }

    public function testFromArrayUsesDefaultsWhenPayloadMissingFields(): void
    {
        $mapper = new UserRequestMapper();
        $dto = $mapper->fromArray([]);

        self::assertSame('', $dto->firstName);
        self::assertSame('', $dto->lastName);
        self::assertSame([], $dto->phoneNumbers);
    }
}

