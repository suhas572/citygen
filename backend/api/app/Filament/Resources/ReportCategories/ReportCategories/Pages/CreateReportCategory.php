<?php

namespace App\Filament\Resources\ReportCategories\ReportCategories\Pages;

use App\Filament\Resources\ReportCategories\ReportCategories\ReportCategoryResource;
use App\Models\User;
use App\Services\Categories\CategoryService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CreateReportCategory extends CreateRecord
{
    protected static string $resource = ReportCategoryResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        /** @var User $actor */
        $actor = Auth::guard('admin')->user();

        return app(CategoryService::class)->create($actor, $data);
    }
}
