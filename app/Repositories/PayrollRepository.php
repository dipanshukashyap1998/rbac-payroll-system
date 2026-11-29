<?php

namespace App\Repositories;

use App\Models\Company;
use App\Models\Payroll;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PayrollRepository
{
    public function paginateForCompanyId(int $companyId, int $perPage = 12): LengthAwarePaginator
    {
        return Payroll::query()
            ->where('company_id', $companyId)
            ->latest('year')
            ->latest('month')
            ->paginate($perPage);
    }

    public function companyIdForUser(int $userId): ?int
    {
        $company = Company::query()->where('created_by', $userId)->first();

        return $company?->id;
    }
}
