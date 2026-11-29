<?php

namespace App\Repositories;

use App\Models\ProfessionalTax;

class ProfessionalTaxRepository
{
    public function all()
    {
        return ProfessionalTax::query()->orderBy('state')->orderBy('income_from')->get();
    }

    public function find(int $id): ProfessionalTax
    {
        return ProfessionalTax::query()->findOrFail($id);
    }

    public function create(array $attributes): ProfessionalTax
    {
        return ProfessionalTax::query()->create($attributes);
    }

    public function update(ProfessionalTax $professionalTax, array $attributes): ProfessionalTax
    {
        $professionalTax->update($attributes);

        return $professionalTax;
    }

    public function delete(ProfessionalTax $professionalTax): void
    {
        $professionalTax->delete();
    }
}
