<?php

namespace App\Repositories;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class EmployeeRepository
{
    public function paginateFor(User $user, int $perPage = 10): LengthAwarePaginator
    {
        $query = Employee::query()->with(['user', 'company'])->latest();

        if ($user->isAdmin()) {
            $query->where('company_id', $user->ownedCompany()->value('id'));
        }

        if ($user->isEmployee()) {
            $query->where('user_id', $user->id);
        }

        return $query->paginate($perPage);
    }

    public function users(): Collection
    {
        return User::query()->orderBy('name')->get();
    }

    public function create(array $data): Employee
    {
        return Employee::query()->create($data);
    }

    public function update(Employee $employee, array $data): void
    {
        $employee->update($data);
    }

    public function delete(Employee $employee): void
    {
        $employee->delete();
    }

    public function ownedCompanyId(User $user): ?int
    {
        return $user->ownedCompany()->value('id');
    }
}
