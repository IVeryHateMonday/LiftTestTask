<?php

namespace App\Tests\Message;

use App\Message\UserRecordMessage;
use PHPUnit\Framework\TestCase;

final class UserRecordMessageTest extends TestCase
{
    public function testMessageStoresAllFields(): void
    {
        $message = new UserRecordMessage(
            requestId: 'req123',
            firstName: 'John',
            lastName: 'Doe',
            phoneNumbers: ['+380971234567'],
            ip: '8.8.8.8'
        );

        self::assertSame('req123', $message->requestId);
        self::assertSame('John', $message->firstName);
        self::assertSame('Doe', $message->lastName);
        self::assertSame(['+380971234567'], $message->phoneNumbers);
        self::assertSame('8.8.8.8', $message->ip);
    }
}

