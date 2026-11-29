<?php

namespace App\Repositories;

use App\Models\Company;
use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class LeaveRequestRepository
{
    public function findUserCompanyId(int $userId): ?int
    {
        return Company::query()->where('created_by', $userId)->value('id');
    }

    public function findEmployee(int $userId): ?Employee
    {
        return Employee::query()->where('user_id', $userId)->first();
    }

    public function activeLeaveTypes(?int $companyId): Collection
    {
        return LeaveType::query()
            ->where('company_id', $companyId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    public function leaveTypes(?int $companyId): Collection
    {
        return LeaveType::query()->where('company_id', $companyId)->orderBy('name')->get();
    }

    public function balances(?int $employeeId, int $leaveYear): Collection
    {
        return LeaveBalance::query()
            ->with('leaveType')
            ->where('employee_id', $employeeId)
            ->where('leave_year', $leaveYear)
            ->get()
            ->keyBy('leave_type_id');
    }

    public function employeeRequests(?int $employeeId): Collection
    {
        return LeaveRequest::query()->with('leaveType')->where('employee_id', $employeeId)->latest()->get();
    }

    public function companyRequests(?int $companyId): LengthAwarePaginator
    {
        return LeaveRequest::query()
            ->with(['employee.user', 'leaveType', 'approver'])
            ->where('company_id', $companyId)
            ->latest()
            ->paginate(15);
    }

    public function calendarRequests(?int $employeeId, Carbon $periodStart, Carbon $periodEnd): Collection
    {
        return LeaveRequest::query()
            ->with('leaveType')
            ->where('employee_id', $employeeId)
            ->whereIn('status', ['approved', 'pending'])
            ->whereDate('start_date', '<=', $periodEnd->toDateString())
            ->whereDate('end_date', '>=', $periodStart->toDateString())
            ->get();
    }

    public function findLeaveTypeForCompany(int $leaveTypeId, ?int $companyId): LeaveType
    {
        return LeaveType::query()
            ->where('id', $leaveTypeId)
            ->where('company_id', $companyId)
            ->where('is_active', true)
            ->firstOrFail();
    }

    public function findOrFail(int $id): LeaveRequest
    {
        return LeaveRequest::query()->findOrFail($id);
    }

    public function findBalance(int $employeeId, int $leaveTypeId, int $leaveYear): LeaveBalance
    {
        return LeaveBalance::query()
            ->where('employee_id', $employeeId)
            ->where('leave_type_id', $leaveTypeId)
            ->where('leave_year', $leaveYear)
            ->firstOrFail();
    }

    public function create(array $attributes): LeaveRequest
    {
        return LeaveRequest::query()->create($attributes);
    }
}
