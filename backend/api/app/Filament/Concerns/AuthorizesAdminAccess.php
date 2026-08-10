<?php

namespace App\Filament\Concerns;

use Illuminate\Support\Facades\Auth;

trait AuthorizesAdminAccess
{
    protected static function adminUser()
    {
        return Auth::guard('admin')->user();
    }

    protected static function adminCan(string $permission): bool
    {
        return static::adminUser()?->can($permission) ?? false;
    }
}
