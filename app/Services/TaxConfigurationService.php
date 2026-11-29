<?php

namespace App\Services;

use App\DTO\ProfessionalTaxData;
use App\DTO\TaxSlabData;
use App\Repositories\ProfessionalTaxRepository;
use App\Repositories\TaxSlabRepository;

class TaxConfigurationService
{
    public function __construct(
        private readonly TaxSlabRepository $taxSlabs,
        private readonly ProfessionalTaxRepository $professionalTaxes,
    ) {}

    public function taxSlabs()
    {
        return $this->taxSlabs->all();
    }

    public function findTaxSlab(int $id)
    {
        return $this->taxSlabs->find($id);
    }

    public function createTaxSlab(TaxSlabData $data)
    {
        return $this->taxSlabs->create($data->toAttributes());
    }

    public function updateTaxSlab(int $id, TaxSlabData $data)
    {
        return $this->taxSlabs->update($this->taxSlabs->find($id), $data->toAttributes());
    }

    public function deleteTaxSlab(int $id): void
    {
        $this->taxSlabs->delete($this->taxSlabs->find($id));
    }

    public function professionalTaxes()
    {
        return $this->professionalTaxes->all();
    }

    public function findProfessionalTax(int $id)
    {
        return $this->professionalTaxes->find($id);
    }

    public function createProfessionalTax(ProfessionalTaxData $data)
    {
        return $this->professionalTaxes->create($data->toAttributes());
    }

    public function updateProfessionalTax(int $id, ProfessionalTaxData $data)
    {
        return $this->professionalTaxes->update($this->professionalTaxes->find($id), $data->toAttributes());
    }

    public function deleteProfessionalTax(int $id): void
    {
        $this->professionalTaxes->delete($this->professionalTaxes->find($id));
    }
}
