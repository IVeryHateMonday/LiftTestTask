<?php

namespace App\EventSubscriber;

use App\Application\Validation\ValidationException;
use App\Http\Exception\InvalidJsonPayloadException;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;

final class ApiExceptionSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::EXCEPTION => 'onKernelException',
        ];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        if ($exception instanceof InvalidJsonPayloadException) {
            $event->setResponse(new JsonResponse(['error' => 'invalid_json'], Response::HTTP_BAD_REQUEST));
            return;
        }

        if ($exception instanceof ValidationException) {
            $event->setResponse(new JsonResponse(
                ['error' => 'validation_failed', 'fields' => $exception->errors()],
                Response::HTTP_BAD_REQUEST
            ));
        }
    }
}

