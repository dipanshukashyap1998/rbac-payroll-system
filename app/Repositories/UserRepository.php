<?php

namespace App\Repositories;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class UserRepository
{
    public function __construct(private readonly RoleRepository $roles) {}

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return User::query()->with(['roles', 'ownedCompany', 'employeeProfile.company', 'userRoles.company'])->latest()->paginate($perPage);
    }

    public function allowedRoles(): Collection
    {
        return Role::query()->whereIn('name', ['super_admin', 'admin', 'employee'])->orderByRaw("CASE name WHEN 'super_admin' THEN 1 WHEN 'admin' THEN 2 WHEN 'employee' THEN 3 ELSE 99 END")->get();
    }

    public function companies(): Collection
    {
        return Company::query()->orderBy('name')->get();
    }

    public function findRole(int $roleId): Role
    {
        return Role::query()->findOrFail($roleId);
    }

    public function superAdminCount(): int
    {
        return User::query()->whereHas('roles', fn ($query) => $query->where('name', 'super_admin'))->count();
    }

    public function create(array $data): User
    {
        return User::query()->create($data);
    }

    public function update(User $user, array $data): void
    {
        $user->update($data);
    }

    public function delete(User $user): void
    {
        $user->delete();
    }

    public function addRole(User $user, Role $role, ?int $companyId): void
    {
        $user->userRoles()->create(['role_id' => $role->id, 'company_id' => $companyId]);
    }

    public function replaceRole(User $user, Role $role, ?int $companyId): void
    {
        $user->userRoles()->delete();
        $this->addRole($user, $role, $companyId);
    }

    public function currentRole(User $user): ?Role
    {
        return $user->roles()->first();
    }

    public function selectedCompanyId(User $user): ?int
    {
        return $user->userRoles()->value('company_id');
    }

    public function syncEmployeeProfile(User $user, string $roleName, ?int $companyId, array $data): void
    {
        if ($roleName !== 'employee') {
            $user->employeeProfile()->delete();

            return;
        }

        $user->employeeProfile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'company_id' => $companyId,
                'designation' => $data['designation'] ?? null,
                'joining_date' => $data['joining_date'] ?? null,
                'status' => 'active',
            ]
        );
    }

    public function employeeProfile(User $user)
    {
        return $user->employeeProfile()->first();
    }

    public function findByEmail(string $email): ?User
    {
        return User::query()->where('email', $email)->first();
    }

    public function register(string $name, string $email, string $password): User
    {
        return DB::transaction(function () use ($name, $email, $password) {
            $user = User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'is_active' => true,
            ]);

            $adminRole = $this->roles->findOrCreateAdmin();
            $user->userRoles()->create([
                'role_id' => $adminRole->id,
                'company_id' => null,
            ]);

            return $user;
        });
    }

    public function isAdminWithoutCompany(User $user): bool
    {
        return $user->isAdmin() && ! $user->ownedCompany()->exists();
    }
}
