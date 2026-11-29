<?php

namespace App\Http\Controllers;

use App\DTO\DeleteEmployeeData;
use App\DTO\EmployeeData;
use App\Http\Requests\DeleteEmployeeRequest;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Repositories\EmployeeRepository;
use App\Services\EmployeeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function __construct(
        private readonly EmployeeRepository $employees,
        private readonly EmployeeService $employeeService,
    ) {}

    public function index(Request $request): View
    {
        $employees = $this->employees->paginateFor($request->user());

        return view('employees.index', compact('employees'));
    }

    public function create(Request $request): View
    {
        $this->employeeService->authorizeCreate($request->user());

        $users = $this->employees->users();

        return view('employees.create', compact('users'));
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $this->employeeService->create($request->user(), EmployeeData::fromStoreRequest($request));

        return redirect()->route('employees.index')->with('status', 'Employee created successfully.');
    }

    public function edit(Request $request, Employee $employee): View
    {
        $this->employeeService->authorizeEmployeeEdit($request->user(), $employee);

        $users = $this->employees->users();

        return view('employees.edit', compact('employee', 'users'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $this->employeeService->update($request->user(), $employee, EmployeeData::fromUpdateRequest($request));

        return redirect()->route('employees.index')->with('status', 'Employee updated successfully.');
    }

    public function destroy(DeleteEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $this->employeeService->delete(
            $request->user(),
            $employee,
            new DeleteEmployeeData(
                actorId: (int) $request->user()->id,
                employeeId: (int) $employee->id,
            ),
        );

        return redirect()->route('employees.index')->with('status', 'Employee deleted successfully.');
    }
}
