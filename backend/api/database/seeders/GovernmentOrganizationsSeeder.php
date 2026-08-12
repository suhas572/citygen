<?php

namespace Database\Seeders;

use App\Enums\GovOrganizationStatus;
use App\Enums\GovOrganizationType;
use App\Models\GovOrganization;
use App\Models\Municipality;
use Illuminate\Database\Seeder;

class GovernmentOrganizationsSeeder extends Seeder
{
    public function run(): void
    {
        $organization = GovOrganization::query()->updateOrCreate(
            ['slug' => 'bengaluru-municipal'],
            [
                'name' => 'Bengaluru Municipal Corporation',
                'org_type' => GovOrganizationType::Municipal,
                'status' => GovOrganizationStatus::Active,
                'contact_email' => 'civic@bengaluru.example',
                'description' => 'Sample municipal government organization for CityGen demos.',
            ],
        );

        Municipality::query()->updateOrCreate(
            [
                'gov_organization_id' => $organization->id,
                'slug' => 'bengaluru',
            ],
            [
                'name' => 'Bengaluru',
                'city_name' => 'Bengaluru',
                'state_name' => 'Karnataka',
                'country_code' => 'IN',
                'status' => GovOrganizationStatus::Active,
            ],
        );
    }
}
