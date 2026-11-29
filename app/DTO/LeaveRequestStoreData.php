<?php

namespace App\DTO;

use App\Http\Requests\StoreLeaveRequest;

readonly class LeaveRequestStoreData
{
    public function __construct(
        public int $leaveTypeId,
        public string $startDate,
        public string $endDate,
        public ?string $sessionStart,
        public ?string $sessionEnd,
        public ?string $reason,
    ) {}

    public static function fromRequest(StoreLeaveRequest $request): self
    {
        $data = $request->validated();

        return new self(
            (int) $data['leave_type_id'],
            $data['start_date'],
            $data['end_date'],
            $data['session_start'] ?? null,
            $data['session_end'] ?? null,
            $data['reason'] ?? null,
        );
    }
}
