<?php

namespace App\Repositories;

use App\Models\Payslip;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PayslipRepository
{
    public function paginateForAdmin(int $companyId): LengthAwarePaginator
    {
        return Payslip::query()
            ->with(['employee.user', 'payrollRun'])
            ->whereHas('payrollRun', fn ($query) => $query->where('company_id', $companyId))
            ->latest()
            ->paginate(12);
    }

    public function employeePayslips(?int $employeeId): Collection
    {
        $current = now();
        $previous = now()->subMonth();

        return Payslip::query()
            ->with(['payrollRun'])
            ->where('employee_id', $employeeId)
            ->whereHas('payrollRun', function ($query) use ($current, $previous) {
                $query->whereIn('status', ['processed', 'paid'])
                    ->where(function ($monthQuery) use ($current, $previous) {
                        $monthQuery
                            ->where(function ($q) use ($current) {
                                $q->where('year', $current->year)->where('month', $current->month);
                            })
                            ->orWhere(function ($q) use ($previous) {
                                $q->where('year', $previous->year)->where('month', $previous->month);
                            });
                    });
            })
            ->latest()
            ->get();
    }

    public function findWithRelations(int $id): Payslip
    {
        return Payslip::query()->with(['employee.user', 'payrollRun'])->findOrFail($id);
    }

    public function latestSalaryAssignment(Payslip $payslip): mixed
    {
        return $payslip->employee?->salaries()
            ->with('salaryStructure.components')
            ->latest('effective_from')
            ->first();
    }
}
