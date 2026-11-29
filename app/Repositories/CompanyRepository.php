<?php

namespace App\Repositories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CompanyRepository
{
    public function paginateFor(User $user, int $perPage = 10): LengthAwarePaginator
    {
        $query = Company::query()->latest();

        if (! $user->isSuperAdmin()) {
            $query->where('created_by', $user->id);
        }

        return $query->paginate($perPage);
    }

    public function ownerHasCompany(User $user): bool
    {
        return $user->ownedCompany()->exists();
    }

    public function create(array $data): Company
    {
        return Company::query()->create($data);
    }

    public function update(Company $company, array $data): void
    {
        $company->update($data);
    }

    public function delete(Company $company): void
    {
        $company->delete();
    }
}
