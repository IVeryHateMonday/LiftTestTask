<?php

namespace App\Controller;

use App\Application\IngestUserRecord;
use App\Application\Mapper\UserRequestMapper;
use App\Application\Validation\ValidationException;
use App\Entity\UserRecord;
use App\Http\ClientIpResolver;
use App\Repository\UserRecordRepository;
use Nelmio\ApiDocBundle\Annotation\Model;
use OpenApi\Annotations as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserRecordController extends AbstractController
{
    public function __construct(
        private readonly UserRequestMapper $mapper,
        private readonly IngestUserRecord $ingestUserRecord,
        private readonly UserRecordRepository $userRecordRepository,
        private readonly ClientIpResolver $clientIpResolver,
    ) {
    }

    /**
     * Create a new user record (async).
     *
     * @OA\Post(
     *     path="/api/users",
     *     summary="Create user record",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             required={"firstName","lastName","phoneNumbers"},
     *             @OA\Property(property="firstName", type="string", example="Імʼя"),
     *             @OA\Property(property="lastName", type="string", example="Прізвище"),
     *             @OA\Property(
     *                 property="phoneNumbers",
     *                 type="array",
     *                 @OA\Items(type="string"),
     *                 example={"+380971234567","+380631234567"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=202,
     *         description="Accepted for processing",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="accepted"),
     *             @OA\Property(property="requestId", type="string", example="f3a1b2c3d4e5f67890aabbccddeeff00")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="error", type="string", example="validation_failed"),
     *             @OA\Property(property="fields", type="object", example={"firstName":{"This value should not be blank."}})
     *         )
     *     )
     * )
     */
    #[Route('/api/users', name: 'api_users_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode((string) $request->getContent(), true);
        if (!\is_array($data)) {
            return $this->json(['error' => 'invalid_json'], Response::HTTP_BAD_REQUEST);
        }

        $dto = $this->mapper->fromArray($data);
        $ip = $this->clientIpResolver->resolve($request);
        $requestId = bin2hex(random_bytes(16));

        try {
            $this->ingestUserRecord->execute($dto, $ip, $requestId);
        } catch (ValidationException $e) {
            return $this->json(
                ['error' => 'validation_failed', 'fields' => $e->errors()],
                Response::HTTP_BAD_REQUEST
            );
        }

        return $this->json(
            ['status' => 'accepted', 'requestId' => $requestId],
            Response::HTTP_ACCEPTED
        );
    }

    /**
     * List stored user records.
     *
     * @OA\Get(
     *     path="/api/users",
     *     summary="List user records",
     *     @OA\Parameter(
     *         name="sort",
     *         in="query",
     *         description="Sort field (whitelist). Default: lastName",
     *         @OA\Schema(type="string", default="lastName", enum={"lastName"})
     *     ),
     *     @OA\Parameter(
     *         name="order",
     *         in="query",
     *         description="Sort direction. Default: asc",
     *         @OA\Schema(type="string", default="asc", enum={"asc","desc"})
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number (1-based). Default: 1",
     *         @OA\Schema(type="integer", default=1, minimum=1)
     *     ),
     *     @OA\Parameter(
     *         name="limit",
     *         in="query",
     *         description="Items per page. Default: 20, max: 100",
     *         @OA\Schema(type="integer", default=20, minimum=1, maximum=100)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of user records",
     *         @OA\JsonContent(type="array", @OA\Items(ref=@Model(type=UserRecord::class)))
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad request",
     *         @OA\JsonContent(type="object", @OA\Property(property="error", type="string"))
     *     )
     * )
     */
    #[Route('/api/users', name: 'api_users_list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $sort = (string) $request->query->get('sort', 'lastName');
        $order = strtolower((string) $request->query->get('order', 'asc'));
        $page = max(1, (int) $request->query->get('page', 1));
        $limit = (int) $request->query->get('limit', 20);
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


