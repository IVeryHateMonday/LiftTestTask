<?php

namespace App\Tests\Controller;

use App\Application\IngestUserRecord;
use App\Application\Validation\ValidationException;
use App\Entity\UserRecord;
use App\Repository\UserRecordRepository;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class UserRecordControllerTest extends WebTestCase
{
    public function testCreateRejectsInvalidJson(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api/users', server: ['CONTENT_TYPE' => 'application/json'], content: '{');

        self::assertSame(400, $client->getResponse()->getStatusCode());
        self::assertSame(['error' => 'invalid_json'], json_decode((string) $client->getResponse()->getContent(), true));
    }

    public function testCreateReturnsValidationError(): void
    {
        $client = static::createClient();

        /** @var IngestUserRecord&MockObject $ingest */
        $ingest = $this->createMock(IngestUserRecord::class);
        $ingest->expects(self::once())
            ->method('execute')
            ->willThrowException(new ValidationException(['firstName' => ['This value should not be blank.']]));
        static::getContainer()->set(IngestUserRecord::class, $ingest);

        $client->request(
            'POST',
            '/api/users',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: json_encode(['firstName' => '', 'lastName' => 'Doe', 'phoneNumbers' => ['+380971234567']], JSON_THROW_ON_ERROR)
        );

        self::assertSame(400, $client->getResponse()->getStatusCode());
        $body = json_decode((string) $client->getResponse()->getContent(), true);
        self::assertSame('validation_failed', $body['error'] ?? null);
        self::assertArrayHasKey('fields', $body);
    }

    public function testCreateAcceptsAndReturnsRequestId(): void
    {
        $client = static::createClient();

        /** @var IngestUserRecord&MockObject $ingest */
        $ingest = $this->createMock(IngestUserRecord::class);
        $ingest->expects(self::once())->method('execute');
        static::getContainer()->set(IngestUserRecord::class, $ingest);

        $client->request(
            'POST',
            '/api/users',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: json_encode(['firstName' => 'John', 'lastName' => 'Doe', 'phoneNumbers' => ['+380971234567']], JSON_THROW_ON_ERROR)
        );

        self::assertSame(202, $client->getResponse()->getStatusCode());
        $body = json_decode((string) $client->getResponse()->getContent(), true);
        self::assertSame('accepted', $body['status'] ?? null);
        self::assertMatchesRegularExpression('/^[a-f0-9]{32}$/', (string) ($body['requestId'] ?? ''));
    }

    public function testListUsesRepositoryAndReturnsJsonArray(): void
    {
        $client = static::createClient();

        $r1 = (new UserRecord())
            ->setRequestId('r1')
            ->setFirstName('A')
            ->setLastName('B')
            ->setPhoneNumbers(['+1'])
            ->setIp('1.1.1.1')
            ->setCountry('UA');

        /** @var UserRecordRepository&MockObject $repo */
        $repo = $this->createMock(UserRecordRepository::class);
        $repo->expects(self::once())
            ->method('findPageSortedBy')
            ->with('lastName', 'asc', 1, 20)
            ->willReturn([$r1]);

        static::getContainer()->set(UserRecordRepository::class, $repo);

        $client->request('GET', '/api/users');

        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = json_decode((string) $client->getResponse()->getContent(), true);
        self::assertIsArray($body);
        self::assertCount(1, $body);
        self::assertSame('r1', $body[0]['requestId'] ?? null);
        self::assertSame('UA', $body[0]['country'] ?? null);
    }
}

