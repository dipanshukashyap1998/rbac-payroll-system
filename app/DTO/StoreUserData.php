<?php

namespace App\DTO;

use App\Http\Requests\StoreUserRequest;

readonly class StoreUserData
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public int $roleId,
        public ?int $companyId,
        public ?string $designation,
        public ?string $joiningDate,
    ) {}

    public static function fromRequest(StoreUserRequest $request): self
    {
        $validated = $request->validated();

        return new self(
            name: $validated['name'],
            email: $validated['email'],
            password: $validated['password'],
            roleId: (int) $validated['role_id'],
            companyId: isset($validated['company_id']) ? (int) $validated['company_id'] : null,
            designation: $validated['designation'] ?? null,
            joiningDate: $validated['joining_date'] ?? null,
        );
    }
}
