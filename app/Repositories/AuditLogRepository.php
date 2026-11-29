<?php

namespace App\Repositories;

use App\Models\AuditLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AuditLogRepository
{
    public function paginateForCompany(int $userId, int $companyId, int $perPage = 20): LengthAwarePaginator
    {
        return AuditLog::query()
            ->with('user')
            ->where(function ($query) use ($companyId, $userId) {
                $query->where('user_id', $userId)
                    ->orWhereHas('user.userRoles', fn ($roleQuery) => $roleQuery->where('company_id', $companyId));
            })
            ->latest()
            ->paginate($perPage);
    }
}
