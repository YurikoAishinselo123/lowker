<?php

namespace App\Services;

use App\Models\Company;
use App\Models\JobVacancy;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class VacancyService
{
    public function __construct(
        protected TemplateGeneratorService $templateGenerator
    ) {}

    /**
     * List vacancies for authenticated user.
     */
    public function listForUser(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = JobVacancy::with(['company'])
            ->where('user_id', $user->id);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $q) use ($search) {
                $q->where('position', 'like', "%{$search}%")
                  ->orWhere('application_destination', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('application_deadline', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('application_deadline', '<=', $filters['date_to']);
        }

        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        $perPage = (int) ($filters['per_page'] ?? 10);
        return $query->paginate($perPage);
    }

    /**
     * Create a new vacancy for user.
     */
    public function createForUser(User $user, array $data): JobVacancy
    {
        // 1. Ensure user has a company or retrieve existing
        $company = $user->company;

        if (!$company) {
            $company = Company::create([
                'user_id' => $user->id,
                'company_name' => $data['company_name'] ?? 'My Company',
                'company_email' => $data['company_email'] ?? $user->email,
                'pic_name' => $data['pic_name'] ?? $user->name,
                'pic_position' => $data['pic_position'] ?? 'HR',
                'pic_contact' => $data['pic_contact'] ?? '-',
            ]);
        } elseif (!empty($data['company_name']) && $data['company_name'] !== $company->company_name) {
            // If user updated company name in form, update company record
            $company->update(['company_name' => $data['company_name']]);
        }

        // 2. Generate content if not explicitly provided
        $generatedContent = $data['generated_content'] ?? null;
        if (empty($generatedContent)) {
            $generatedContent = $this->templateGenerator->generate([
                'company_name' => $data['company_name'] ?? $company->company_name,
                'position' => $data['position'],
                'qualifications' => $data['qualifications'],
                'job_description' => $data['job_description'],
                'application_method' => $data['application_method'],
                'application_destination' => $data['application_destination'],
                'application_deadline' => $data['application_deadline'],
            ]);
        }

        // 3. Create Job Vacancy
        $vacancy = JobVacancy::create([
            'company_id' => $company->id,
            'user_id' => $user->id,
            'position' => $data['position'],
            'qualifications' => $data['qualifications'],
            'job_description' => $data['job_description'],
            'application_method' => $data['application_method'],
            'application_destination' => $data['application_destination'],
            'application_deadline' => $data['application_deadline'],
            'generated_content' => $generatedContent,
            'status' => $data['status'] ?? 'draft',
        ]);

        return $vacancy->load('company');
    }

    /**
     * Update user vacancy.
     */
    public function updateForUser(JobVacancy $vacancy, array $data): JobVacancy
    {
        $companyName = $data['company_name'] ?? ($vacancy->company ? $vacancy->company->company_name : '');
        
        $generatedContent = $data['generated_content'] ?? $vacancy->generated_content;
        if (isset($data['regenerate']) && $data['regenerate']) {
            $generatedContent = $this->templateGenerator->generate([
                'company_name' => $companyName,
                'position' => $data['position'] ?? $vacancy->position,
                'qualifications' => $data['qualifications'] ?? $vacancy->qualifications,
                'job_description' => $data['job_description'] ?? $vacancy->job_description,
                'application_method' => $data['application_method'] ?? $vacancy->application_method,
                'application_destination' => $data['application_destination'] ?? $vacancy->application_destination,
                'application_deadline' => $data['application_deadline'] ?? $vacancy->application_deadline,
            ]);
        }

        $vacancy->update([
            'position' => $data['position'] ?? $vacancy->position,
            'qualifications' => $data['qualifications'] ?? $vacancy->qualifications,
            'job_description' => $data['job_description'] ?? $vacancy->job_description,
            'application_method' => $data['application_method'] ?? $vacancy->application_method,
            'application_destination' => $data['application_destination'] ?? $vacancy->application_destination,
            'application_deadline' => $data['application_deadline'] ?? $vacancy->application_deadline,
            'generated_content' => $generatedContent,
            'status' => $data['status'] ?? $vacancy->status,
        ]);

        return $vacancy->fresh('company');
    }

    /**
     * Duplicate a vacancy.
     */
    public function duplicate(JobVacancy $vacancy): JobVacancy
    {
        $duplicate = $vacancy->replicate([
            'created_at',
            'updated_at',
        ]);

        $duplicate->position = $vacancy->position . ' (Copy)';
        $duplicate->status = 'draft';
        $duplicate->save();

        return $duplicate->load('company');
    }

    /**
     * Delete vacancy.
     */
    public function delete(JobVacancy $vacancy): void
    {
        $vacancy->delete();
    }

    /**
     * Generate content preview without saving.
     */
    public function generatePreview(array $data): string
    {
        return $this->templateGenerator->generate([
            'company_name' => $data['company_name'] ?? '',
            'position' => $data['position'] ?? '',
            'qualifications' => $data['qualifications'] ?? [],
            'job_description' => $data['job_description'] ?? [],
            'application_method' => $data['application_method'] ?? 'email',
            'application_destination' => $data['application_destination'] ?? '',
            'application_deadline' => $data['application_deadline'] ?? '',
        ]);
    }

    /**
     * Get user dashboard statistics.
     */
    public function getUserDashboardStats(User $user): array
    {
        $company = $user->company()->with(['province', 'companySector'])->first();

        $vacanciesQuery = JobVacancy::where('user_id', $user->id);

        $totalVacancies = (clone $vacanciesQuery)->count();
        $publishedVacancies = (clone $vacanciesQuery)->where('status', 'published')->count();
        $draftVacancies = (clone $vacanciesQuery)->where('status', 'draft')->count();
        $closedVacancies = (clone $vacanciesQuery)->whereIn('status', ['closed', 'archived'])->count();

        $recentVacancies = (clone $vacanciesQuery)
            ->with('company')
            ->latest()
            ->limit(5)
            ->get();

        $upcomingDeadlines = (clone $vacanciesQuery)
            ->where('status', 'published')
            ->whereDate('application_deadline', '>=', now()->toDateString())
            ->orderBy('application_deadline', 'asc')
            ->limit(5)
            ->get();

        return [
            'counts' => [
                'total' => $totalVacancies,
                'published' => $publishedVacancies,
                'draft' => $draftVacancies,
                'closed' => $closedVacancies,
            ],
            'company' => $company,
            'company_completion' => $company ? $company->completion_percentage : 0,
            'recent_vacancies' => $recentVacancies,
            'upcoming_deadlines' => $upcomingDeadlines,
        ];
    }
}
