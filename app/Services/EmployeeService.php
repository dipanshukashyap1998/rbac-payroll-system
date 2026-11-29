<?php

namespace App\Services;

use App\DTO\DeleteEmployeeData;
use App\DTO\EmployeeData;
use App\Models\Employee;
use App\Models\User;
use App\Repositories\EmployeeRepository;

class EmployeeService
{
    public function __construct(private readonly EmployeeRepository $employees) {}

    public function authorizeCreate(User $user): void
    {
        abort_unless($user->isAdmin(), 403, 'Only admin can create employees.');
    }

    public function create(User $user, EmployeeData $data): Employee
    {
        abort_unless($user->isAdmin(), 403, 'Only admin can create employees.');
        $companyId = $this->employees->ownedCompanyId($user);

        return $this->employees->create($data->toArray($companyId));
    }

    public function update(User $user, Employee $employee, EmployeeData $data): void
    {
        $this->authorizeEmployeeEdit($user, $employee);
        $this->employees->update($employee, $data->toArray());
    }

    public function delete(User $user, Employee $employee, DeleteEmployeeData $data): void
    {
        $this->authorizeEmployeeEdit($user, $employee);
        $this->employees->delete($employee);
    }

    public function authorizeEmployeeEdit(User $user, Employee $employee): void
    {
        if (! $user->isAdmin()) {
            abort(403, 'Only admin can manage employees.');
        }

        $companyId = $this->employees->ownedCompanyId($user);

        if ((int) $employee->company_id !== (int) $companyId) {
            abort(403, 'You can manage only employees in your company.');
        }
    }
}
