<?php

namespace App\Application;

use App\Dto\CreateUserRecordRequest;
use App\Application\Validation\DtoValidatorInterface;
use App\Message\UserRecordMessage;
use Symfony\Component\Messenger\MessageBusInterface;

class IngestUserRecord
{
    public function __construct(
        private readonly DtoValidatorInterface $validator,
        private readonly MessageBusInterface $bus,
    ){}

    public function execute(CreateUserRecordRequest $dto, string $ip, string $requestId): void
    {
        $this->validator->validate($dto);

        $message = new UserRecordMessage(
            requestId: $requestId,
            firstName: $dto->firstName,
            lastName: $dto->lastName,
            phoneNumbers: $dto->phoneNumbers,
            ip: $ip,
        );

        $this->bus->dispatch($message);
    }
}
