<?php

namespace App\Repositories;

use App\Models\EmployeeSalary;
use App\Models\SalaryStructure;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SalaryStructureRepository
{
    public function paginateForCompany(int $companyId): LengthAwarePaginator
    {
        return SalaryStructure::query()->with('company')->where('company_id', $companyId)->latest()->paginate(10);
    }

    public function employeeAssignment(User $user): ?EmployeeSalary
    {
        return EmployeeSalary::query()
            ->with(['salaryStructure.company', 'salaryStructure.components'])
            ->whereHas('employee', fn ($query) => $query->where('user_id', $user->id))
            ->latest('effective_from')
            ->first();
    }

    public function latestPayroll(User $user)
    {
        return $user->employeeProfile?->payslips()->with('payrollRun')->latest('generated_at')->first()?->payrollRun;
    }

    public function create(array $data): SalaryStructure
    {
        return SalaryStructure::query()->create($data);
    }

    public function update(SalaryStructure $salaryStructure, array $data): SalaryStructure
    {
        $salaryStructure->update($data);

        return $salaryStructure;
    }

    public function delete(SalaryStructure $salaryStructure): void
    {
        $salaryStructure->delete();
    }
}
