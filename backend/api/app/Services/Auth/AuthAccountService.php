<?php

namespace App\Services\Auth;

use App\Enums\AuthProviderType;
use App\Enums\UserStatus;
use App\Models\AuthProvider;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class AuthAccountService
{
    public function registerWithEmail(string $name, string $email, string $password): User
    {
        if (User::query()->where('email', $email)->exists()) {
            throw ValidationException::withMessages([
                'email' => ['An account with this email already exists.'],
            ]);
        }

        return DB::transaction(function () use ($name, $email, $password) {
            $user = User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'status' => UserStatus::Active,
            ]);

            $this->linkProvider($user, AuthProviderType::Email, $email);

            return $user;
        });
    }

    public function loginWithEmail(string $email, string $password): User
    {
        $user = User::query()->where('email', $email)->first();

        if ($user === null || $user->password === null || ! Hash::check($password, $user->getAuthPassword())) {
            throw ValidationException::withMessages([
                'email' => ['These credentials do not match our records.'],
            ]);
        }

        $this->ensureCanLogin($user);

        return $user;
    }

    public function findOrCreatePhoneUser(string $phone): User
    {
        $user = User::query()->where('phone', $phone)->first();

        if ($user !== null) {
            $this->ensureCanLogin($user);

            return $user;
        }

        return DB::transaction(function () use ($phone) {
            $user = User::query()->create([
                'name' => 'Citizen '.Str::substr($phone, -4),
                'phone' => $phone,
                'status' => UserStatus::Active,
            ]);

            $this->linkProvider($user, AuthProviderType::Phone, $phone);

            return $user;
        });
    }

    public function findOrCreateSocialUser(
        AuthProviderType $provider,
        string $providerUserId,
        ?string $email,
        ?string $name,
    ): User {
        $existingProvider = AuthProvider::query()
            ->where('provider', $provider)
            ->where('provider_user_id', $providerUserId)
            ->first();

        if ($existingProvider !== null) {
            $user = $existingProvider->user;
            $this->ensureCanLogin($user);

            return $user;
        }

        return DB::transaction(function () use ($provider, $providerUserId, $email, $name) {
            $user = null;

            if ($email !== null) {
                $user = User::query()->where('email', $email)->first();
            }

            if ($user === null) {
                $user = User::query()->create([
                    'name' => $name ?? 'CityGen Citizen',
                    'email' => $email,
                    'status' => UserStatus::Active,
                ]);
            }

            $this->linkProvider($user, $provider, $providerUserId);

            return $user;
        });
    }

    public function ensureCanLogin(User $user): void
    {
        if (! $user->allowsLogin()) {
            throw ValidationException::withMessages([
                'account' => ['This account is not permitted to sign in.'],
            ]);
        }
    }

    private function linkProvider(User $user, AuthProviderType $provider, string $providerUserId): void
    {
        AuthProvider::query()->firstOrCreate([
            'provider' => $provider,
            'provider_user_id' => $providerUserId,
        ], [
            'user_id' => $user->id,
        ]);
    }
}
