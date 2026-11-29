<?php

namespace App\Services;

use App\DTO\Auth\LoginCredentialsData;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginService
{
    public function __construct(private readonly UserRepository $users) {}

    public function authenticate(LoginCredentialsData $data, bool $remember, Request $request): ?User
    {
        if (! Auth::attempt([
            'email' => $data->email,
            'password' => $data->password,
        ], $remember)) {
            return null;
        }

        $request->session()->regenerate();

        return $request->user();
    }

    public function isAdminWithoutCompany(User $user): bool
    {
        return $this->users->isAdminWithoutCompany($user);
    }

    public function logout(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
