<?php

namespace App\Http\Controllers\Auth;

use App\DTO\Auth\SocialAuthData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SocialAuthRequest;
use App\Services\SocialAuthService;
use Illuminate\Http\RedirectResponse;

class SocialAuthController extends Controller
{
    public function redirect(SocialAuthRequest $request, SocialAuthService $service): RedirectResponse
    {
        $data = SocialAuthData::fromRequest($request);

        if (! $service->providerIsConfigured($data->provider)) {
            return back()->withErrors([
                'social' => ucfirst($data->provider).' login is not configured yet. Add its credentials in your environment file first.',
            ]);
        }

        return $service->redirect($data->provider);
    }

    public function callback(SocialAuthRequest $request, SocialAuthService $service): RedirectResponse
    {
        $data = SocialAuthData::fromRequest($request);

        if (! $service->providerIsConfigured($data->provider)) {
            return redirect()->route('login')->withErrors([
                'social' => ucfirst($data->provider).' login is not configured yet.',
            ]);
        }

        $result = $service->authenticate($data->provider, $request);

        if (! $result->successful()) {
            return redirect()->route('login')->withErrors([
                'social' => $result->error,
            ]);
        }

        return redirect()->intended(route('dashboard'))
            ->with('status', ucfirst($data->provider).' account connected successfully.');
    }
}
