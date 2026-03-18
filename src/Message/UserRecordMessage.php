<?php

namespace App\Message;

class UserRecordMessage
{
    /**
     * @param list<string> $phoneNumbers
     */
    public function __construct(
        public readonly string $requestId,
        public readonly string $firstName,
        public readonly string $lastName,
        public readonly array $phoneNumbers,
        public readonly string $ip,
    ) {
    }

}
