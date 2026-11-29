<?php

namespace App\Services;

use App\DTO\LeaveTypeStoreData;
use App\DTO\LeaveTypeUpdateData;
use App\Models\LeaveType;
use App\Models\User;
use App\Repositories\LeaveTypeRepository;
use Illuminate\Support\Facades\DB;

class LeaveTypeManagementService
{
    public function __construct(
        private readonly LeaveTypeRepository $repository,
        private readonly LeavePolicyService $leavePolicyService,
    ) {}

    public function store(User $user, LeaveTypeStoreData $data): LeaveType
    {
        abort_unless($user->isAdmin(), 403, 'Only admin can manage leave types.');
        $company = $user->ownedCompany()->firstOrFail();

        $leaveType = DB::transaction(function () use ($company, $data) {
            $leaveType = $this->repository->create([
                'company_id' => $company->id,
                'name' => $data->name,
                'code' => $data->code,
                'default_days' => $data->defaultDays,
                'is_paid' => $data->isPaid,
                'carry_forward' => $data->carryForward,
                'max_carry_forward_days' => $data->maxCarryForwardDays,
                'requires_approval' => $data->requiresApproval,
                'is_active' => true,
                'description' => $data->description,
            ]);

            foreach ($this->repository->companyEmployees($company->id) as $employee) {
                $this->leavePolicyService->ensureEmployeeBalances($employee);
            }

            return $leaveType;
        });

        return $leaveType;
    }

    public function authorize(User $user, LeaveType $leaveType): void
    {
        $companyId = $user->ownedCompany()->value('id');
        abort_unless((int) $leaveType->company_id === (int) $companyId, 403, 'You cannot access this leave type.');
    }

    public function update(LeaveType $leaveType, LeaveTypeUpdateData $data): LeaveType
    {
        return DB::transaction(fn () => $this->repository->update($leaveType, [
            'name' => $data->name,
            'code' => $data->code,
            'default_days' => $data->defaultDays,
            'is_paid' => $data->isPaid,
            'carry_forward' => $data->carryForward,
            'max_carry_forward_days' => $data->maxCarryForwardDays,
            'requires_approval' => $data->requiresApproval,
            'is_active' => $data->isActive,
            'description' => $data->description,
        ]));
    }

    public function delete(LeaveType $leaveType): void
    {
        DB::transaction(fn () => $this->repository->delete($leaveType));
    }
}
