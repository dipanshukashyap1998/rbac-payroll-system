<?php

namespace App\Http\Controllers;

use App\DTO\LeaveTypeStoreData;
use App\DTO\LeaveTypeUpdateData;
use App\Http\Requests\LeaveTypeStoreRequest;
use App\Http\Requests\LeaveTypeUpdateRequest;
use App\Models\LeaveType;
use App\Repositories\LeaveTypeRepository;
use App\Services\LeaveTypeManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveTypeController extends Controller
{
    public function __construct(
        private readonly LeaveTypeRepository $repository,
        private readonly LeaveTypeManagementService $service,
    ) {}

    public function index(Request $request): View
    {
        $companyId = $request->user()->ownedCompany()->value('id');

        $leaveTypes = $this->repository->forCompany((int) $companyId);

        return view('leave_types.index', compact('leaveTypes'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403, 'Only admin can manage leave types.');

        return view('leave_types.create');
    }

    public function store(LeaveTypeStoreRequest $request): RedirectResponse
    {
        $leaveType = $this->service->store($request->user(), LeaveTypeStoreData::fromRequest($request));

        return redirect()->route('leave-types.index')->with('status', "{$leaveType->name} created successfully.");
    }

    public function edit(Request $request, LeaveType $leaveType): View
    {
        $this->service->authorize($request->user(), $leaveType);

        return view('leave_types.edit', compact('leaveType'));
    }

    public function update(LeaveTypeUpdateRequest $request, LeaveType $leaveType): RedirectResponse
    {
        $this->service->authorize($request->user(), $leaveType);
        $this->service->update($leaveType, LeaveTypeUpdateData::fromRequest($request));

        return redirect()->route('leave-types.index')->with('status', 'Leave type updated successfully.');
    }

    public function destroy(Request $request, LeaveType $leaveType): RedirectResponse
    {
        $this->service->authorize($request->user(), $leaveType);
        $this->service->delete($leaveType);

        return redirect()->route('leave-types.index')->with('status', 'Leave type deleted successfully.');
    }
}
