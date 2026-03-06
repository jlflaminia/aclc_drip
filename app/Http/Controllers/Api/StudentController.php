<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\BillingPeriod;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    // GET /api/v1/students?search=...&semester=2nd%20Sem%20AY%202025-2026
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->toString();
        $semester = $request->string('semester')->toString();

        $query = Student::query();
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('sid', 'like', "%$search%")
                    ->orWhere('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            });
        }

        $students = $query->orderBy('sid')->paginate(50);

        $periods = [];
        if ($semester !== '') {
            $periods = BillingPeriod::where('semester', $semester)
                ->orderBy('order')
                ->get(['id', 'name', 'amount']);
        }

        return response()->json([
            'data' => $students,
            'periods' => $periods,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'sid' => ['required', 'string', 'max:50', 'unique:students,sid'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:students,email'],
        ]);

        $student = Student::create($validated);

        return response()->json($student, 201);
    }

    public function show(Student $student): JsonResponse
    {
        return response()->json($student);
    }

    public function update(Request $request, Student $student): JsonResponse
    {
        $validated = $request->validate([
            'sid' => ['sometimes', 'string', 'max:50', Rule::unique('students', 'sid')->ignore($student->id)],
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('students', 'email')->ignore($student->id)],
        ]);

        $student->update($validated);

        return response()->json($student);
    }

    public function destroy(Student $student): JsonResponse
    {
        $student->delete();
        return response()->json(status: 204);
    }
}
