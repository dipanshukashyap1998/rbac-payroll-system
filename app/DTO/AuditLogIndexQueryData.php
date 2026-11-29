<?php

namespace App\DTO;

use Illuminate\Http\Request;

readonly class AuditLogIndexQueryData
{
    public function __construct(public int $userId) {}

    public static function fromRequest(Request $request): self
    {
        return new self((int) $request->user()->id);
    }
}
