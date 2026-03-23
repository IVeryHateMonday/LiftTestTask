<?php

namespace App\Dto;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

#[OA\Schema(
    schema: 'CreateUserRecordRequest',
    required: ['firstName', 'lastName', 'phoneNumbers']
)]
class CreateUserRecordRequest
{
    #[Assert\NotBlank]
    #[OA\Property(example: 'Імʼя')]
    public string $firstName;

    #[Assert\NotBlank]
    #[OA\Property(example: 'Прізвище')]
    public string $lastName;

    /** @var list<string> */
    #[Assert\NotBlank]
    #[Assert\Type('array')]
    #[Assert\Count(min: 1)]
    #[Assert\All([
        new Assert\Type('string'),
        new Assert\NotBlank(),
    ])]
    #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['+380971234567', '+380631234567'])]
    public array $phoneNumbers = [];

}
