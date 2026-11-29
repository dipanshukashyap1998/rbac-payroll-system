<?php

namespace App\DTO;

use App\Http\Requests\LeaveTypeStoreRequest;

readonly class LeaveTypeStoreData
{
    public function __construct(
        public string $name,
        public string $code,
        public float $defaultDays,
        public bool $isPaid = true,
        public bool $carryForward = false,
        public float $maxCarryForwardDays = 0,
        public bool $requiresApproval = true,
        public ?string $description = null,
    ) {}

    public static function fromRequest(LeaveTypeStoreRequest $request): self
    {
        $data = $request->validated();

        return new self(
            name: $data['name'],
            code: strtoupper($data['code']),
            defaultDays: (float) $data['default_days'],
            isPaid: (bool) ($data['is_paid'] ?? true),
            carryForward: (bool) ($data['carry_forward'] ?? false),
            maxCarryForwardDays: (float) ($data['max_carry_forward_days'] ?? 0),
            requiresApproval: (bool) ($data['requires_approval'] ?? true),
            description: $data['description'] ?? null,
        );
    }
}
