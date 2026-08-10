<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\UserStatus;
use App\Models\Role;
use App\Models\User;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->tel()
                    ->maxLength(32),
                Select::make('status')
                    ->options(collect(UserStatus::cases())->mapWithKeys(
                        fn (UserStatus $status) => [$status->value => ucfirst($status->value)]
                    )->all())
                    ->required(),
                CheckboxList::make('admin_roles')
                    ->label('Admin roles')
                    ->options(fn (): array => Role::query()
                        ->where('guard_name', 'admin')
                        ->orderBy('name')
                        ->pluck('name', 'name')
                        ->all())
                    ->columns(2)
                    ->dehydrated(false)
                    ->afterStateHydrated(function (CheckboxList $component, ?User $record): void {
                        if ($record === null) {
                            return;
                        }

                        $component->state($record->getRoleNames('admin')->all());
                    }),
            ]);
    }
}
