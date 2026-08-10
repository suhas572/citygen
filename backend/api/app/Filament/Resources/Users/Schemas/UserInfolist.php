<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\UserStatus;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('uuid')
                    ->label('Public ID'),
                TextEntry::make('name'),
                TextEntry::make('email'),
                TextEntry::make('phone'),
                TextEntry::make('status')
                    ->badge()
                    ->formatStateUsing(fn (UserStatus $state): string => ucfirst($state->value)),
                TextEntry::make('roles.name')
                    ->label('Admin roles')
                    ->badge()
                    ->placeholder('Citizen only'),
                TextEntry::make('created_at')
                    ->dateTime(),
            ]);
    }
}
