<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Government\StoreGovOrganizationRequest;
use App\Http\Requests\Government\StoreMunicipalityRequest;
use App\Http\Requests\Government\UpdateGovOrganizationRequest;
use App\Http\Resources\GovOrganizationResource;
use App\Http\Resources\MunicipalityResource;
use App\Models\GovOrganization;
use App\Models\Municipality;
use App\Services\Government\GovOrganizationService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

class GovOrganizationController extends Controller
{
    public function index(GovOrganizationService $organizations): JsonResponse
    {
        return ApiResponse::success(
            GovOrganizationResource::collection($organizations->listActive()),
        );
    }

    public function store(
        StoreGovOrganizationRequest $request,
        GovOrganizationService $organizations,
    ): JsonResponse {
        $organization = $organizations->createOrganization(
            $request->user(),
            $request->validated(),
        );

        return ApiResponse::success(
            new GovOrganizationResource($organization),
            status: 201,
        );
    }

    public function show(GovOrganization $organization): JsonResponse
    {
        $organization->load('municipalities');

        return ApiResponse::success(new GovOrganizationResource($organization));
    }

    public function update(
        UpdateGovOrganizationRequest $request,
        GovOrganization $organization,
        GovOrganizationService $organizations,
    ): JsonResponse {
        $updated = $organizations->updateOrganization(
            $request->user(),
            $organization,
            $request->validated(),
        );

        return ApiResponse::success(new GovOrganizationResource($updated));
    }

    public function archive(
        GovOrganization $organization,
        GovOrganizationService $organizations,
    ): JsonResponse {
        $archived = $organizations->archiveOrganization(
            request()->user(),
            $organization,
        );

        return ApiResponse::success(new GovOrganizationResource($archived));
    }

    public function storeMunicipality(
        StoreMunicipalityRequest $request,
        GovOrganization $organization,
        GovOrganizationService $organizations,
    ): JsonResponse {
        $municipality = $organizations->createMunicipality(
            $request->user(),
            $organization,
            $request->validated(),
        );

        return ApiResponse::success(
            new MunicipalityResource($municipality),
            status: 201,
        );
    }
}
