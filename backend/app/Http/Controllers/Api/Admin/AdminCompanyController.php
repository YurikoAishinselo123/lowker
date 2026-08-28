<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Company\CompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminCompanyController extends Controller
{
    public function __construct(
        protected CompanyService $companyService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'search',
            'province_id',
            'company_sector_id',
            'sort_by',
            'sort_order',
            'per_page',
        ]);

        $companies = $this->companyService->listCompaniesForAdmin($filters);

        return response()->json([
            'success' => true,
            'data' => CompanyResource::collection($companies),
            'meta' => [
                'current_page' => $companies->currentPage(),
                'last_page' => $companies->lastPage(),
                'per_page' => $companies->perPage(),
                'total' => $companies->total(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $company = $this->companyService->getCompanyForAdmin($id);

        return response()->json([
            'success' => true,
            'data' => new CompanyResource($company),
        ]);
    }

    public function update(CompanyRequest $request, Company $company): JsonResponse
    {
        $updated = $this->companyService->updateCompanyByAdmin($company, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Company updated successfully by administrator',
            'data' => new CompanyResource($updated),
        ]);
    }

    public function destroy(Company $company): JsonResponse
    {
        $this->companyService->deleteCompany($company);

        return response()->json([
            'success' => true,
            'message' => 'Company deleted successfully',
        ]);
    }
}
