<?php

namespace App\Repositories;

use App\Models\Permission;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PermissionRepository
{
    public function paginate(): LengthAwarePaginator
    {
        return Permission::query()->withCount('roles')->latest()->paginate(30);
    }

    public function create(array $data): Permission
    {
        return Permission::query()->create($data);
    }

    public function update(Permission $permission, array $data): Permission
    {
        $permission->update($data);

        return $permission;
    }

    public function delete(Permission $permission): void
    {
        $permission->delete();
    }

    public function assignedToRole(Permission $permission): bool
    {
        return $permission->roles()->exists();
    }
}
