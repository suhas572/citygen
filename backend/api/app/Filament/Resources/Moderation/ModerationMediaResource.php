<?php

namespace App\Filament\Resources\Moderation;

use App\Enums\MediaModerationState;
use App\Enums\ModerationDecision;
use App\Filament\Concerns\AuthorizesAdminAccess;
use App\Filament\Resources\Moderation\Pages\ListModerationMedia;
use App\Models\ReportMedia;
use App\Services\Moderation\ModerationService;
use App\Support\Rbac\AdminPermission;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ModerationMediaResource extends Resource
{
    use AuthorizesAdminAccess;

    protected static ?string $model = ReportMedia::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $navigationLabel = 'Media Queue';

    protected static ?string $modelLabel = 'Media';

    protected static ?int $navigationSort = 5;

    protected static ?string $slug = 'moderation/media';

    public static function getNavigationGroup(): ?string
    {
        return 'Moderation';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('media_type')
                    ->badge(),
                TextColumn::make('moderation_state')
                    ->badge()
                    ->color(fn (MediaModerationState $state): string => match ($state) {
                        MediaModerationState::Pending => 'warning',
                        MediaModerationState::Flagged => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('report.uuid')
                    ->label('Report'),
                TextColumn::make('uploader.name')
                    ->label('Uploader'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('approve')
                    ->color('success')
                    ->icon('heroicon-o-check')
                    ->requiresConfirmation()
                    ->action(fn (ReportMedia $record, ModerationService $moderation) => $moderation->moderateMedia(
                        Auth::guard('admin')->user(),
                        $record,
                        ModerationDecision::Approve,
                    )),
                Action::make('reject')
                    ->color('danger')
                    ->icon('heroicon-o-x-mark')
                    ->requiresConfirmation()
                    ->action(fn (ReportMedia $record, ModerationService $moderation) => $moderation->moderateMedia(
                        Auth::guard('admin')->user(),
                        $record,
                        ModerationDecision::Reject,
                    )),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListModerationMedia::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['report', 'uploader'])
            ->whereIn('moderation_state', [
                MediaModerationState::Pending,
                MediaModerationState::Flagged,
            ]);
    }

    public static function canViewAny(): bool
    {
        return static::adminCan(AdminPermission::REPORTS_MODERATE);
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
