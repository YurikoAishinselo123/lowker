<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class CompanyService
{
    /**
     * Get company profile for a specific user.
     */
    public function getCompanyForUser(User $user): ?Company
    {
        return Company::with(['province', 'companySector'])
            ->where('user_id', $user->id)
            ->first();
    }

    /**
     * Create or update company profile for user.
     */
    public function createOrUpdateCompanyForUser(User $user, array $data): Company
    {
        $company = Company::updateOrCreate(
            ['user_id' => $user->id],
            [
                'company_name' => $data['company_name'],
                'company_email' => $data['company_email'],
                'pic_name' => $data['pic_name'],
                'pic_position' => $data['pic_position'],
                'pic_contact' => $data['pic_contact'],
                'province_id' => $data['province_id'] ?? null,
                'company_sector_id' => $data['company_sector_id'] ?? null,
                'job_vacancy_count' => $data['job_vacancy_count'] ?? 0,
                'application_method' => $data['application_method'] ?? null,
                'application_destination' => $data['application_destination'] ?? null,
            ]
        );

        return $company->load(['province', 'companySector']);
    }

    /**
     * List companies for admin with filtering, searching, and pagination.
     */
    public function listCompaniesForAdmin(array $filters = []): LengthAwarePaginator
    {
        $query = Company::with(['province', 'companySector', 'user'])
            ->withCount('jobVacancies');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('company_email', 'like', "%{$search}%")
                  ->orWhere('pic_name', 'like', "%{$search}%")
                  ->orWhere('pic_contact', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['province_id'])) {
            $query->where('province_id', $filters['province_id']);
        }

        if (!empty($filters['company_sector_id'])) {
            $query->where('company_sector_id', $filters['company_sector_id']);
        }

        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        $perPage = (int) ($filters['per_page'] ?? 10);
        return $query->paginate($perPage);
    }

    /**
     * Get full company details for admin, including internal info and vacancies.
     */
    public function getCompanyForAdmin(int $id): Company
    {
        return Company::with([
            'province',
            'companySector',
            'user',
            'jobVacancies' => function ($q) {
                $q->latest();
            }
        ])
        ->withCount('jobVacancies')
        ->findOrFail($id);
    }

    /**
     * Admin updates company information.
     */
    public function updateCompanyByAdmin(Company $company, array $data): Company
    {
        $company->update([
            'company_name' => $data['company_name'] ?? $company->company_name,
            'company_email' => $data['company_email'] ?? $company->company_email,
            'pic_name' => $data['pic_name'] ?? $company->pic_name,
            'pic_position' => $data['pic_position'] ?? $company->pic_position,
            'pic_contact' => $data['pic_contact'] ?? $company->pic_contact,
            'province_id' => $data['province_id'] ?? $company->province_id,
            'company_sector_id' => $data['company_sector_id'] ?? $company->company_sector_id,
            'job_vacancy_count' => $data['job_vacancy_count'] ?? $company->job_vacancy_count,
            'application_method' => $data['application_method'] ?? $company->application_method,
            'application_destination' => $data['application_destination'] ?? $company->application_destination,
        ]);

        return $company->fresh(['province', 'companySector', 'user']);
    }

    /**
     * Admin delete company.
     */
    public function deleteCompany(Company $company): void
    {
        $company->delete();
    }
}
