<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReportCategoryResource;
use App\Services\Categories\CategoryService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(CategoryService $categories): JsonResponse
    {
        return ApiResponse::success(
            ReportCategoryResource::collection($categories->listForClient()),
        );
    }
}
