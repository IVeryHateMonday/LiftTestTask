<?php

namespace App\Tests\MessageHandler;

use App\Entity\UserRecord;
use App\Message\UserRecordMessage;
use App\MessageHandler\UserRecordMessageHandler;
use App\Service\GeoIp\GeoIpClientInterface;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

final class UserRecordMessageHandlerTest extends TestCase
{
    public function testItPersistsEntityWithGeoCountry(): void
    {
        $geo = $this->createMock(GeoIpClientInterface::class);
        $geo->expects(self::once())
            ->method('getCountryForIp')
            ->with('8.8.8.8')
            ->willReturn('United States');

        $captured = null;
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::once())
            ->method('persist')
            ->with(self::callback(static function (object $entity) use (&$captured): bool {
                if (!$entity instanceof UserRecord) {
                    return false;
                }
                $captured = $entity;
                return true;
            }));
        $em->expects(self::once())->method('flush');

        $handler = new UserRecordMessageHandler($em, $geo);
        $handler(new UserRecordMessage(
            requestId: 'abc123',
            firstName: 'Імʼя',
            lastName: 'Прізвище',
            phoneNumbers: ['+380971234567', '+380631234567'],
            ip: '8.8.8.8',
        ));

        self::assertInstanceOf(UserRecord::class, $captured);
        self::assertSame('abc123', $captured->getRequestId());
        self::assertSame('Імʼя', $captured->getFirstName());
        self::assertSame('Прізвище', $captured->getLastName());
        self::assertSame(['+380971234567', '+380631234567'], $captured->getPhoneNumbers());
        self::assertSame('8.8.8.8', $captured->getIp());
        self::assertSame('United States', $captured->getCountry());
    }
}

