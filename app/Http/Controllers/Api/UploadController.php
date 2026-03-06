<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UploadController extends Controller
{
    // POST /api/v1/upload/students (multipart/form-data, file: csv)
    public function studentsCsv(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt'],
        ]);
        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle);
        if (!$header) {
            return response()->json(['message' => 'Empty CSV'], 422);
        }
        $map = array_flip(array_map(fn($h)=> strtolower(trim($h)), $header));
        $required = ['sid','name'];
        foreach ($required as $col) {
            if (!array_key_exists($col, $map)) {
                return response()->json(['message' => "Missing column: $col"], 422);
            }
        }
        $rows = [];
        while (($data = fgetcsv($handle)) !== false) {
            $sid = $data[$map['sid']] ?? null;
            $name = $data[$map['name']] ?? null;
            $email = $map['email'] ?? null; $email = $email !== null ? ($data[$map['email']] ?? null) : null;
            if (!$sid || !$name) continue;
            $rows[] = [
                'sid' => trim($sid),
                'name' => trim($name),
                'email' => $email ? trim($email) : null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        if (!$rows) return response()->json(['message' => 'No valid rows'], 422);
        Student::upsert($rows, ['sid'], ['name','email','updated_at']);
        return response()->json(['inserted' => count($rows)]);
    }
}
