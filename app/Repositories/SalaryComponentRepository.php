<?php

namespace App\Repositories;

use App\Models\SalaryComponent;
use App\Models\SalaryStructure;
use Illuminate\Support\Collection;

class SalaryComponentRepository
{
    public function findStructure(int $id): SalaryStructure
    {
        return SalaryStructure::findOrFail($id);
    }

    public function components(SalaryStructure $structure): Collection
    {
        return $structure->components()->get();
    }

    public function create(SalaryStructure $structure, array $data): SalaryComponent
    {
        return SalaryComponent::query()->create([...$data, 'salary_structure_id' => $structure->id]);
    }

    public function update(SalaryComponent $component, array $data): SalaryComponent
    {
        $component->update($data);

        return $component;
    }

    public function delete(SalaryComponent $component): void
    {
        $component->delete();
    }

    public function belongsToStructure(SalaryComponent $component, SalaryStructure $structure): bool
    {
        return (int) $component->salary_structure_id === (int) $structure->id;
    }
}
