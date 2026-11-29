<?php

namespace App\Http\Controllers;

use App\DTO\AuditLogIndexQueryData;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function __construct(private readonly AuditLogService $service) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isAdmin(), 403, 'Only admin can view audit logs.');

        $data = AuditLogIndexQueryData::fromRequest($request);
        $auditLogs = $this->service->paginateForUser($data->userId);

        return view('audit_logs.index', compact('auditLogs'));
    }
}
