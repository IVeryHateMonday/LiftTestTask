<?php

namespace App\Controller;

use App\Application\IngestUserRecord;
use App\Dto\CreateUserRecordRequest;
use App\Entity\UserRecord;
use App\Http\Attribute\MapUserRecordPayload;
use App\Http\ClientIpResolver;
use App\Repository\UserRecordRepository;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class UserRecordController extends AbstractController
{
    public function __construct(
        private readonly IngestUserRecord $ingestUserRecord,
        private readonly UserRecordRepository $userRecordRepository,
        private readonly ClientIpResolver $clientIpResolver,
    ) {
    }

    #[OA\Post(
        path: '/api/users',
        summary: 'Create user record',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: ['firstName', 'lastName', 'phoneNumbers'],
                properties: [
                    new OA\Property(property: 'firstName', type: 'string', example: 'Імʼя'),
                    new OA\Property(property: 'lastName', type: 'string', example: 'Прізвище'),
                    new OA\Property(
                        property: 'phoneNumbers',
                        type: 'array',
                        items: new OA\Items(type: 'string'),
                        example: ['+380971234567', '+380631234567']
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 202,
                description: 'Accepted for processing',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'accepted'),
                        new OA\Property(property: 'requestId', type: 'string', example: 'f3a1b2c3d4e5f67890aabbccddeeff00'),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Validation or payload error',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'validation_failed'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    #[Route('/api/users', name: 'api_users_create', methods: ['POST'])]
    public function create(
        Request $request,
        #[MapUserRecordPayload] CreateUserRecordRequest $createUserRecordRequest,
    ): JsonResponse
    {
        $ip = $this->clientIpResolver->resolve($request);
        $requestId = bin2hex(random_bytes(16));

        $this->ingestUserRecord->execute($createUserRecordRequest, $ip, $requestId);

        return $this->json(
            ['status' => 'accepted', 'requestId' => $requestId],
            Response::HTTP_ACCEPTED
        );
    }

    #[OA\Get(
        path: '/api/users',
        summary: 'List user records',
        parameters: [
            new OA\Parameter(name: 'sort', in: 'query', description: 'Sort field', schema: new OA\Schema(type: 'string', default: 'lastName', enum: ['lastName'])),
            new OA\Parameter(name: 'order', in: 'query', description: 'Sort direction', schema: new OA\Schema(type: 'string', default: 'asc', enum: ['asc', 'desc'])),
            new OA\Parameter(name: 'page', in: 'query', description: 'Page number', schema: new OA\Schema(type: 'integer', default: 1, minimum: 1)),
            new OA\Parameter(name: 'limit', in: 'query', description: 'Items per page', schema: new OA\Schema(type: 'integer', default: 20, minimum: 1, maximum: 100)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of user records',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        type: 'object',
                        properties: [
                            new OA\Property(property: 'id', type: 'integer', example: 1),
                            new OA\Property(property: 'requestId', type: 'string', example: 'f3a1b2c3d4e5f67890aabbccddeeff00'),
                            new OA\Property(property: 'firstName', type: 'string', example: 'Імʼя'),
                            new OA\Property(property: 'lastName', type: 'string', example: 'Прізвище'),
                            new OA\Property(property: 'phoneNumbers', type: 'array', items: new OA\Items(type: 'string')),
                            new OA\Property(property: 'ip', type: 'string', example: '8.8.8.8'),
                            new OA\Property(property: 'country', type: 'string', nullable: true, example: 'United States'),
                        ]
                    )
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Bad request',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [new OA\Property(property: 'error', type: 'string')]
                )
            ),
        ]
    )]
    #[Route('/api/users', name: 'api_users_list', methods: ['GET'])]
    public function list(
        #[MapQueryParameter] string $sort = 'lastName',
        #[MapQueryParameter] string $order = 'asc',
        #[MapQueryParameter] int $page = 1,
        #[MapQueryParameter] int $limit = 20,
    ): JsonResponse
    {
        $order = strtolower($order);
        $page = max(1, $page);
        $limit = min(100, max(1, $limit));

        if (!\in_array($sort, ['lastName'], true)) {
            return $this->json(['error' => 'invalid_sort'], Response::HTTP_BAD_REQUEST);
        }
        if (!\in_array($order, ['asc', 'desc'], true)) {
            return $this->json(['error' => 'invalid_order'], Response::HTTP_BAD_REQUEST);
        }

        $records = $this->userRecordRepository->findPageSortedBy($sort, $order, $page, $limit);

        $result = array_map(static function (UserRecord $record): array {
            return [
                'id' => $record->getId(),
                'requestId' => $record->getRequestId(),
                'firstName' => $record->getFirstName(),
                'lastName' => $record->getLastName(),
                'phoneNumbers' => $record->getPhoneNumbers(),
                'ip' => $record->getIp(),
                'country' => $record->getCountry(),
            ];
        }, $records);

        return $this->json($result);
    }
}


