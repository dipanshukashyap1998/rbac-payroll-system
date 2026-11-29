<?php

namespace App\Http\Controllers;

use App\DTO\LeaveRequestIndexQueryData;
use App\DTO\LeaveRequestRejectData;
use App\DTO\LeaveRequestStoreData;
use App\Http\Requests\RejectLeaveRequest;
use App\Http\Requests\StoreLeaveRequest;
use App\Services\LeaveRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function __construct(private readonly LeaveRequestService $leaveRequestService) {}

    public function index(Request $request): View
    {
        $data = LeaveRequestIndexQueryData::fromRequest($request);

        return view('leave_requests.index', $this->leaveRequestService->indexForUser(
            $data->userId,
            $data->month,
        ));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isEmployee(), 403, 'Only employees can request leave.');
        $data = LeaveRequestIndexQueryData::fromRequest($request);

        return view('leave_requests.create', $this->leaveRequestService->createForEmployee(
            $data->userId,
            $data->month,
        ));
    }

    public function store(StoreLeaveRequest $request): RedirectResponse
    {
        $requestUser = $request->user();
        abort_unless($requestUser->isEmployee(), 403, 'Only employees can request leave.');

        $leaveRequest = $this->leaveRequestService->store(
            (int) $requestUser->id,
            LeaveRequestStoreData::fromRequest($request),
        );

        return redirect()
            ->route('leave-requests.index')
            ->with('status', $leaveRequest->status === 'approved'
                ? 'Leave approved and recorded.'
                : 'Leave request submitted for approval.');
    }

    public function approve(Request $request, int $leaveRequest): RedirectResponse
    {
        $this->leaveRequestService->approve((int) $request->user()->id, $leaveRequest);

        return back()->with('status', 'Leave request approved.');
    }

    public function reject(RejectLeaveRequest $request, int $leaveRequest): RedirectResponse
    {
        $data = LeaveRequestRejectData::fromRequest($request);
        $this->leaveRequestService->reject((int) $request->user()->id, $leaveRequest, $data->rejectionReason);

        return back()->with('status', 'Leave request rejected.');
    }
}
