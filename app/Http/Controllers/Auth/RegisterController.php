<?php

namespace App\Http\Controllers\Auth;

use App\DTO\Auth\RegisterData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\RegisterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request, RegisterService $service): RedirectResponse
    {
        $service->register(RegisterData::fromRequest($request));

        return redirect()->route('login')->with('status', 'Registration successful. Please log in to continue.');
    }
}
