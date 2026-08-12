<?php

namespace Database\Seeders;

use App\Enums\GovOrganizationStatus;
use App\Enums\JurisdictionType;
use App\Models\CategoryDepartmentMap;
use App\Models\Department;
use App\Models\GovOrganization;
use App\Models\Jurisdiction;
use App\Models\Municipality;
use App\Models\ReportCategory;
use Illuminate\Database\Seeder;

class GovernmentStructureSeeder extends Seeder
{
    public function run(): void
    {
        $organization = GovOrganization::query()->where('slug', 'bengaluru-municipal')->first();
        $municipality = $organization
            ? Municipality::query()->where('gov_organization_id', $organization->id)->where('slug', 'bengaluru')->first()
            : null;

        if ($organization === null || $municipality === null) {
            return;
        }

        $roads = Department::query()->updateOrCreate(
            ['gov_organization_id' => $organization->id, 'slug' => 'roads'],
            [
                'municipality_id' => $municipality->id,
                'name' => 'Roads Department',
                'description' => 'Road maintenance and pothole remediation.',
                'status' => GovOrganizationStatus::Active,
            ],
        );

        $sanitation = Department::query()->updateOrCreate(
            ['gov_organization_id' => $organization->id, 'slug' => 'sanitation'],
            [
                'municipality_id' => $municipality->id,
                'name' => 'Sanitation Department',
                'status' => GovOrganizationStatus::Active,
            ],
        );

        $water = Department::query()->updateOrCreate(
            ['gov_organization_id' => $organization->id, 'slug' => 'water'],
            [
                'municipality_id' => $municipality->id,
                'name' => 'Water Department',
                'status' => GovOrganizationStatus::Active,
            ],
        );

        $ward = Jurisdiction::query()->updateOrCreate(
            ['municipality_id' => $municipality->id, 'slug' => 'ward-1'],
            [
                'name' => 'Ward 1',
                'jurisdiction_type' => JurisdictionType::Ward,
                'center_latitude' => 12.9716,
                'center_longitude' => 77.5946,
                'radius_meters' => 3000,
                'status' => GovOrganizationStatus::Active,
            ],
        );

        $roads->jurisdictions()->syncWithoutDetaching([$ward->id]);

        $pothole = ReportCategory::query()->where('slug', 'pothole')->first();
        if ($pothole !== null) {
            CategoryDepartmentMap::query()->updateOrCreate(
                [
                    'report_category_id' => $pothole->id,
                    'department_id' => $roads->id,
                    'municipality_id' => $municipality->id,
                ],
                ['is_primary' => true],
            );
        }
    }
}
