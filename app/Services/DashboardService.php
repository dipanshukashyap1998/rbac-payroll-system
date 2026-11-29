<?php

namespace App\Services;

use App\Repositories\DashboardRepository;
use Carbon\Carbon;

class DashboardService
{
    public function __construct(private readonly DashboardRepository $repository) {}

    public function requiresCompanySetup(int $userId): bool
    {
        $user = $this->repository->findUser($userId);

        return $user->isAdmin() && ! $user->ownedCompany()->exists();
    }

    public function dashboardForUser(int $userId): array
    {
        $user = $this->repository->findUser($userId);
        $modules = [];
        $stats = [];
        $growth = [];

        if ($user->isSuperAdmin()) {
            $modules = [
                ['label' => 'Companies', 'route' => route('companies.index'), 'icon' => 'apartment', 'description' => 'Review every company across the platform.'],
                ['label' => 'Roles', 'route' => route('roles.index'), 'icon' => 'security', 'description' => 'Adjust access architecture and policies.'],
                ['label' => 'Permissions', 'route' => route('permissions.index'), 'icon' => 'key', 'description' => 'Keep module permissions clean and auditable.'],
                ['label' => 'Users', 'route' => route('users.index'), 'icon' => 'group', 'description' => 'Inspect all accounts, roles, and company links.'],
            ];
            $counts = $this->repository->superAdminStats();
            $stats = [
                ['label' => 'Total users', 'value' => $counts['total_users'], 'icon' => 'group', 'tone' => 'teal'],
                ['label' => 'New users in 3 days', 'value' => $counts['new_users'], 'icon' => 'trending_up', 'tone' => 'amber'],
                ['label' => 'Companies onboarded', 'value' => $counts['companies'], 'icon' => 'domain', 'tone' => 'rose'],
                ['label' => 'Admins without company', 'value' => $counts['admins_without_company'], 'icon' => 'policy_alert', 'tone' => 'slate'],
            ];

            $dates = collect(range(2, 0))->map(fn (int $offset) => now()->subDays($offset)->startOfDay());
            $countsByDate = $this->repository->recentUsers()
                ->groupBy(fn ($dashboardUser) => $dashboardUser->created_at->toDateString());
            $growth = [
                'labels' => $dates->map(fn (Carbon $date) => $date->format('d M'))->values()->all(),
                'values' => $dates->map(fn (Carbon $date) => $countsByDate->get($date->toDateString(), collect())->count())->values()->all(),
            ];
        }

        if ($user->isAdmin()) {
            $modules = [
                ['label' => 'Company Profile', 'route' => route('companies.index'), 'icon' => 'apartment', 'description' => 'Manage the company profile and operational status.'],
                ['label' => 'Employees', 'route' => route('employees.index'), 'icon' => 'badge', 'description' => 'Maintain employee records and staffing data.'],
                ['label' => 'Salary Structures', 'route' => route('salary-structures.index'), 'icon' => 'account_balance_wallet', 'description' => 'Define compensation templates and policies.'],
                ['label' => 'Leaves', 'route' => route('leave-requests.index'), 'icon' => 'event_note', 'description' => 'Configure leave policies and review employee requests.'],
                ['label' => 'Payrolls', 'route' => route('payrolls.index'), 'icon' => 'receipt_long', 'description' => 'Review payroll cycles and run status.'],
                ['label' => 'Payslips', 'route' => route('payslips.index'), 'icon' => 'description', 'description' => 'Track published employee pay statements.'],
                ['label' => 'Audit Logs', 'route' => route('audit-logs.index'), 'icon' => 'history', 'description' => 'Follow sensitive actions in one timeline.'],
            ];
            $company = $user->ownedCompany()->first();
            $companyStats = $company ? $this->repository->companyStats((int) $company->id) : [
                'company' => null, 'employees' => 0, 'salary_structures' => 0, 'payroll_runs' => 0,
            ];
            $stats = [
                ['label' => 'My company', 'value' => $companyStats['company']->name ?? 'Pending setup', 'icon' => 'business_center', 'tone' => 'teal'],
                ['label' => 'Employees', 'value' => $companyStats['employees'], 'icon' => 'groups', 'tone' => 'amber'],
                ['label' => 'Salary structures', 'value' => $companyStats['salary_structures'], 'icon' => 'payments', 'tone' => 'rose'],
                ['label' => 'Payroll runs', 'value' => $companyStats['payroll_runs'], 'icon' => 'calendar_month', 'tone' => 'slate'],
            ];
        }

        if ($user->isEmployee()) {
            $modules = [
                ['label' => 'My Salary Structure', 'route' => route('salary-structures.index'), 'icon' => 'account_balance_wallet', 'description' => 'See your assigned compensation structure.'],
                ['label' => 'My Payslips', 'route' => route('payslips.index'), 'icon' => 'description', 'description' => 'Access your latest released payslips.'],
                ['label' => 'Leaves', 'route' => route('leave-requests.index'), 'icon' => 'event_note', 'description' => 'Track balances and submit leave applications.'],
            ];
            $stats = [
                ['label' => 'Role', 'value' => 'Employee', 'icon' => 'badge', 'tone' => 'teal'],
                ['label' => 'Company', 'value' => optional($user->employeeProfile?->company)->name ?? 'Not assigned', 'icon' => 'apartment', 'tone' => 'amber'],
                ['label' => 'Designation', 'value' => $user->employeeProfile?->designation ?? 'Not assigned', 'icon' => 'work', 'tone' => 'rose'],
            ];
        }

        return [
            'visibleModules' => collect($modules),
            'dashboardStats' => collect($stats),
            'userGrowth' => $growth,
        ];
    }
}
