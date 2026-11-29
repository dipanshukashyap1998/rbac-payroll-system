<?php

namespace App\Services;

use App\DTO\SalaryStructureStoreData;
use App\DTO\SalaryStructureUpdateData;
use App\Models\SalaryStructure;
use App\Models\User;
use App\Repositories\SalaryStructureRepository;
use Illuminate\Support\Facades\DB;

class SalaryStructureManagementService
{
    public function __construct(private readonly SalaryStructureRepository $repository) {}

    public function store(User $user, SalaryStructureStoreData $data): SalaryStructure
    {
        abort_unless($user->isAdmin(), 403, 'Only admin can create salary structures.');

        return DB::transaction(fn () => $this->repository->create([
            'name' => $data->name,
            'base_salary' => $data->baseSalary,
            'company_id' => $user->ownedCompany()->value('id'),
            'hra' => $data->hra,
            'allowances' => $data->allowances,
            'deductions' => $data->deductions,
        ]));
    }

    public function authorize(User $user, SalaryStructure $structure): void
    {
        if (! $user->isAdmin()) {
            abort(403, 'Only admin can manage salary structures.');
        }

        $companyId = $user->ownedCompany()->value('id');
        if ((int) $structure->company_id !== (int) $companyId) {
            abort(403, 'You can only manage salary structures for your own company.');
        }
    }

    public function update(SalaryStructure $structure, SalaryStructureUpdateData $data): SalaryStructure
    {
        return DB::transaction(fn () => $this->repository->update($structure, [
            'name' => $data->name,
            'base_salary' => $data->baseSalary,
            'hra' => $data->hra,
            'allowances' => $data->allowances,
            'deductions' => $data->deductions,
        ]));
    }

    public function delete(SalaryStructure $structure): void
    {
        DB::transaction(fn () => $this->repository->delete($structure));
    }
}
