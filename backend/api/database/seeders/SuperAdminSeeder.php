<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Rbac\AdminRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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
                'name' => 'CityGen Super Admin',
                'password' => Hash::make($password),
            ],
        );

        if (! $user->hasRole(AdminRole::SUPER_ADMIN, 'admin')) {
            $user->assignRole(AdminRole::SUPER_ADMIN);
        }
    }
}
