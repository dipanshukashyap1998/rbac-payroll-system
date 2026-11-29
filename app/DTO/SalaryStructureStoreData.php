<?php

namespace App\DTO;

use App\Http\Requests\SalaryStructureStoreRequest;

readonly class SalaryStructureStoreData
{
    public function __construct(
        public ?string $name,
        public float $baseSalary,
        public float $hra = 0,
        public float $allowances = 0,
        public float $deductions = 0,
    ) {}

    public static function fromRequest(SalaryStructureStoreRequest $request): self
    {
        $data = $request->validated();

        return new self(
            name: $data['name'] ?? null,
            baseSalary: (float) $data['base_salary'],
            hra: (float) ($data['hra'] ?? 0),
            allowances: (float) ($data['allowances'] ?? 0),
            deductions: (float) ($data['deductions'] ?? 0),
        );
    }
}
