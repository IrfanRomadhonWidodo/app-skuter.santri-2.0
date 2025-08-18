<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BillGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $billGroups = [
            [
                'academic_year' => '2023/2024',
                'semester' => 1,
                'description' => 'Semester 1 untuk mahasiswa 2023',
            ],
            [
                'academic_year' => '2023/2024',
                'semester' => 2,
                'description' => 'Semester 2 untuk mahasiswa 2023',
            ],
            [
                'academic_year' => '2024/2025',
                'semester' => 1,
                'description' => 'Semester 1 untuk mahasiswa 2024',
            ],
            [
                'academic_year' => '2024/2025',
                'semester' => 2,
                'description' => 'Semester 2 untuk mahasiswa 2024',
            ],
            [
                'academic_year' => '2024/2025',
                'semester' => 3,
                'description' => 'Semester 3 untuk mahasiswa 2023',
            ],
            [
                'academic_year' => '2024/2025',
                'semester' => 4,
                'description' => 'Semester 4 untuk mahasiswa 2023',
            ],
            [
                'academic_year' => '2025/2026',
                'semester' => 1,
                'description' => 'Semester 1 untuk mahasiswa 2025',
            ],
            [
                'academic_year' => '2025/2026',
                'semester' => 2,
                'description' => 'Semester 2 untuk mahasiswa 2025',
            ],
            [
                'academic_year' => '2025/2026',
                'semester' => 3,
                'description' => 'Semester 3 untuk mahasiswa 2024',
            ],
            [
                'academic_year' => '2025/2026',
                'semester' => 4,
                'description' => 'Semester 4 untuk mahasiswa 2024',
            ],
            [
                'academic_year' => '2025/2026',
                'semester' => 5,
                'description' => 'Semester 5 untuk mahasiswa 2023',
            ],
            [
                'academic_year' => '2025/2026',
                'semester' => 6,
                'description' => 'Semester 6 untuk mahasiswa 2023',
            ],
        ];

        foreach ($billGroups as $group) {
            \App\Models\BillGroup::create($group);
        }
    }
}
