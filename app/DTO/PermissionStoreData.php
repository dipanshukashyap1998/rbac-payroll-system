<?php

namespace App\DTO;

use App\Http\Requests\PermissionStoreRequest;

readonly class PermissionStoreData
{
    public function __construct(public string $name) {}

    public static function fromRequest(PermissionStoreRequest $request): self
    {
        return new self($request->validated('name'));
    }
}
