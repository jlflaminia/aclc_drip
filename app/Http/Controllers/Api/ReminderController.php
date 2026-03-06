<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Reminder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    public function index(Student $student, Request $request): JsonResponse
    {
        $reminders = Reminder::with('billingPeriod')
            ->where('student_id', $student->id)
            ->orderByDesc('created_at')
            ->paginate(50);
        return response()->json($reminders);
    }

    public function store(Student $student, Request $request): JsonResponse
    {
        $validated = $request->validate([
            'billing_period_id' => ['nullable', 'integer', 'exists:billing_periods,id'],
            'message' => ['required', 'string'],
            'sent_at' => ['nullable', 'date'],
        ]);

        $reminder = new Reminder($validated);
        $reminder->student()->associate($student);
        $reminder->sent_at = $validated['sent_at'] ?? now();
        $reminder->save();

        // Here you could dispatch an email job to notify the student.

        return response()->json($reminder->load('billingPeriod'), 201);
    }
}
