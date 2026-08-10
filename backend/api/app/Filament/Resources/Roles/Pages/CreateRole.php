<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use App\Services\Admin\AuditLogService;
use Filament\Resources\Pages\CreateRecord;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['guard_name'] = 'admin';

        return $data;
    }

    protected function afterCreate(): void
    {
        app(AuditLogService::class)->record(
            action: 'role.created',
            entityType: $this->record::class,
            entityId: (string) $this->record->id,
            after: [
                'name' => $this->record->name,
                'permissions' => $this->record->permissions()->pluck('name')->all(),
            ],
            context: ['role' => $this->record->name],
        );
    }
}
