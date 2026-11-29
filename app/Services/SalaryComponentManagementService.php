<?php

namespace App\Services;

use App\DTO\SalaryComponentStoreData;
use App\DTO\SalaryComponentUpdateData;
use App\Models\SalaryComponent;
use App\Models\SalaryStructure;
use App\Repositories\SalaryComponentRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SalaryComponentManagementService
{
    public function __construct(private readonly SalaryComponentRepository $repository) {}

    public function findStructure(int $id): SalaryStructure
    {
        return $this->repository->findStructure($id);
    }

    public function store(SalaryStructure $structure, SalaryComponentStoreData $data): SalaryComponent
    {
        $this->validateAmount($data->percentage, $data->fixedAmount);

        return DB::transaction(fn () => $this->repository->create($structure, [
            'component_name' => $data->componentName,
            'component_type' => $data->componentType,
            'percentage' => $data->percentage,
            'fixed_amount' => $data->fixedAmount,
            'description' => $data->description,
            'is_active' => $data->isActive,
        ]));
    }

    public function authorizeComponent(SalaryStructure $structure, SalaryComponent $component): void
    {
        abort_unless($this->repository->belongsToStructure($component, $structure), 404);
    }

    public function update(SalaryComponent $component, SalaryComponentUpdateData $data): SalaryComponent
    {
        $this->validateAmount($data->percentage, $data->fixedAmount);

        return DB::transaction(fn () => $this->repository->update($component, [
            'component_name' => $data->componentName,
            'component_type' => $data->componentType,
            'percentage' => $data->percentage,
            'fixed_amount' => $data->fixedAmount,
            'description' => $data->description,
            'is_active' => $data->isActive,
        ]));
    }

    public function delete(SalaryComponent $component): void
    {
        DB::transaction(fn () => $this->repository->delete($component));
    }

    private function validateAmount(?float $percentage, ?float $fixedAmount): void
    {
        if (! $percentage && ! $fixedAmount) {
            throw ValidationException::withMessages(['percentage' => 'Either percentage or fixed amount is required']);
        }
    }
}
