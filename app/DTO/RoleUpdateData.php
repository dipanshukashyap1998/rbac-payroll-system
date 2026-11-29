<?php

namespace App\DTO;

use App\Http\Requests\RoleUpdateRequest;

readonly class RoleUpdateData
{
    public function __construct(public string $name, public array $permissionIds = []) {}

    public static function fromRequest(RoleUpdateRequest $request): self
    {
        return new self(
            name: $request->validated('name'),
            permissionIds: $request->validated('permission_ids', []),
        );
    }
}
