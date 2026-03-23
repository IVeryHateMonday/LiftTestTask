<?php

namespace App\Tests\Application\Validation;

use App\Application\Validation\ValidationException;
use PHPUnit\Framework\TestCase;

final class ValidationExceptionTest extends TestCase
{
    public function testStoresErrorsPayload(): void
    {
        $errors = ['firstName' => ['This value should not be blank.']];
        $exception = new ValidationException($errors, 'Validation failed.');

        self::assertSame('Validation failed.', $exception->getMessage());
        self::assertSame($errors, $exception->errors());
    }
}

