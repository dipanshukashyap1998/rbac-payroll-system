<?php

namespace App\Repositories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Collection;

class DashboardRepository
{
    public function findUser(int $userId): User
    {
        return User::query()->findOrFail($userId);
    }

    public function superAdminStats(): array
    {
        return [
            'total_users' => User::query()->count(),
            'new_users' => User::query()->where('created_at', '>=', now()->subDays(2)->startOfDay())->count(),
            'companies' => Company::query()->count(),
            'admins_without_company' => User::query()
                ->whereHas('roles', fn ($query) => $query->where('name', 'admin'))
                ->whereDoesntHave('ownedCompany')
                ->count(),
        ];
    }

    public function recentUsers(): Collection
    {
        return User::query()
            ->where('created_at', '>=', now()->subDays(2)->startOfDay())
            ->get();
    }

    public function companyStats(int $companyId): array
    {
        $company = Company::query()->find($companyId);

        return [
            'company' => $company,
            'employees' => $company?->employees()->count() ?? 0,
            'salary_structures' => $company?->salaryStructures()->count() ?? 0,
            'payroll_runs' => $company?->payrolls()->count() ?? 0,
        ];
    }
}
