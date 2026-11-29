<?php

namespace App\DTO;

use App\Http\Requests\SalaryComponentUpdateRequest;

readonly class SalaryComponentUpdateData
{
    public function __construct(
        public string $componentName,
        public string $componentType,
        public ?float $percentage,
        public ?float $fixedAmount,
        public ?string $description,
        public bool $isActive = true,
    ) {}

    public static function fromRequest(SalaryComponentUpdateRequest $request): self
    {
        $data = $request->validated();

        return new self(
            componentName: $data['component_name'],
            componentType: $data['component_type'],
            percentage: isset($data['percentage']) ? (float) $data['percentage'] : null,
            fixedAmount: isset($data['fixed_amount']) ? (float) $data['fixed_amount'] : null,
            description: $data['description'] ?? null,
            isActive: (bool) ($data['is_active'] ?? true),
        );
    }
}
