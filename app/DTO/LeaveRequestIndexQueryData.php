<?php

namespace App\DTO;

use Illuminate\Http\Request;

readonly class LeaveRequestIndexQueryData
{
    public function __construct(public int $userId, public ?string $month = null) {}

    public static function fromRequest(Request $request): self
    {
        return new self((int) $request->user()->id, $request->query('month'));
    }
}
