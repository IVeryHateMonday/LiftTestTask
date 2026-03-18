<?php

namespace App\Application\Mapper;

use App\Dto\CreateUserRecordRequest;

class UserRequestMapper
{
    public function fromArray(array $data): CreateUserRecordRequest
    {
        $dto = new CreateUserRecordRequest();

        $dto->firstName = (string) ($data['firstName'] ?? '');
        $dto->lastName = (string) ($data['lastName'] ?? '');
        $dto->phoneNumbers = \is_array($data['phoneNumbers'] ?? null) ? $data['phoneNumbers'] : [];

        return $dto;
    }
}
