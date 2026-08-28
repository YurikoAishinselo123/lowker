<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vacancy\GeneratePreviewRequest;
use App\Http\Requests\Vacancy\JobVacancyRequest;
use App\Http\Resources\JobVacancyResource;
use App\Models\JobVacancy;
use App\Services\VacancyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class JobVacancyController extends Controller
{
    public function __construct(
        protected VacancyService $vacancyService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'search',
            'status',
            'date_from',
            'date_to',
            'sort_by',
            'sort_order',
            'per_page',
        ]);

        $vacancies = $this->vacancyService->listForUser($request->user(), $filters);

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

    public function store(JobVacancyRequest $request): JsonResponse
    {
        $vacancy = $this->vacancyService->createForUser(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Job vacancy created successfully',
            'data' => new JobVacancyResource($vacancy),
        ], 201);
    }

    public function show(JobVacancy $vacancy): JsonResponse
    {
        Gate::authorize('view', $vacancy);

        return response()->json([
            'success' => true,
            'data' => new JobVacancyResource($vacancy->load('company.province', 'company.companySector')),
        ]);
    }

    public function update(JobVacancyRequest $request, JobVacancy $vacancy): JsonResponse
    {
        Gate::authorize('update', $vacancy);

        $updated = $this->vacancyService->updateForUser($vacancy, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Job vacancy updated successfully',
            'data' => new JobVacancyResource($updated),
        ]);
    }

    public function destroy(JobVacancy $vacancy): JsonResponse
    {
        Gate::authorize('delete', $vacancy);

        $this->vacancyService->delete($vacancy);

        return response()->json([
            'success' => true,
            'message' => 'Job vacancy deleted successfully',
        ]);
    }

    public function duplicate(JobVacancy $vacancy): JsonResponse
    {
        Gate::authorize('view', $vacancy);

        $duplicate = $this->vacancyService->duplicate($vacancy);

        return response()->json([
            'success' => true,
            'message' => 'Job vacancy duplicated successfully as draft',
            'data' => new JobVacancyResource($duplicate),
        ], 201);
    }

    public function generatePreview(GeneratePreviewRequest $request): JsonResponse
    {
        $content = $this->vacancyService->generatePreview($request->validated());

        return response()->json([
            'success' => true,
            'data' => [
                'generated_content' => $content,
            ],
        ]);
    }

    public function stats(Request $request): JsonResponse
    {
        $stats = $this->vacancyService->getUserDashboardStats($request->user());

        return response()->json([
            'success' => true,
            'data' => [
                'counts' => $stats['counts'],
                'company_completion' => $stats['company_completion'],
                'recent_vacancies' => JobVacancyResource::collection($stats['recent_vacancies']),
                'upcoming_deadlines' => JobVacancyResource::collection($stats['upcoming_deadlines']),
            ],
        ]);
    }
}
