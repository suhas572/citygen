<?php

namespace App\Filament\Resources\ReportCategories\ReportCategories\Schemas;

use App\Enums\NavigationImpact;
use App\Enums\ReportSeverity;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ReportCategoryForm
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
                    ->unique(ignoreRecord: true)
                    ->alphaDash(),
                TextInput::make('icon_key')
                    ->required()
                    ->maxLength(64),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->required(),
                Checkbox::make('is_enabled')
                    ->default(true),
                Checkbox::make('requires_media'),
                Select::make('default_severity')
                    ->options(collect(ReportSeverity::cases())->mapWithKeys(
                        fn (ReportSeverity $severity) => [$severity->value => ucfirst($severity->value)]
                    )->all())
                    ->required(),
                CheckboxList::make('allowed_severities')
                    ->options(collect(ReportSeverity::cases())->mapWithKeys(
                        fn (ReportSeverity $severity) => [$severity->value => ucfirst($severity->value)]
                    )->all())
                    ->columns(2)
                    ->required(),
                Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),
                TextInput::make('lifetime_hours')
                    ->numeric()
                    ->label('Lifetime (hours)'),
                TextInput::make('verification_interval_hours')
                    ->numeric()
                    ->label('Verification interval (hours)'),
                Select::make('navigation_impact')
                    ->options(collect(NavigationImpact::cases())->mapWithKeys(
                        fn (NavigationImpact $impact) => [$impact->value => ucfirst($impact->value)]
                    )->all())
                    ->required(),
            ]);
    }
}
