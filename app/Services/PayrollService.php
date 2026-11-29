<?php

namespace App\Services;

use App\Repositories\PayrollRepository;

class PayrollService
{
    public function __construct(private readonly PayrollRepository $repository) {}

    public function paginateForUser(int $userId): mixed
    {
        $companyId = $this->repository->companyIdForUser($userId);

        return $this->repository->paginateForCompanyId((int) $companyId);
    }
}
