<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\CompanyResource;
use App\Http\Resources\JobVacancyResource;
use App\Services\AdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function __construct(
        protected AdminService $adminService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $stats = $this->adminService->getDashboardStats();

        return response()->json([
            'success' => true,
            'data' => [
                'counts' => $stats['counts'],
                'sector_stats' => $stats['sector_stats'],
                'province_stats' => $stats['province_stats'],
                'monthly_trends' => $stats['monthly_trends'],
                'recent_vacancies' => JobVacancyResource::collection($stats['recent_vacancies']),
                'recent_companies' => CompanyResource::collection($stats['recent_companies']),
            ],
        ]);
    }
}
