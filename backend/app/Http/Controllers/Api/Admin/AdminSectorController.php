<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CompanySectorRequest;
use App\Http\Resources\CompanySectorResource;
use App\Models\CompanySector;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminSectorController extends Controller
{
    public function index(): JsonResponse
    {
        $sectors = CompanySector::withCount('companies')->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => $sectors,
        ]);
    }

    public function store(CompanySectorRequest $request): JsonResponse
    {
        $sector = CompanySector::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Company sector created successfully',
            'data' => new CompanySectorResource($sector),
        ], 201);
    }

    public function update(CompanySectorRequest $request, CompanySector $sector): JsonResponse
    {
        $sector->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Company sector updated successfully',
            'data' => new CompanySectorResource($sector),
        ]);
    }

    public function destroy(CompanySector $sector): JsonResponse
    {
        if ($sector->companies()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete sector with active associated companies. You can set it to inactive instead.',
            ], 422);
        }

        $sector->delete();

        return response()->json([
            'success' => true,
            'message' => 'Company sector deleted successfully',
        ]);
    }
}
