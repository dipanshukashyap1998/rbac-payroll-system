<?php

namespace App\Http\Controllers\Auth;

use App\DTO\Auth\LoginCredentialsData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\LoginService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request, LoginService $service): RedirectResponse
    {
        $data = LoginCredentialsData::fromRequest($request);
        $user = $service->authenticate($data, $request->boolean('remember'), $request);

        if ($user) {
            if ($service->isAdminWithoutCompany($user)) {
                return redirect()->route('companies.create')
                    ->with('status', 'Create your company first to unlock the portal.');
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function destroy(Request $request, LoginService $service): RedirectResponse
    {
        $service->logout($request);

        return redirect()->route('login');
    }
}
