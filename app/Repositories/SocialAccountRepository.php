<?php

namespace App\Repositories;

use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SocialAccountRepository
{
    /**
     * @param  callable(): array<string, mixed>  $profileResolver
     * @param  callable(): ?string  $nameResolver
     */
    public function linkOrFindUser(string $provider, string $providerId, string $email, callable $profileResolver, callable $nameResolver): ?User
    {
        return DB::transaction(function () use ($provider, $providerId, $email, $profileResolver, $nameResolver) {
            $account = SocialAccount::query()
                ->with('user')
                ->where('provider_name', $provider)
                ->where('provider_id', $providerId)
                ->first();

            if ($account) {
                $account->forceFill($profileResolver())->save();

                return $account->user;
            }

            $user = User::query()->where('email', $email)->first();

            if (! $user) {
                return null;
            }

            SocialAccount::query()->updateOrCreate(
                [
                    'provider_name' => $provider,
                    'provider_id' => $providerId,
                ],
                array_merge(['user_id' => $user->id], $profileResolver()),
            );

            if (blank($user->name)) {
                $name = $nameResolver();

                if ($name) {
                    $user->forceFill(['name' => $name])->save();
                }
            }

            return $user;
        });
    }
}
