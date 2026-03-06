<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Payment;
use App\Models\BillingPeriod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PaymentController extends Controller
{
    public function index(Student $student, Request $request): JsonResponse
    {
        $semester = $request->string('semester')->toString();
        $query = Payment::with('billingPeriod')
            ->where('student_id', $student->id)
            ->orderByDesc('paid_at');
        if ($semester !== '') {
            $query->whereHas('billingPeriod', function ($q) use ($semester) {
                $q->where('semester', $semester);
            });
        }
        $payments = $query->paginate(50);
        return response()->json($payments);
    }

    public function store(Student $student, Request $request): JsonResponse
    {
        $validated = $request->validate([
            'billing_period_id' => ['required', 'integer', 'exists:billing_periods,id'],
            'amount' => ['required', 'integer', 'min:0'],
            'custom_amount' => ['nullable', 'integer', 'min:0'],
            'or_number' => ['nullable', 'string', 'max:100'],
            'paid_at' => ['nullable', 'date'],
        ]);

        $period = BillingPeriod::findOrFail($validated['billing_period_id']);

        $payment = new Payment($validated);
        $payment->student()->associate($student);
        $payment->paid_at = $validated['paid_at'] ?? now();
        $payment->save();

        return response()->json($payment->load('billingPeriod'), 201);
    }
}
