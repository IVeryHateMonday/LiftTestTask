<?php

namespace App\Application\Mapper;

use App\Dto\CreateUserRecordRequest;

class UserRequestMapper
{
    /**
     * @param array<string, mixed> $data
     */
    public function fromArray(array $data): CreateUserRecordRequest
    {
        $dto = new CreateUserRecordRequest();

        $dto->firstName = (string) ($data['firstName'] ?? '');
        $dto->lastName = (string) ($data['lastName'] ?? '');
        $phoneNumbers = \is_array($data['phoneNumbers'] ?? null) ? $data['phoneNumbers'] : [];
        $dto->phoneNumbers = array_values(array_filter($phoneNumbers, static fn (mixed $item): bool => \is_string($item)));

        return $dto;
    }
}
