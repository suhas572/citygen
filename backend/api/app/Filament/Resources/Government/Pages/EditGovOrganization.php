<?php

namespace App\Filament\Resources\Government\Pages;

use App\Filament\Resources\Government\GovOrganizationResource;
use App\Models\User;
use App\Services\Government\GovOrganizationService;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class EditGovOrganization extends EditRecord
{
    protected static string $resource = GovOrganizationResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        /** @var User $actor */
        $actor = Auth::guard('admin')->user();

        return app(GovOrganizationService::class)->updateOrganization($actor, $record, $data);
    }
}
