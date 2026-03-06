<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BillingPeriod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BillingPeriodController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $semester = $request->string('semester')->toString();
        $query = BillingPeriod::query();
        if ($semester !== '') {
            $query->where('semester', $semester);
        }
        return response()->json($query->orderBy('order')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'amount' => ['required', 'integer', 'min:0'],
            'semester' => ['required', 'string', 'max:100'],
            'order' => ['nullable', 'integer', 'min:0'],
            'active' => ['nullable', 'boolean'],
        ]);

        $period = BillingPeriod::create($validated);
        return response()->json($period, 201);
    }

    public function show(BillingPeriod $billingPeriod): JsonResponse
    {
        return response()->json($billingPeriod);
    }

    public function update(Request $request, BillingPeriod $billingPeriod): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:50'],
            'amount' => ['sometimes', 'integer', 'min:0'],
            'semester' => ['sometimes', 'string', 'max:100'],
            'order' => ['nullable', 'integer', 'min:0'],
            'active' => ['nullable', 'boolean'],
        ]);

        $billingPeriod->update($validated);
        return response()->json($billingPeriod);
    }

    public function destroy(BillingPeriod $billingPeriod): JsonResponse
    {
        $billingPeriod->delete();
        return response()->json(status: 204);
    }
}
