<?php

namespace App\Services;

use App\DTO\CompanyData;
use App\DTO\DeleteCompanyData;
use App\Models\Company;
use App\Models\User;
use App\Repositories\CompanyRepository;
use Illuminate\Support\Facades\DB;

class CompanyService
{
    public function __construct(
        private readonly CompanyRepository $companies,
        private readonly LeavePolicyService $leavePolicy,
    ) {}

    public function authorizeCreate(User $user): void
    {
        abort_unless($user->isAdmin(), 403, 'Only admin can create company profile.');
    }

    public function hasOwnedCompany(User $user): bool
    {
        return $this->companies->ownerHasCompany($user);
    }

    public function create(User $user, CompanyData $data): ?Company
    {
        $this->authorizeCreate($user);

        if ($this->companies->ownerHasCompany($user)) {
            return null;
        }

        return DB::transaction(function () use ($user, $data) {
            $payload = $data->toArray();
            $payload['created_by'] = $user->id;
            $company = $this->companies->create($payload);
            $this->leavePolicy->seedCompanyLeaveTypes($company);

            return $company;
        });
    }

    public function update(User $user, Company $company, CompanyData $data): void
    {
        $this->authorizeCompanyAccess($user, $company);
        $this->companies->update($company, $data->toArray());
    }

    public function delete(User $user, Company $company, DeleteCompanyData $data): void
    {
        abort_unless($user->isSuperAdmin(), 403, 'Only superadmin can delete company.');
        $this->companies->delete($company);
    }

    public function authorizeCompanyAccess(User $user, Company $company): void
    {
        if ($user->isSuperAdmin()) {
            abort(403, 'Superadmin can view company but cannot edit company-specific data.');
        }

        if (! $user->isAdmin() || (int) $company->created_by !== (int) $user->id) {
            abort(403, 'You cannot access this company.');
        }
    }
}
