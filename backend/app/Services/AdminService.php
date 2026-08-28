<?php

namespace App\Services;

use App\Models\Company;
use App\Models\CompanySector;
use App\Models\JobVacancy;
use App\Models\Province;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class AdminService
{
    /**
     * Get Admin Dashboard stats and chart data.
     */
    public function getDashboardStats(): array
    {
        $totalCompanies = Company::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalVacancies = JobVacancy::count();
        $activeVacancies = JobVacancy::where('status', 'published')->count();
        $closedVacancies = JobVacancy::whereIn('status', ['closed', 'archived'])->count();
        $draftVacancies = JobVacancy::where('status', 'draft')->count();

        // Vacancies by Sector
        $sectorStats = CompanySector::withCount(['companies as vacancies_count' => function ($query) {
            $query->join('job_vacancies', 'companies.id', '=', 'job_vacancies.company_id');
        }])
        ->get(['id', 'name'])
        ->filter(fn($s) => $s->vacancies_count > 0)
        ->sortByDesc('vacancies_count')
        ->take(6)
        ->values();

        // Vacancies by Province
        $provinceStats = Province::withCount(['companies as vacancies_count' => function ($query) {
            $query->join('job_vacancies', 'companies.id', '=', 'job_vacancies.company_id');
        }])
        ->get(['id', 'name'])
        ->filter(fn($p) => $p->vacancies_count > 0)
        ->sortByDesc('vacancies_count')
        ->take(6)
        ->values();

        // Vacancies created per month (last 6 months)
        $isMySql = config('database.default') === 'mysql';
        $dateExpr = $isMySql ? "DATE_FORMAT(created_at, '%Y-%m')" : "strftime('%Y-%m', created_at)";

        $monthlyTrends = JobVacancy::selectRaw("{$dateExpr} as month, count(*) as count")
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(6)
            ->get()
            ->reverse()
            ->values();

        $recentVacancies = JobVacancy::with(['company', 'user'])
            ->latest()
            ->limit(5)
            ->get();

        $recentCompanies = Company::with(['province', 'companySector', 'user'])
            ->latest()
            ->limit(5)
            ->get();

        return [
            'counts' => [
                'total_companies' => $totalCompanies,
                'total_users' => $totalUsers,
                'total_vacancies' => $totalVacancies,
                'active_vacancies' => $activeVacancies,
                'closed_vacancies' => $closedVacancies,
                'draft_vacancies' => $draftVacancies,
            ],
            'sector_stats' => $sectorStats,
            'province_stats' => $provinceStats,
            'monthly_trends' => $monthlyTrends,
            'recent_vacancies' => $recentVacancies,
            'recent_companies' => $recentCompanies,
        ];
    }

    /**
     * List vacancies for admin with comprehensive filtering.
     */
    public function listAllVacancies(array $filters = []): LengthAwarePaginator
    {
        $query = JobVacancy::with(['company.province', 'company.companySector', 'user']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $q) use ($search) {
                $q->where('position', 'like', "%{$search}%")
                  ->orWhereHas('company', function ($cq) use ($search) {
                      $cq->where('company_name', 'like', "%{$search}%");
                  });
            });
        }

        if (!empty($filters['company_id'])) {
            $query->where('company_id', $filters['company_id']);
        }

        if (!empty($filters['position'])) {
            $query->where('position', 'like', "%{$filters['position']}%");
        }

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['province_id'])) {
            $query->whereHas('company', function ($cq) use ($filters) {
                $cq->where('province_id', $filters['province_id']);
            });
        }

        if (!empty($filters['company_sector_id'])) {
            $query->whereHas('company', function ($cq) use ($filters) {
                $cq->where('company_sector_id', $filters['company_sector_id']);
            });
        }

        if (!empty($filters['deadline_from'])) {
            $query->whereDate('application_deadline', '>=', $filters['deadline_from']);
        }

        if (!empty($filters['deadline_to'])) {
            $query->whereDate('application_deadline', '<=', $filters['deadline_to']);
        }

        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        $perPage = (int) ($filters['per_page'] ?? 10);
        return $query->paginate($perPage);
    }

    /**
     * List all registered users for admin.
     */
    public function listUsers(array $filters = []): LengthAwarePaginator
    {
        $query = User::with(['company'])->withCount('jobVacancies');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['role']) && $filters['role'] !== 'all') {
            $query->where('role', $filters['role']);
        }

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        $perPage = (int) ($filters['per_page'] ?? 10);
        return $query->paginate($perPage);
    }

    /**
     * Toggle user status (active/inactive).
     */
    public function updateUserStatus(User $user, string $status): User
    {
        $user->update(['status' => $status]);
        return $user;
    }
}
