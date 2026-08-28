<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vacancy\JobVacancyRequest;
use App\Http\Resources\JobVacancyResource;
use App\Models\JobVacancy;
use App\Services\AdminService;
use App\Services\VacancyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminVacancyController extends Controller
{
    public function __construct(
        protected AdminService $adminService,
        protected VacancyService $vacancyService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'search',
            'company_id',
            'position',
            'status',
            'province_id',
            'company_sector_id',
            'deadline_from',
            'deadline_to',
            'sort_by',
            'sort_order',
            'per_page',
        ]);

        $vacancies = $this->adminService->listAllVacancies($filters);

        return response()->json([
            'success' => true,
            'data' => JobVacancyResource::collection($vacancies),
            'meta' => [
                'current_page' => $vacancies->currentPage(),
                'last_page' => $vacancies->lastPage(),
                'per_page' => $vacancies->perPage(),
                'total' => $vacancies->total(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $vacancy = JobVacancy::with(['company.province', 'company.companySector', 'user'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new JobVacancyResource($vacancy),
        ]);
    }

    public function update(JobVacancyRequest $request, JobVacancy $vacancy): JsonResponse
    {
        $updated = $this->vacancyService->updateForUser($vacancy, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Vacancy updated successfully by administrator',
            'data' => new JobVacancyResource($updated),
        ]);
    }

    public function destroy(JobVacancy $vacancy): JsonResponse
    {
        $this->vacancyService->delete($vacancy);

        return response()->json([
            'success' => true,
            'message' => 'Job vacancy deleted successfully by administrator',
        ]);
    }
}
