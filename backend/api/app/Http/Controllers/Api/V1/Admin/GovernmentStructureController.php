<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryDepartmentMapResource;
use App\Http\Resources\DepartmentResource;
use App\Http\Resources\GovOfficerResource;
use App\Http\Resources\JurisdictionResource;
use App\Models\Department;
use App\Models\GovOrganization;
use App\Models\Jurisdiction;
use App\Models\Municipality;
use App\Models\ReportCategory;
use App\Services\Government\GovernmentStructureService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GovernmentStructureController extends Controller
{
    public function indexDepartments(
        Request $request,
        GovernmentStructureService $structure,
    ): JsonResponse {
        $organization = null;
        if ($request->filled('organization_uuid')) {
            $organization = GovOrganization::query()
                ->where('uuid', $request->string('organization_uuid'))
                ->firstOrFail();
        }

        return ApiResponse::success(
            DepartmentResource::collection($structure->listDepartments($organization)),
        );
    }

    public function storeDepartment(
        Request $request,
        GovernmentStructureService $structure,
    ): JsonResponse {
        $validated = $request->validate([
            'organization_uuid' => ['required', 'uuid'],
            'municipality_uuid' => ['nullable', 'uuid'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash'],
            'description' => ['nullable', 'string', 'max:2000'],
            'contact_email' => ['nullable', 'email', 'max:255'],
        ]);

        $organization = GovOrganization::query()
            ->where('uuid', $validated['organization_uuid'])
            ->firstOrFail();

        $municipalityId = null;
        if (isset($validated['municipality_uuid'])) {
            $municipalityId = Municipality::query()
                ->where('uuid', $validated['municipality_uuid'])
                ->value('id');
        }

        $department = $structure->createDepartment($request->user(), [
            'gov_organization_id' => $organization->id,
            'municipality_id' => $municipalityId,
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?? null,
            'description' => $validated['description'] ?? null,
            'contact_email' => $validated['contact_email'] ?? null,
        ]);

        return ApiResponse::success(new DepartmentResource($department), status: 201);
    }

    public function storeJurisdiction(
        Request $request,
        Municipality $municipality,
        GovernmentStructureService $structure,
    ): JsonResponse {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash'],
            'jurisdiction_type' => ['nullable', 'string', 'in:zone,ward,area'],
            'center_latitude' => ['nullable', 'numeric'],
            'center_longitude' => ['nullable', 'numeric'],
            'radius_meters' => ['nullable', 'integer', 'min:1'],
        ]);

        $jurisdiction = $structure->createJurisdiction(
            $request->user(),
            $municipality,
            $validated,
        );

        return ApiResponse::success(new JurisdictionResource($jurisdiction), status: 201);
    }

    public function linkJurisdiction(
        Request $request,
        Department $department,
        Jurisdiction $jurisdiction,
        GovernmentStructureService $structure,
    ): JsonResponse {
        $structure->linkDepartmentJurisdiction($request->user(), $department, $jurisdiction);

        return ApiResponse::success([
            'department_uuid' => $department->uuid,
            'jurisdiction_uuid' => $jurisdiction->uuid,
        ]);
    }

    public function assignOfficer(
        Request $request,
        GovernmentStructureService $structure,
    ): JsonResponse {
        $validated = $request->validate([
            'department_uuid' => ['required', 'uuid'],
            'user_uuid' => ['required', 'uuid'],
            'role' => ['nullable', 'string', 'in:officer,supervisor,department_admin'],
        ]);

        $departmentId = Department::query()
            ->where('uuid', $validated['department_uuid'])
            ->value('id');

        abort_if($departmentId === null, 404);

        $officer = $structure->assignOfficer($request->user(), [
            'department_id' => $departmentId,
            'user_uuid' => $validated['user_uuid'],
            'role' => $validated['role'] ?? null,
        ]);

        return ApiResponse::success(new GovOfficerResource($officer), status: 201);
    }

    public function storeCategoryMap(
        Request $request,
        GovernmentStructureService $structure,
    ): JsonResponse {
        $validated = $request->validate([
            'category_uuid' => ['required', 'uuid'],
            'department_uuid' => ['required', 'uuid'],
            'municipality_uuid' => ['nullable', 'uuid'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        $departmentId = Department::query()
            ->where('uuid', $validated['department_uuid'])
            ->value('id');

        abort_if($departmentId === null, 404);

        $municipalityId = null;
        if (isset($validated['municipality_uuid'])) {
            $municipalityId = Municipality::query()
                ->where('uuid', $validated['municipality_uuid'])
                ->value('id');
        }

        $map = $structure->mapCategoryToDepartment($request->user(), [
            'category_uuid' => $validated['category_uuid'],
            'department_id' => $departmentId,
            'municipality_id' => $municipalityId,
            'is_primary' => $validated['is_primary'] ?? true,
        ]);

        return ApiResponse::success(new CategoryDepartmentMapResource($map), status: 201);
    }

    public function resolveCategoryRouting(
        Request $request,
        GovernmentStructureService $structure,
    ): JsonResponse {
        $validated = $request->validate([
            'category_slug' => ['required', 'string'],
            'municipality_uuid' => ['nullable', 'uuid'],
        ]);

        $category = ReportCategory::query()
            ->where('slug', $validated['category_slug'])
            ->firstOrFail();

        $municipality = isset($validated['municipality_uuid'])
            ? Municipality::query()->where('uuid', $validated['municipality_uuid'])->first()
            : null;

        $department = $structure->resolveDepartmentForCategory($category, $municipality);

        return ApiResponse::success([
            'category_slug' => $category->slug,
            'department' => $department !== null ? new DepartmentResource($department) : null,
        ]);
    }
}
