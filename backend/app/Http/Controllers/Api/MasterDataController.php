<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CompanySectorResource;
use App\Http\Resources\ProvinceResource;
use App\Models\CompanySector;
use App\Models\Province;
use Illuminate\Http\JsonResponse;

class MasterDataController extends Controller
{
    public function provinces(): JsonResponse
    {
        $provinces = Province::orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => ProvinceResource::collection($provinces),
        ]);
    }

    public function companySectors(): JsonResponse
    {
        $sectors = CompanySector::where('status', 'active')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => CompanySectorResource::collection($sectors),
        ]);
    }
}
