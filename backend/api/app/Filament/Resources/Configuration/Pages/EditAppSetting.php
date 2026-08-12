<?php

namespace App\Filament\Resources\Configuration\Pages;

use App\Filament\Resources\Configuration\AppSettingResource;
use App\Services\Admin\AuditLogService;
use App\Services\Platform\AppSettingsService;
use Filament\Resources\Pages\EditRecord;

class EditAppSetting extends EditRecord
{
    protected static string $resource = AppSettingResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $before = $this->record->only(['key', 'value', 'is_public']);

        app(AuditLogService::class)->record(
            'settings.updated',
            $this->record::class,
            (string) $this->record->id,
            $before,
            $data,
        );

        return $data;
    }

    protected function afterSave(): void
    {
        app(AppSettingsService::class)->forgetCache();
    }
}
