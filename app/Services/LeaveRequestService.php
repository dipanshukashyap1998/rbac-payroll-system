<?php

namespace App\Services;

use App\DTO\LeaveRequestStoreData;
use App\Models\LeaveRequest;
use App\Repositories\LeaveRequestRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LeaveRequestService
{
    public function __construct(
        private readonly LeaveRequestRepository $repository,
        private readonly LeavePolicyService $leavePolicyService,
    ) {}

    public function indexForUser(int $userId, ?string $monthInput): array
    {
        $employee = $this->repository->findEmployee($userId);
        $leaveYear = (int) now()->year;

        if ($employee) {
            $monthStart = $this->resolveCalendarMonth($monthInput);

            return [
                'leaveRequests' => $this->repository->employeeRequests($employee->id),
                'leaveTypes' => $this->repository->activeLeaveTypes($employee->company_id),
                'balances' => $this->repository->balances($employee->id, $leaveYear),
                'isEmployeeView' => true,
                'leaveYear' => $leaveYear,
                'leaveCalendar' => $this->buildLeaveCalendar($employee, $monthStart),
            ];
        }

        $companyId = $this->repository->findUserCompanyId($userId);

        return [
            'leaveRequests' => $this->repository->companyRequests($companyId),
            'leaveTypes' => $this->repository->leaveTypes($companyId),
            'balances' => collect(),
            'isEmployeeView' => false,
            'leaveYear' => $leaveYear,
        ];
    }

    public function createForEmployee(int $userId, ?string $monthInput): array
    {
        $employee = $this->repository->findEmployee($userId);
        abort_unless($employee, 403, 'Only employees can request leave.');

        $monthStart = $this->resolveCalendarMonth($monthInput);
        $leaveYear = (int) now()->year;

        return [
            'leaveTypes' => $this->repository->activeLeaveTypes($employee->company_id),
            'balances' => $this->repository->balances($employee->id, $leaveYear),
            'leaveYear' => $leaveYear,
            'leaveCalendar' => $this->buildLeaveCalendar($employee, $monthStart),
        ];
    }

    public function store(int $userId, LeaveRequestStoreData $data): LeaveRequest
    {
        $employee = $this->repository->findEmployee($userId);
        abort_unless($employee, 403, 'Only employees can request leave.');

        $leaveType = $this->repository->findLeaveTypeForCompany($data->leaveTypeId, $employee->company_id);
        $startDate = Carbon::parse($data->startDate);
        $endDate = Carbon::parse($data->endDate);
        $daysRequested = $this->leavePolicyService->calculateRequestedDays(
            $startDate, $endDate, $data->sessionStart, $data->sessionEnd
        );
        $leaveYear = (int) $startDate->year;
        $this->leavePolicyService->ensureEmployeeBalances($employee, $leaveYear);
        $balance = $this->repository->findBalance($employee->id, $leaveType->id, $leaveYear);
        $available = $this->leavePolicyService->availableBalance($employee, $leaveType, $leaveYear);

        if ($leaveType->is_paid && $daysRequested > $available) {
            throw ValidationException::withMessages([
                'leave_type_id' => "Only {$available} day(s) are available for this leave type.",
            ]);
        }

        return DB::transaction(function () use ($employee, $leaveType, $data, $startDate, $endDate, $daysRequested, $balance) {
            $status = $leaveType->requires_approval ? 'pending' : 'approved';
            $leaveRequest = $this->repository->create([
                'employee_id' => $employee->id,
                'leave_type_id' => $leaveType->id,
                'company_id' => $employee->company_id,
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'days_requested' => $daysRequested,
                'session_start' => $data->sessionStart,
                'session_end' => $data->sessionEnd,
                'reason' => $data->reason,
                'status' => $status,
            ]);

            if ($status === 'pending') {
                $balance->increment('pending_days', $daysRequested);
            } else {
                $balance->increment('used_days', $daysRequested);
            }

            return $leaveRequest;
        });
    }

    public function approve(int $userId, int $leaveRequestId): void
    {
        $leaveRequest = $this->repository->findOrFail($leaveRequestId);
        $companyId = $this->repository->findUserCompanyId($userId);
        abort_unless((int) $leaveRequest->company_id === (int) $companyId, 403, 'You cannot manage this leave request.');
        abort_unless($leaveRequest->status === 'pending', 422, 'Only pending requests can be approved.');
        $balance = $this->repository->findBalance(
            $leaveRequest->employee_id,
            $leaveRequest->leave_type_id,
            Carbon::parse($leaveRequest->start_date)->year
        );

        DB::transaction(function () use ($leaveRequest, $balance, $userId) {
            $balance->decrement('pending_days', $leaveRequest->days_requested);
            $balance->increment('used_days', $leaveRequest->days_requested);
            $leaveRequest->update([
                'status' => 'approved',
                'approved_by' => $userId,
                'decision_at' => now(),
                'rejection_reason' => null,
            ]);
        });
    }

    public function reject(int $userId, int $leaveRequestId, ?string $reason): void
    {
        $leaveRequest = $this->repository->findOrFail($leaveRequestId);
        $companyId = $this->repository->findUserCompanyId($userId);
        abort_unless((int) $leaveRequest->company_id === (int) $companyId, 403, 'You cannot manage this leave request.');
        abort_unless($leaveRequest->status === 'pending', 422, 'Only pending requests can be rejected.');
        $balance = $this->repository->findBalance(
            $leaveRequest->employee_id,
            $leaveRequest->leave_type_id,
            Carbon::parse($leaveRequest->start_date)->year
        );

        DB::transaction(function () use ($leaveRequest, $balance, $userId, $reason) {
            $balance->decrement('pending_days', $leaveRequest->days_requested);
            $leaveRequest->update([
                'status' => 'rejected',
                'approved_by' => $userId,
                'decision_at' => now(),
                'rejection_reason' => $reason,
            ]);
        });
    }

    private function resolveCalendarMonth(mixed $monthInput): Carbon
    {
        if (! $monthInput) {
            return now()->startOfMonth();
        }

        try {
            return Carbon::parse($monthInput)->startOfMonth();
        } catch (\Throwable) {
            return now()->startOfMonth();
        }
    }

    private function buildLeaveCalendar($employee, Carbon $monthStart): array
    {
        $monthEnd = $monthStart->copy()->endOfMonth();
        $periodStart = $monthStart->copy()->startOfWeek(Carbon::SUNDAY);
        $periodEnd = $monthEnd->copy()->endOfWeek(Carbon::SATURDAY);
        $requests = $this->repository->calendarRequests($employee?->id, $periodStart, $periodEnd);
        $days = [];
        $cursor = $periodStart->copy();

        while ($cursor->lte($periodEnd)) {
            $matches = $requests->filter(function (LeaveRequest $request) use ($cursor) {
                $start = Carbon::parse($request->start_date)->startOfDay();
                $end = Carbon::parse($request->end_date)->startOfDay();

                return $cursor->betweenIncluded($start, $end);
            })->values();

            $days[] = [
                'date' => $cursor->copy(),
                'is_current_month' => $cursor->month === $monthStart->month,
                'is_today' => $cursor->isToday(),
                'is_weekend' => $cursor->isWeekend(),
                'leave_items' => $matches->map(fn (LeaveRequest $request) => [
                    'type' => $request->leaveType?->name ?? 'Leave',
                    'status' => $request->status,
                ])->all(),
            ];
            $cursor->addDay();
        }

        return [
            'month' => $monthStart->format('F Y'),
            'month_start' => $monthStart->toDateString(),
            'previous_month' => $monthStart->copy()->subMonthNoOverflow()->toDateString(),
            'next_month' => $monthStart->copy()->addMonthNoOverflow()->toDateString(),
            'days' => $days,
        ];
    }
}
