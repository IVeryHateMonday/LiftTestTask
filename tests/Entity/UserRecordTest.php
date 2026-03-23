<?php

namespace App\Tests\Entity;

use App\Entity\UserRecord;
use PHPUnit\Framework\TestCase;

final class UserRecordTest extends TestCase
{
    public function testGettersAndSetters(): void
    {
        $entity = (new UserRecord())
            ->setRequestId('req123')
            ->setFirstName('John')
            ->setLastName('Doe')
            ->setPhoneNumbers(['+380971234567'])
            ->setIp('8.8.8.8')
            ->setCountry('United States');

        self::assertSame('req123', $entity->getRequestId());
        self::assertSame('John', $entity->getFirstName());
        self::assertSame('Doe', $entity->getLastName());
        self::assertSame(['+380971234567'], $entity->getPhoneNumbers());
        self::assertSame('8.8.8.8', $entity->getIp());
        self::assertSame('United States', $entity->getCountry());
        self::assertNull($entity->getId());
    }
}

