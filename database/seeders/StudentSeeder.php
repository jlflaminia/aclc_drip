<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $data = [];
        for ($i = 1; $i <= 100; $i++) {
            $sid = 's' . $i;
            $data[] = [
                'sid' => $sid,
                'name' => strtoupper($sid),
                'email' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        // upsert to avoid duplicates on re-run
        Student::upsert($data, ['sid'], ['name', 'email', 'updated_at']);
    }
}
