<?php

namespace App\Repositories;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class RoleRepository
{
    private const ALLOWED_ROLES = ['super_admin', 'admin', 'employee'];

    public function paginate(): LengthAwarePaginator
    {
        return Role::query()->whereIn('name', self::ALLOWED_ROLES)
            ->withCount(['permissions', 'userRoles'])
            ->orderByRaw("CASE name WHEN 'super_admin' THEN 1 WHEN 'admin' THEN 2 WHEN 'employee' THEN 3 ELSE 99 END")
            ->paginate(20);
    }

    public function matrixRoles(): Collection
    {
        return Role::query()->whereIn('name', self::ALLOWED_ROLES)
            ->with(['permissions:id'])
            ->orderByRaw("CASE name WHEN 'super_admin' THEN 1 WHEN 'admin' THEN 2 WHEN 'employee' THEN 3 ELSE 99 END")
            ->get();
    }

    public function permissionsInNameOrder(): Collection
    {
        return Permission::query()->orderBy('name')->get();
    }

    public function permissionGroups(): Collection
    {
        return Permission::query()->orderBy('name')->get()->groupBy(
            fn (Permission $permission) => str($permission->name)->contains('.')
                ? str($permission->name)->before('.')->replace('_', ' ')->title()->toString()
                : 'General'
        );
    }

    public function syncPermissions(Role $role, array $ids): void
    {
        $role->permissions()->sync($ids);
    }

    public function update(Role $role, array $data): Role
    {
        $role->update($data);

        return $role;
    }

    public function isAllowedRole(Role $role): bool
    {
        return in_array($role->name, self::ALLOWED_ROLES, true);
    }

    public function findOrCreateAdmin(): Role
    {
        return Role::query()->firstOrCreate(['name' => 'admin']);
    }

    public static function firstOrCreateAdminStatic(): Role
    {
        return (new self)->findOrCreateAdmin();
    }
}
