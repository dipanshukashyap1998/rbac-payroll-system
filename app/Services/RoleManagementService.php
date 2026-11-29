<?php

namespace App\Services;

use App\DTO\RoleMatrixData;
use App\DTO\RoleUpdateData;
use App\Models\Role;
use App\Repositories\RoleRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RoleManagementService
{
    public function __construct(private readonly RoleRepository $repository) {}

    public function syncMatrix(RoleMatrixData $data): void
    {
        DB::transaction(function () use ($data) {
            foreach ($this->repository->matrixRoles() as $role) {
                $ids = collect($data->permissions[$role->id] ?? [])
                    ->map(fn ($value) => (int) $value)->filter()->values()->all();
                $this->repository->syncPermissions($role, $ids);
            }
        });
    }

    public function update(Role $role, RoleUpdateData $data): void
    {
        if (! $this->repository->isAllowedRole($role)) {
            abort(404);
        }

        if ($data->name !== $role->name) {
            throw ValidationException::withMessages(['name' => 'Role name cannot be changed.']);
        }

        DB::transaction(function () use ($role, $data) {
            $this->repository->update($role, ['name' => $data->name]);
            $this->repository->syncPermissions($role, $data->permissionIds);
        });
    }
}
