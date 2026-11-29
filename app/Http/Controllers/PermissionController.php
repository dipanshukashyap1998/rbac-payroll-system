<?php

namespace App\Http\Controllers;

use App\DTO\PermissionStoreData;
use App\DTO\PermissionUpdateData;
use App\Http\Requests\PermissionStoreRequest;
use App\Http\Requests\PermissionUpdateRequest;
use App\Models\Permission;
use App\Repositories\PermissionRepository;
use App\Services\PermissionManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PermissionController extends Controller
{
    public function __construct(
        private readonly PermissionRepository $repository,
        private readonly PermissionManagementService $service,
    ) {}

    public function index(): View
    {
        $permissions = $this->repository->paginate();

        return view('permissions.index', compact('permissions'));
    }

    public function create(): View
    {
        return view('permissions.create');
    }

    public function store(PermissionStoreRequest $request): RedirectResponse
    {
        $this->service->store(PermissionStoreData::fromRequest($request));

        return redirect()->route('permissions.index')->with('status', 'Permission created successfully.');
    }

    public function edit(Permission $permission): View
    {
        return view('permissions.edit', compact('permission'));
    }

    public function update(PermissionUpdateRequest $request, Permission $permission): RedirectResponse
    {
        $this->service->update($permission, PermissionUpdateData::fromRequest($request));

        return redirect()->route('permissions.index')->with('status', 'Permission updated successfully.');
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        $this->service->delete($permission);

        return redirect()->route('permissions.index')->with('status', 'Permission deleted successfully.');
    }
}
