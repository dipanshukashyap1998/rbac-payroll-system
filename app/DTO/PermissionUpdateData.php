<?php

namespace App\DTO;

use App\Http\Requests\PermissionUpdateRequest;

readonly class PermissionUpdateData
{
    public function __construct(public string $name) {}

    public static function fromRequest(PermissionUpdateRequest $request): self
    {
        return new self($request->validated('name'));
    }
}
