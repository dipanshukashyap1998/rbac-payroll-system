<?php

namespace App\Http\Controllers;

use App\DTO\SalaryStructureStoreData;
use App\DTO\SalaryStructureUpdateData;
use App\Http\Requests\SalaryStructureStoreRequest;
use App\Http\Requests\SalaryStructureUpdateRequest;
use App\Models\SalaryStructure;
use App\Repositories\SalaryStructureRepository;
use App\Services\SalaryStructureManagementService;
use App\Services\SalaryViewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalaryController extends Controller
{
    public function __construct(
        private readonly SalaryStructureRepository $repository,
        private readonly SalaryStructureManagementService $service,
        private readonly SalaryViewService $viewService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isEmployee()) {
            $salaryAssignment = $this->repository->employeeAssignment($user);
            $latestPayroll = $this->repository->latestPayroll($user);
            $salaryBreakdown = $salaryAssignment
                ? $this->viewService->buildBreakdown($user->employeeProfile, $salaryAssignment, $latestPayroll)
                : null;

            return view('salary_structures.employee', compact('salaryAssignment', 'salaryBreakdown'));
        }

        $companyId = (int) $user->ownedCompany()->value('id');
        $salaryStructures = $this->repository->paginateForCompany($companyId);

        return view('salary_structures.index', compact('salaryStructures'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403, 'Only admin can create salary structures.');

        return view('salary_structures.create');
    }

    public function store(SalaryStructureStoreRequest $request): RedirectResponse
    {
        $this->service->store($request->user(), SalaryStructureStoreData::fromRequest($request));

        return redirect()->route('salary-structures.index')->with('status', 'Salary structure created successfully.');
    }

    public function edit(Request $request, SalaryStructure $salaryStructure): View
    {
        $this->service->authorize($request->user(), $salaryStructure);

        return view('salary_structures.edit', compact('salaryStructure'));
    }

    public function update(SalaryStructureUpdateRequest $request, SalaryStructure $salaryStructure): RedirectResponse
    {
        $this->service->authorize($request->user(), $salaryStructure);
        $this->service->update($salaryStructure, SalaryStructureUpdateData::fromRequest($request));

        return redirect()->route('salary-structures.index')->with('status', 'Salary structure updated successfully.');
    }

    public function destroy(Request $request, SalaryStructure $salaryStructure): RedirectResponse
    {
        $this->service->authorize($request->user(), $salaryStructure);
        $this->service->delete($salaryStructure);

        return redirect()->route('salary-structures.index')->with('status', 'Salary structure deleted successfully.');
    }
}
