<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Models\Permission;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                CheckboxList::make('permissions')
                    ->relationship(
                        name: 'permissions',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn ($query) => $query->where('guard_name', 'admin'),
                    )
                    ->options(fn (): array => Permission::query()
                        ->where('guard_name', 'admin')
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->all())
                    ->columns(2)
                    ->searchable(),
            ]);
    }
}
