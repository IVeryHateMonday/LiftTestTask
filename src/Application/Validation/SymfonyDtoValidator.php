<?php

namespace App\Application\Validation;

use Symfony\Component\Validator\Validator\ValidatorInterface as SymfonyValidatorInterface;

final class SymfonyDtoValidator implements DtoValidatorInterface
{
    public function __construct(
        private readonly SymfonyValidatorInterface $validator,
    ) {
    }

    public function validate(object $dto): void
    {
        $violations = $this->validator->validate($dto);
        if (\count($violations) === 0) {
            return;
        }

        /** @var array<string, list<string>> $errors */
        $errors = [];
        foreach ($violations as $violation) {
            $path = (string) $violation->getPropertyPath();
            $errors[$path] ??= [];
            $errors[$path][] = (string) $violation->getMessage();
        }

        throw new ValidationException($errors);
    }
}


