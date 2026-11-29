<?php

namespace App\Repositories;

use App\Models\TaxSlab;

class TaxSlabRepository
{
    public function all()
    {
        return TaxSlab::query()->orderBy('income_from')->get();
    }

    public function find(int $id): TaxSlab
    {
        return TaxSlab::query()->findOrFail($id);
    }

    public function create(array $attributes): TaxSlab
    {
        return TaxSlab::query()->create($attributes);
    }

    public function update(TaxSlab $taxSlab, array $attributes): TaxSlab
    {
        $taxSlab->update($attributes);

        return $taxSlab;
    }

    public function delete(TaxSlab $taxSlab): void
    {
        $taxSlab->delete();
    }
}
