<?php

namespace App\Repositories;

use App\Models\Employee;
use App\Models\LeaveType;
use Illuminate\Support\Collection;

class LeaveTypeRepository
{
    public function forCompany(int $companyId): Collection
    {
        return LeaveType::query()->withCount('balances')->where('company_id', $companyId)->latest()->get();
    }

    public function create(array $data): LeaveType
    {
        return LeaveType::query()->create($data);
    }

    public function update(LeaveType $leaveType, array $data): LeaveType
    {
        $leaveType->update($data);

        return $leaveType;
    }

    public function delete(LeaveType $leaveType): void
    {
        $leaveType->delete();
    }

    public function companyEmployees(int $companyId): Collection
    {
        return Employee::query()->where('company_id', $companyId)->get();
    }
}
