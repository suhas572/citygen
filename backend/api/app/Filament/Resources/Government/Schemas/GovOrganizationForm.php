<?php

namespace App\Filament\Resources\Government\Schemas;

use App\Enums\GovOrganizationType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class GovOrganizationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state, callable $set, callable $get): void {
                        if (filled($get('slug'))) {
                            return;
                        }

                        $set('slug', Str::slug((string) $state));
                    }),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->alphaDash()
                    ->unique(ignoreRecord: true),
                Select::make('org_type')
                    ->options(collect(GovOrganizationType::cases())->mapWithKeys(
                        fn (GovOrganizationType $type) => [$type->value => ucfirst($type->value)]
                    )->all())
                    ->required(),
                TextInput::make('contact_email')
                    ->email()
                    ->maxLength(255),
                TextInput::make('contact_phone')
                    ->maxLength(32),
                TextInput::make('website')
                    ->url()
                    ->maxLength(255),
                Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
