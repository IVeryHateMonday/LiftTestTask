<?php

namespace App\Tests\Application\Validation;

use App\Application\Validation\SymfonyDtoValidator;
use App\Application\Validation\ValidationException;
use App\Dto\CreateUserRecordRequest;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validation;

final class SymfonyDtoValidatorTest extends TestCase
{
    public function testValidatePassesForValidDto(): void
    {
        $validator = Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator();

        $dto = new CreateUserRecordRequest();
        $dto->firstName = 'John';
        $dto->lastName = 'Doe';
        $dto->phoneNumbers = ['+380971234567'];

        $service = new SymfonyDtoValidator($validator);
        $service->validate($dto);
        self::assertSame('John', $dto->firstName);
    }

    public function testValidateThrowsValidationExceptionForInvalidDto(): void
    {
        $validator = Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator();

        $dto = new CreateUserRecordRequest();
        $dto->firstName = '';
        $dto->lastName = '';
        $dto->phoneNumbers = [];

        $service = new SymfonyDtoValidator($validator);

        $this->expectException(ValidationException::class);
        $service->validate($dto);
    }
}

