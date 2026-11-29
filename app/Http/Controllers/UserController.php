<?php

namespace App\Http\Controllers;

use App\DTO\DeleteUserData;
use App\DTO\StoreUserData;
use App\DTO\UpdateUserData;
use App\Http\Requests\DeleteUserRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly UserService $userService,
    ) {}

    public function index(): View
    {
        $users = $this->users->paginate();

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        $roles = $this->users->allowedRoles();
        $companies = $this->users->companies();

        return view('users.create', compact('roles', 'companies'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->userService->create(StoreUserData::fromRequest($request));

        return redirect()->route('users.index')->with('status', 'User created successfully.');
    }

    public function edit(User $user): View
    {
        $roles = $this->users->allowedRoles();
        $companies = $this->users->companies();
        $selectedRole = $this->users->currentRole($user);
        $selectedCompanyId = $this->users->selectedCompanyId($user);

        return view('users.edit', compact('user', 'roles', 'companies', 'selectedRole', 'selectedCompanyId'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->userService->update($user, UpdateUserData::fromRequest($request));

        return redirect()->route('users.index')->with('status', 'User updated successfully.');
    }

    public function destroy(DeleteUserRequest $request, User $user): RedirectResponse
    {
        $this->userService->delete($user, new DeleteUserData(
            actorId: (int) $request->user()->id,
            userId: (int) $user->id,
        ));

        return redirect()->route('users.index')->with('status', 'User deleted successfully.');
    }
}
