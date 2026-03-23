<?php

namespace App\Entity;

use App\Repository\UserRecordRepository;
use Doctrine\ORM\Mapping as ORM;
use OpenApi\Attributes as OA;

#[ORM\Entity(repositoryClass: UserRecordRepository::class)]
#[OA\Schema(schema: 'UserRecordResponse')]
class UserRecord
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 32, unique: true)]
    #[OA\Property(example: 'f3a1b2c3d4e5f67890aabbccddeeff00')]
    private ?string $requestId = null;

    #[ORM\Column(length: 255)]
    #[OA\Property(example: 'Імʼя')]
    private ?string $firstName = null;

    #[ORM\Column(length: 255)]
    #[OA\Property(example: 'Прізвище')]
    private ?string $lastName = null;

    /** @var list<string> */
    #[ORM\Column(type: 'json')]
    #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['+380971234567', '+380631234567'])]
    private array $phoneNumbers = [];

    #[ORM\Column(length: 100)]
    #[OA\Property(example: '8.8.8.8')]
    private ?string $ip = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[OA\Property(example: 'United States', nullable: true)]
    private ?string $country = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRequestId(): ?string
    {
        return $this->requestId;
    }

    public function setRequestId(string $requestId): static
    {
        $this->requestId = $requestId;

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    /**
     * @return list<string>
     */
    public function getPhoneNumbers(): array
    {
        return $this->phoneNumbers;
    }

    /**
     * @param list<string> $phoneNumbers
     */
    public function setPhoneNumbers(array $phoneNumbers): static
    {
        $this->phoneNumbers = $phoneNumbers;

        return $this;
    }

    public function getIp(): ?string
    {
        return $this->ip;
    }

    public function setIp(string $ip): static
    {
        $this->ip = $ip;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): static
    {
        $this->country = $country;

        return $this;
    }
}
