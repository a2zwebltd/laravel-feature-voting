<?php

namespace A2ZWeb\FeatureVoting\Exceptions;

use RuntimeException;

class AlreadyVotedException extends RuntimeException
{
    public static function forUser(int|string $userId, int|string $requestId): self
    {
        return new self("User {$userId} has already voted on feature request {$requestId}.");
    }
}
