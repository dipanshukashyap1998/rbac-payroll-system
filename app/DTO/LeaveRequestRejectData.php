<?php

namespace App\DTO;

use App\Http\Requests\RejectLeaveRequest;

readonly class LeaveRequestRejectData
{
    public function __construct(public ?string $rejectionReason) {}

    public static function fromRequest(RejectLeaveRequest $request): self
    {
        $data = $request->validated();

        return new self($data['rejection_reason'] ?? null);
    }
}
