<?php

namespace Database\Seeders;

use App\Enums\AuthProviderType;
use App\Enums\UserStatus;
use App\Models\User;
use App\Support\Rbac\AdminRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('citygen.admin.super_admin_email');
        $password = config('citygen.admin.super_admin_password');

        if (! is_string($email) || $email === '' || ! is_string($password) || $password === '') {
            return;
        }

        $user = User::query()->firstOrCreate(
            ['email' => $email],
            [
                'uuid' => (string) Str::uuid(),
                'name' => 'CityGen Super Admin',
                'password' => $password,
                'status' => UserStatus::Active,
            ],
        );

        $user->authProviders()->firstOrCreate(
            ['provider' => AuthProviderType::Email->value],
            ['provider_user_id' => $email],
        );

        if (! $user->hasRole(AdminRole::SUPER_ADMIN, 'admin')) {
            $user->assignAdminRole(AdminRole::SUPER_ADMIN);
        }
    }
}
