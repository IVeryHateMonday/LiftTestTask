<?php

namespace App\Tests\Application;

use App\Application\IngestUserRecord;
use App\Application\Validation\DtoValidatorInterface;
use App\Dto\CreateUserRecordRequest;
use App\Message\UserRecordMessage;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;

final class IngestUserRecordTest extends TestCase
{
    public function testItValidatesAndDispatchesMessage(): void
    {
        $validator = $this->createMock(DtoValidatorInterface::class);
        $bus = $this->createMock(MessageBusInterface::class);

        $dto = new CreateUserRecordRequest();
        $dto->firstName = 'John';
        $dto->lastName = 'Doe';
        $dto->phoneNumbers = ['+380971234567'];

        $validator
            ->expects(self::once())
            ->method('validate')
            ->with($dto);

        $bus
            ->expects(self::once())
            ->method('dispatch')
            ->with(self::callback(static function (object $message): bool {
                if (!$message instanceof UserRecordMessage) {
                    return false;
                }

                return $message->requestId === 'req123'
                    && $message->firstName === 'John'
                    && $message->lastName === 'Doe'
                    && $message->phoneNumbers === ['+380971234567']
                    && $message->ip === '8.8.8.8';
            }))
            ->willReturnCallback(static fn (object $message): Envelope => new Envelope($message));

        $useCase = new IngestUserRecord($validator, $bus);
        $useCase->execute($dto, '8.8.8.8', 'req123');
    }
}

