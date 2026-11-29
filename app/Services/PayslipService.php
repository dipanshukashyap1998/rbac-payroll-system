<?php

namespace App\Services;

use App\Repositories\PayrollRepository;
use App\Repositories\PayslipRepository;

class PayslipService
{
    public function __construct(
        private readonly PayslipRepository $payslips,
        private readonly PayrollRepository $companies,
    ) {}

    public function paginateForAdmin(int $userId): mixed
    {
        $companyId = $this->companies->companyIdForUser($userId);

        return $this->payslips->paginateForAdmin((int) $companyId);
    }

    public function employeePayslips(?int $employeeId): mixed
    {
        return $this->payslips->employeePayslips($employeeId);
    }

    public function findWithRelations(int $payslipId): mixed
    {
        return $this->payslips->findWithRelations($payslipId);
    }

    public function companyIdForUser(int $userId): ?int
    {
        return $this->companies->companyIdForUser($userId);
    }

    public function latestSalaryAssignment(mixed $payslip): mixed
    {
        return $this->payslips->latestSalaryAssignment($payslip);
    }
}
