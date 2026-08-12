<?php

namespace App\Filament\Resources\Government\Pages;

use App\Filament\Resources\Government\GovOrganizationResource;
use App\Models\User;
use App\Services\Government\GovOrganizationService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CreateGovOrganization extends CreateRecord
{
    protected static string $resource = GovOrganizationResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        /** @var User $actor */
        $actor = Auth::guard('admin')->user();

        return app(GovOrganizationService::class)->createOrganization($actor, $data);
    }
}
