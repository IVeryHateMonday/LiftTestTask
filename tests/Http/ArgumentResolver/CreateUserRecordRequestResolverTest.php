<?php

namespace App\Tests\Http\ArgumentResolver;

use App\Application\Mapper\UserRequestMapper;
use App\Dto\CreateUserRecordRequest;
use App\Http\ArgumentResolver\CreateUserRecordRequestResolver;
use App\Http\Attribute\MapUserRecordPayload;
use App\Http\Exception\InvalidJsonPayloadException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

final class CreateUserRecordRequestResolverTest extends TestCase
{
    public function testResolveMapsPayloadIntoDto(): void
    {
        $resolver = new CreateUserRecordRequestResolver(new UserRequestMapper());
        $request = Request::create('/', 'POST', server: ['CONTENT_TYPE' => 'application/json'], content: json_encode([
            'firstName' => 'John',
            'lastName' => 'Doe',
            'phoneNumbers' => ['+380971234567'],
        ], JSON_THROW_ON_ERROR));

        $argument = new ArgumentMetadata(
            'payload',
            CreateUserRecordRequest::class,
            false,
            false,
            null,
            false,
            [new MapUserRecordPayload()]
        );

        $result = iterator_to_array($resolver->resolve($request, $argument));
        self::assertCount(1, $result);
        self::assertInstanceOf(CreateUserRecordRequest::class, $result[0]);
        self::assertSame('John', $result[0]->firstName);
    }

    public function testResolveThrowsForInvalidJson(): void
    {
        $resolver = new CreateUserRecordRequestResolver(new UserRequestMapper());
        $request = Request::create('/', 'POST', server: ['CONTENT_TYPE' => 'application/json'], content: '{');
        $argument = new ArgumentMetadata(
            'payload',
            CreateUserRecordRequest::class,
            false,
            false,
            null,
            false,
            [new MapUserRecordPayload()]
        );

        $this->expectException(InvalidJsonPayloadException::class);
        iterator_to_array($resolver->resolve($request, $argument));
    }
}

