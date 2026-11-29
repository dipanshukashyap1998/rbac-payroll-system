<?php

namespace App\DTO\Auth;

use App\Models\User;

readonly class SocialLoginResultData
{
    public function __construct(
        public ?User $user = null,
        public ?string $error = null,
    ) {}

    public static function success(User $user): self
    {
        return new self(user: $user);
    }

    public static function failure(string $error): self
    {
        return new self(error: $error);
    }

    public function successful(): bool
    {
        return $this->user !== null;
    }
}
