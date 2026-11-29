<?php

namespace App\Services;

use App\Repositories\AuditLogRepository;
use App\Repositories\PayrollRepository;

class AuditLogService
{
    public function __construct(
        private readonly AuditLogRepository $auditLogs,
        private readonly PayrollRepository $companies,
    ) {}

    public function paginateForUser(int $userId): mixed
    {
        $companyId = $this->companies->companyIdForUser($userId);

        return $this->auditLogs->paginateForCompany($userId, (int) $companyId);
    }
}
