<?php

namespace App\Models;

use App\Enums\AuthProviderType;
use App\Enums\UserStatus;
use App\Models\Concerns\HasPublicUuid;
use App\Support\Rbac\AdminPermission;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'phone', 'password', 'status', 'email_verified_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasPublicUuid, HasRoles, Notifiable, SoftDeletes;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => UserStatus::class,
        ];
    }

    public function authProviders(): HasMany
    {
        return $this->hasMany(AuthProvider::class);
    }

    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function reputation(): HasOne
    {
        return $this->hasOne(UserReputation::class);
    }

    public function hasProvider(AuthProviderType $provider): bool
    {
        return $this->authProviders()
            ->where('provider', $provider->value)
            ->exists();
    }

    public function allowsLogin(): bool
    {
        return $this->status->allowsLogin();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin'
            && $this->allowsLogin()
            && $this->hasPermissionTo(AdminPermission::ACCESS, 'admin');
    }

    public function hasAdminAccess(): bool
    {
        return $this->hasPermissionTo(AdminPermission::ACCESS, 'admin');
    }

    public function assignAdminRole(string|array $roles): self
    {
        $roles = is_array($roles) ? $roles : [$roles];

        foreach ($roles as $role) {
            $this->assignRole(Role::findByName($role, 'admin'));
        }

        return $this;
    }
}
