<?php

namespace App\Filament\Resources\ReportCategories\ReportCategories\Pages;

use App\Filament\Resources\ReportCategories\ReportCategories\ReportCategoryResource;
use App\Models\User;
use App\Services\Categories\CategoryService;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class EditReportCategory extends EditRecord
{
    protected static string $resource = ReportCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        /** @var User $actor */
        $actor = Auth::guard('admin')->user();

        return app(CategoryService::class)->update($actor, $record, $data);
    }
}
