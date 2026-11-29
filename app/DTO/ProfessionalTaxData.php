<?php

namespace App\DTO;

use App\Http\Requests\ProfessionalTaxRequest;

readonly class ProfessionalTaxData
{
    public function __construct(
        public string $state,
        public float $incomeFrom,
        public ?float $incomeTo,
        public float $taxAmount,
        public ?string $description,
        public bool $isActive,
    ) {}

    public static function fromRequest(ProfessionalTaxRequest $request): self
    {
        $data = $request->validated();

        return new self(
            $data['state'],
            (float) $data['income_from'],
            isset($data['income_to']) ? (float) $data['income_to'] : null,
            (float) $data['tax_amount'],
            $data['description'] ?? null,
            (bool) ($data['is_active'] ?? true),
        );
    }

    public function toAttributes(): array
    {
        return [
            'state' => $this->state,
            'income_from' => $this->incomeFrom,
            'income_to' => $this->incomeTo,
            'tax_amount' => $this->taxAmount,
            'description' => $this->description,
            'is_active' => $this->isActive,
        ];
    }
}
