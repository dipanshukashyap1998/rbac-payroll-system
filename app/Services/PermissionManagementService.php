<?php

namespace App\Services;

use App\DTO\PermissionStoreData;
use App\DTO\PermissionUpdateData;
use App\Models\Permission;
use App\Repositories\PermissionRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PermissionManagementService
{
    private const PROTECTED_PERMISSIONS = [
        'dashboard.view', 'company.view', 'company.create', 'company.edit', 'company.delete',
        'employee.view', 'employee.create', 'employee.edit', 'employee.delete',
        'salary_structure.view', 'salary_structure.create', 'salary_structure.edit', 'salary_structure.delete',
        'payroll.view', 'payslip.view', 'audit_log.view',
        'role.view', 'role.create', 'role.edit', 'role.delete',
        'permission.view', 'permission.create', 'permission.edit', 'permission.delete',
        'user.view', 'user.create', 'user.edit', 'user.delete',
    ];

    public function __construct(private readonly PermissionRepository $repository) {}

    public function store(PermissionStoreData $data): Permission
    {
        return DB::transaction(fn () => $this->repository->create(['name' => $data->name]));
    }

    public function update(Permission $permission, PermissionUpdateData $data): void
    {
        if (in_array($permission->name, self::PROTECTED_PERMISSIONS, true) && $data->name !== $permission->name) {
            throw ValidationException::withMessages(['name' => 'System permission cannot be renamed.']);
        }

        DB::transaction(fn () => $this->repository->update($permission, ['name' => $data->name]));
    }

    public function delete(Permission $permission): void
    {
        if (in_array($permission->name, self::PROTECTED_PERMISSIONS, true)) {
            throw ValidationException::withMessages(['permission' => 'System permission cannot be deleted.']);
        }

        if ($this->repository->assignedToRole($permission)) {
            throw ValidationException::withMessages(['permission' => 'Permission is assigned to roles and cannot be deleted.']);
        }

        DB::transaction(fn () => $this->repository->delete($permission));
    }
}
