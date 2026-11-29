<?php

namespace App\DTO;

use App\Http\Requests\UpdateUserRequest;

readonly class UpdateUserData
{
    public function __construct(
        public string $name,
        public string $email,
        public ?string $password,
        public int $roleId,
        public ?int $companyId,
        public ?string $designation,
        public ?string $joiningDate,
    ) {}

    public static function fromRequest(UpdateUserRequest $request): self
    {
        $validated = $request->validated();

        return new self(
            name: $validated['name'],
            email: $validated['email'],
            password: $validated['password'] ?? null,
            roleId: (int) $validated['role_id'],
            companyId: isset($validated['company_id']) ? (int) $validated['company_id'] : null,
            designation: $validated['designation'] ?? null,
            joiningDate: $validated['joining_date'] ?? null,
        );
    }
}
