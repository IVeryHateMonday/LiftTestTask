<?php

namespace App\MessageHandler;

use App\Entity\UserRecord;
use App\Message\UserRecordMessage;
use App\Service\GeoIp\GeoIpClientInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class UserRecordMessageHandler
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly GeoIpClientInterface $geoIpClient,
    ) {
    }

    public function __invoke(UserRecordMessage $message): void
    {
        $country = $this->geoIpClient->getCountryForIp($message->ip);

        $entity = (new UserRecord())
            ->setRequestId($message->requestId)
            ->setFirstName($message->firstName)
            ->setLastName($message->lastName)
            ->setPhoneNumbers($message->phoneNumbers)
            ->setIp($message->ip)
            ->setCountry($country);

        $this->entityManager->persist($entity);
        $this->entityManager->flush();
    }
}


