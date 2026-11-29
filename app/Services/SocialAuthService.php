<?php

namespace App\Services;

use App\DTO\Auth\SocialLoginResultData;
use App\Repositories\SocialAccountRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Throwable;

class SocialAuthService
{
    public function __construct(private readonly SocialAccountRepository $accounts) {}

    public function providerIsConfigured(string $provider): bool
    {
        $config = config('services.'.$provider, []);

        return filled($config['client_id'] ?? null)
            && filled($config['client_secret'] ?? null)
            && filled($config['redirect'] ?? null);
    }

    public function redirect(string $provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function authenticate(string $provider, Request $request): SocialLoginResultData
    {
        if (! $this->providerIsConfigured($provider)) {
            return SocialLoginResultData::failure('Google login is not configured yet.');
        }

        try {
            /** @var SocialiteUser $socialUser */
            $socialUser = Socialite::driver($provider)->user();
        } catch (InvalidStateException) {
            return SocialLoginResultData::failure('The social login session expired. Please try again.');
        } catch (Throwable $exception) {
            Log::warning('Social login failed.', [
                'provider' => $provider,
                'message' => $exception->getMessage(),
            ]);

            return SocialLoginResultData::failure('Unable to sign in with '.ucfirst($provider).' right now. Please try again.');
        }

        $providerId = (string) $socialUser->getId();
        $email = $socialUser->getEmail();

        if ($providerId === '') {
            return SocialLoginResultData::failure(ucfirst($provider).' did not return a valid account identifier.');
        }

        if (! $email) {
            return SocialLoginResultData::failure(ucfirst($provider).' did not return an email address. Enable email access for the app and try again.');
        }

        $user = $this->accounts->linkOrFindUser(
            provider: $provider,
            providerId: $providerId,
            email: $email,
            profileResolver: fn () => [
                'provider_email' => $socialUser->getEmail(),
                'provider_nickname' => $socialUser->getNickname(),
                'avatar' => $socialUser->getAvatar(),
                'token' => $socialUser->token ?? null,
                'refresh_token' => $socialUser->refreshToken ?? null,
                'token_expires_at' => isset($socialUser->expiresIn)
                    ? now()->addSeconds((int) $socialUser->expiresIn)
                    : null,
            ],
            nameResolver: fn () => $socialUser->getName(),
        );

        if (! $user) {
            return SocialLoginResultData::failure('No payroll account matches '.$email.'. Ask an administrator to create your user first.');
        }

        if (! $user->is_active) {
            return SocialLoginResultData::failure('Your account is inactive. Please contact an administrator.');
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return SocialLoginResultData::success($user);
    }
}
