<?php

namespace App\Http\ArgumentResolver;

use App\Application\Mapper\UserRequestMapper;
use App\Dto\CreateUserRecordRequest;
use App\Http\Attribute\MapUserRecordPayload;
use App\Http\Exception\InvalidJsonPayloadException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

final class CreateUserRecordRequestResolver implements ValueResolverInterface
{
    public function __construct(
        private readonly UserRequestMapper $mapper,
    ) {
    }

    /**
     * @return iterable<CreateUserRecordRequest>
     */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        if ($argument->getType() !== CreateUserRecordRequest::class) {
            return [];
        }

        $attributes = $argument->getAttributes(MapUserRecordPayload::class, ArgumentMetadata::IS_INSTANCEOF);
        if ($attributes === []) {
            return [];
        }

        $data = json_decode((string) $request->getContent(), true);
        if (!\is_array($data)) {
            throw new InvalidJsonPayloadException('invalid_json');
        }

        return [$this->mapper->fromArray($data)];
    }
}

