<?php

namespace App\Filament\Resources\Moderation;

use App\Enums\MediaModerationState;
use App\Enums\ModerationDecision;
use App\Filament\Concerns\AuthorizesAdminAccess;
use App\Filament\Resources\Moderation\Pages\ListModerationComments;
use App\Models\ReportComment;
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

class ModerationCommentResource extends Resource
{
    use AuthorizesAdminAccess;

    protected static ?string $model = ReportComment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $navigationLabel = 'Comment Queue';

    protected static ?string $modelLabel = 'Comment';

    protected static ?int $navigationSort = 6;

    protected static ?string $slug = 'moderation/comments';

    public static function getNavigationGroup(): ?string
    {
        return 'Moderation';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('body')
                    ->limit(80)
                    ->wrap(),
                TextColumn::make('moderation_state')
                    ->badge()
                    ->color(fn (MediaModerationState $state): string => match ($state) {
                        MediaModerationState::Pending => 'warning',
                        MediaModerationState::Flagged => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('report.uuid')
                    ->label('Report'),
                TextColumn::make('author.name')
                    ->label('Author'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('approve')
                    ->color('success')
                    ->icon('heroicon-o-check')
                    ->requiresConfirmation()
                    ->action(fn (ReportComment $record, ModerationService $moderation) => $moderation->moderateComment(
                        Auth::guard('admin')->user(),
                        $record,
                        ModerationDecision::Approve,
                    )),
                Action::make('reject')
                    ->color('danger')
                    ->icon('heroicon-o-x-mark')
                    ->requiresConfirmation()
                    ->action(fn (ReportComment $record, ModerationService $moderation) => $moderation->moderateComment(
                        Auth::guard('admin')->user(),
                        $record,
                        ModerationDecision::Reject,
                    )),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListModerationComments::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['report', 'author'])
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
