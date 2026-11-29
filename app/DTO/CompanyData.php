<?php

namespace App\DTO;

use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;

readonly class CompanyData
{
    public function __construct(
        public string $name,
        public ?string $email,
        public ?string $phone,
        public ?string $city,
        public ?string $state,
        public ?string $country,
        public string $status,
    ) {}

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'city' => $this->city,
            'state' => $this->state,
            'country' => $this->country,
            'status' => $this->status,
        ];
    }

    public static function fromStoreRequest(StoreCompanyRequest $request): self
    {
        return self::fromValidated($request->validated());
    }

    public static function fromUpdateRequest(UpdateCompanyRequest $request): self
    {
        return self::fromValidated($request->validated());
    }

    private static function fromValidated(array $validated): self
    {
        return new self(
            name: $validated['name'],
            email: $validated['email'] ?? null,
            phone: $validated['phone'] ?? null,
            city: $validated['city'] ?? null,
            state: $validated['state'] ?? null,
            country: $validated['country'] ?? null,
            status: $validated['status'],
        );
    }
}
