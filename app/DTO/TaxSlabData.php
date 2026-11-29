<?php

namespace App\DTO;

use App\Http\Requests\TaxSlabRequest;

readonly class TaxSlabData
{
    public function __construct(
        public float $incomeFrom,
        public ?float $incomeTo,
        public float $taxRate,
        public ?string $description,
        public bool $isActive,
    ) {}

    public static function fromRequest(TaxSlabRequest $request): self
    {
        $data = $request->validated();

        return new self(
            (float) $data['income_from'],
            isset($data['income_to']) ? (float) $data['income_to'] : null,
            (float) $data['tax_rate'],
            $data['description'] ?? null,
            (bool) ($data['is_active'] ?? true),
        );
    }

    public function toAttributes(): array
    {
        return [
            'income_from' => $this->incomeFrom,
            'income_to' => $this->incomeTo,
            'tax_rate' => $this->taxRate,
            'description' => $this->description,
            'is_active' => $this->isActive,
        ];
    }
}
