<?php

namespace App\DTO;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;

readonly class EmployeeData
{
    public function __construct(
        public int $userId,
        public ?string $employeeCode,
        public ?string $designation,
        public ?string $joiningDate,
        public string $status,
    ) {}

    public function toArray(?int $companyId = null): array
    {
        $data = [
            'user_id' => $this->userId,
            'employee_code' => $this->employeeCode,
            'designation' => $this->designation,
            'joining_date' => $this->joiningDate,
            'status' => $this->status,
        ];

        if ($companyId !== null) {
            $data['company_id'] = $companyId;
        }

        return $data;
    }

    public static function fromStoreRequest(StoreEmployeeRequest $request): self
    {
        $validated = $request->validated();

        return self::fromValidated($validated);
    }

    public static function fromUpdateRequest(UpdateEmployeeRequest $request): self
    {
        $validated = $request->validated();

        return self::fromValidated($validated);
    }

    private static function fromValidated(array $validated): self
    {
        return new self(
            userId: (int) $validated['user_id'],
            employeeCode: $validated['employee_code'] ?? null,
            designation: $validated['designation'] ?? null,
            joiningDate: $validated['joining_date'] ?? null,
            status: $validated['status'],
        );
    }
}
