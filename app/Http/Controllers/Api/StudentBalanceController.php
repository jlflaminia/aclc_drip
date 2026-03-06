<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\BillingPeriod;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentBalanceController extends Controller
{
    // GET /api/v1/masterlist?semester=2nd%20Sem%20AY%202025-2026&search=s1
    public function masterlist(Request $request): JsonResponse
    {
        $semester = $request->string('semester')->toString();
        if ($semester === '') {
            return response()->json(['message' => 'semester is required'], 422);
        }
        $search = $request->string('search')->toString();

        $students = Student::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where('sid', 'like', "%$search%")
                  ->orWhere('name', 'like', "%$search%");
            })
            ->orderBy('sid')
            ->get();

        $periods = BillingPeriod::where('semester', $semester)
            ->orderBy('order')
            ->get();

        $payments = Payment::whereIn('student_id', $students->pluck('id'))
            ->whereIn('billing_period_id', $periods->pluck('id'))
            ->get()
            ->groupBy(fn($p) => $p->student_id.'-'.$p->billing_period_id);

        $rows = $students->map(function ($s) use ($periods, $payments) {
            $cols = [];
            foreach ($periods as $bp) {
                $key = $s->id.'-'.$bp->id;
                $paid = $payments->has($key) ? $payments->get($key)->sum('amount') + $payments->get($key)->sum('custom_amount') : 0;
                $cols[] = [
                    'period_id' => $bp->id,
                    'period' => $bp->name,
                    'billed' => $bp->amount,
                    'paid' => $paid,
                    'balance' => max(0, $bp->amount - $paid),
                ];
            }
            return [
                'sid' => $s->sid,
                'name' => $s->name,
                'periods' => $cols,
            ];
        });

        return response()->json([
            'semester' => $semester,
            'periods' => $periods->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'amount' => $p->amount]),
            'rows' => $rows,
        ]);
    }
}
