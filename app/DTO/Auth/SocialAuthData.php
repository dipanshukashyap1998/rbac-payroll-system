<?php

namespace App\DTO\Auth;

use App\Http\Requests\Auth\SocialAuthRequest;

readonly class SocialAuthData
{
    public function __construct(public string $provider) {}

    public static function fromRequest(SocialAuthRequest $request): self
    {
        return new self(provider: (string) $request->route('provider'));
    }
}
