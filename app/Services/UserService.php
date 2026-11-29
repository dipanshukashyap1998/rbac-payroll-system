<?php

namespace App\Services;

use App\DTO\DeleteUserData;
use App\DTO\StoreUserData;
use App\DTO\UpdateUserData;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserService
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly LeavePolicyService $leavePolicy,
    ) {}

    public function create(StoreUserData $data): User
    {
        $role = $this->users->findRole($data->roleId);
        [$companyId, $error] = $this->resolveCompanyForRole($role->name, $data->companyId);

        if ($error) {
            throw ValidationException::withMessages(['company_id' => $error]);
        }

        return DB::transaction(function () use ($data, $role, $companyId) {
            $user = $this->users->create([
                'name' => $data->name,
                'email' => $data->email,
                'password' => Hash::make($data->password),
                'is_active' => true,
            ]);

            $this->users->addRole($user, $role, $companyId);
            $this->users->syncEmployeeProfile($user, $role->name, $companyId, [
                'designation' => $data->designation,
                'joining_date' => $data->joiningDate,
            ]);

            $profile = $this->users->employeeProfile($user);
            if ($profile) {
                $this->leavePolicy->ensureEmployeeBalances($profile);
            }

            return $user;
        });
    }

    public function update(User $user, UpdateUserData $data): void
    {
        $newRole = $this->users->findRole($data->roleId);
        $currentRole = $this->users->currentRole($user);

        if ($currentRole?->name === 'super_admin' && $newRole->name !== 'super_admin' && $this->users->superAdminCount() <= 1) {
            throw ValidationException::withMessages(['role_id' => 'Cannot remove role from the last superadmin.']);
        }

        [$companyId, $error] = $this->resolveCompanyForRole($newRole->name, $data->companyId);

        if ($error) {
            throw ValidationException::withMessages(['company_id' => $error]);
        }

        DB::transaction(function () use ($user, $data, $newRole, $companyId) {
            $payload = [
                'name' => $data->name,
                'email' => $data->email,
            ];

            if (! empty($data->password)) {
                $payload['password'] = Hash::make($data->password);
            }

            $this->users->update($user, $payload);
            $this->users->replaceRole($user, $newRole, $companyId);
            $this->users->syncEmployeeProfile($user, $newRole->name, $companyId, [
                'designation' => $data->designation,
                'joining_date' => $data->joiningDate,
            ]);

            $profile = $this->users->employeeProfile($user);
            if ($newRole->name === 'employee' && $profile) {
                $this->leavePolicy->ensureEmployeeBalances($profile);
            }
        });
    }

    public function delete(User $user, DeleteUserData $data): void
    {
        if ($data->actorId === $data->userId) {
            throw ValidationException::withMessages(['user' => 'You cannot delete your own account.']);
        }

        if ($user->hasRole('super_admin') && $this->users->superAdminCount() <= 1) {
            throw ValidationException::withMessages(['user' => 'Cannot delete the last superadmin account.']);
        }

        $this->users->delete($user);
    }

    private function resolveCompanyForRole(string $roleName, ?int $companyId): array
    {
        if ($roleName === 'employee' && ! $companyId) {
            return [null, 'Company is required for employee role.'];
        }

        if (in_array($roleName, ['super_admin', 'admin'], true)) {
            return [null, null];
        }

        return [$companyId, null];
    }
}
