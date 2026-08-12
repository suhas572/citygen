<?php

namespace App\Filament\Resources\Configuration\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AppSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')
                    ->required()
                    ->maxLength(255)
                    ->disabledOn('edit'),
                Select::make('group')
                    ->options([
                        'platform' => 'Platform',
                        'navigation' => 'Navigation',
                        'rewards' => 'Rewards',
                        'general' => 'General',
                    ])
                    ->required(),
                KeyValue::make('value')
                    ->required()
                    ->columnSpanFull(),
                Checkbox::make('is_public')
                    ->label('Expose on /config'),
            ]);
    }
}
