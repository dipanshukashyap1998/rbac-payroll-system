<?php

namespace App\DTO;

use App\Http\Requests\RoleMatrixRequest;

readonly class RoleMatrixData
{
    public function __construct(public array $permissions = []) {}

    public static function fromRequest(RoleMatrixRequest $request): self
    {
        return new self($request->validated('permissions', []));
    }
}
