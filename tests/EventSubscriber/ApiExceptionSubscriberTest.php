<?php

namespace App\Tests\EventSubscriber;

use App\Application\Validation\ValidationException;
use App\EventSubscriber\ApiExceptionSubscriber;
use App\Http\Exception\InvalidJsonPayloadException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;

final class ApiExceptionSubscriberTest extends TestCase
{
    public function testSubscribedEventsContainsKernelException(): void
    {
        $events = ApiExceptionSubscriber::getSubscribedEvents();
        self::assertArrayHasKey('kernel.exception', $events);
    }

    public function testHandlesInvalidJsonPayloadException(): void
    {
        $subscriber = new ApiExceptionSubscriber();
        $event = new ExceptionEvent(
            $this->createStub(HttpKernelInterface::class),
            Request::create('/api/users'),
            HttpKernelInterface::MAIN_REQUEST,
            new InvalidJsonPayloadException('invalid_json')
        );

        $subscriber->onKernelException($event);

        $response = $event->getResponse();
        self::assertInstanceOf(Response::class, $response);
        self::assertSame(400, $response->getStatusCode());
    }

    public function testHandlesValidationException(): void
    {
        $subscriber = new ApiExceptionSubscriber();
        $event = new ExceptionEvent(
            $this->createStub(HttpKernelInterface::class),
            Request::create('/api/users'),
            HttpKernelInterface::MAIN_REQUEST,
            new ValidationException(['firstName' => ['This value should not be blank.']])
        );

        $subscriber->onKernelException($event);

        $response = $event->getResponse();
        self::assertInstanceOf(Response::class, $response);
        self::assertSame(400, $response->getStatusCode());
    }
}

