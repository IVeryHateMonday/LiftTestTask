<?php

namespace App\Application\Validation;

interface DtoValidatorInterface
{
    /**
     * Validates DTO and throws a domain-level exception on error.
     *
     * @throws ValidationException
     */
    public function validate(object $dto): void;
}


