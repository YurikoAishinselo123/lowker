<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Company\CompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function __construct(
        protected CompanyService $companyService
    ) {}

    public function show(Request $request): JsonResponse
    {
        $company = $this->companyService->getCompanyForUser($request->user());

        return response()->json([
            'success' => true,
            'data' => $company ? new CompanyResource($company) : null,
        ]);
    }

    public function update(CompanyRequest $request): JsonResponse
    {
        $company = $this->companyService->createOrUpdateCompanyForUser(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Company profile updated successfully',
            'data' => new CompanyResource($company),
        ]);
    }
}
