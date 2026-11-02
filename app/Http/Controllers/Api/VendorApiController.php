<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VendorApiController extends Controller
{
    public function categories(): JsonResponse
    {
        $categories = Category::all();

        return response()->json([
            'status' => 'success',
            'data' => $categories,
        ]);
    }

    public function availabilities(Request $request, Vendor $vendor): JsonResponse
    {
        $slots = $vendor->availabilities()
            ->when($request->has('start_date'), fn($q) => $q->where('date', '>=', $request->query('start_date')))
            ->when($request->has('end_date'), fn($q) => $q->where('date', '<=', $request->query('end_date')))
            ->orderBy('date', 'asc')
            ->get();

        return response()->json([
            'status' => 'success',
            'vendor_id' => $vendor->id,
            'vendor_name' => $vendor->name,
            'data' => $slots,
        ]);
    }
}

