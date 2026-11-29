<?php

namespace App\Http\Controllers;

use App\DTO\RoleMatrixData;
use App\DTO\RoleUpdateData;
use App\Http\Requests\RoleMatrixRequest;
use App\Http\Requests\RoleUpdateRequest;
use App\Models\Role;
use App\Repositories\RoleRepository;
use App\Services\RoleManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function __construct(
        private readonly RoleRepository $repository,
        private readonly RoleManagementService $service,
    ) {}

    public function index(): View
    {
        $roles = $this->repository->paginate();

        return view('roles.index', compact('roles'));
    }

    public function create(): View
    {
        abort(403, 'Only three system roles are allowed: SuperAdmin, Admin, Employee.');
    }

    public function matrix(): View
    {
        $roles = $this->repository->matrixRoles();
        $permissions = $this->repository->permissionsInNameOrder();

        return view('roles.matrix', compact('roles', 'permissions'));
    }

    public function syncMatrix(RoleMatrixRequest $request): RedirectResponse
    {
        $this->service->syncMatrix(RoleMatrixData::fromRequest($request));

        return redirect()->route('roles.matrix')->with('status', 'Role permission matrix updated successfully.');
    }

    public function store(): RedirectResponse
    {
        abort(403, 'Only three system roles are allowed: SuperAdmin, Admin, Employee.');
    }

    public function edit(Role $role): View
    {
        abort_unless($this->repository->isAllowedRole($role), 404);
        $permissionGroups = $this->repository->permissionGroups();

        return view('roles.edit', compact('role', 'permissionGroups'));
    }

    public function update(RoleUpdateRequest $request, Role $role): RedirectResponse
    {
        $this->service->update($role, RoleUpdateData::fromRequest($request));

        return redirect()->route('roles.index')->with('status', 'Role updated successfully.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        return back()->withErrors(['role' => 'System roles cannot be deleted.']);
    }
}
