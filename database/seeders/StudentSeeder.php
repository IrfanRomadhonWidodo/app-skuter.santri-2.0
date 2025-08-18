<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
            ]
        ];

        $students = [
            [
                'name' => 'John Doe',
                'nim' => 'H1A025001',
                'email' => 'john.doe@mhs.unsoed.ac.id',
                'program' => 'Teknik Informatika',
                'role' => 'student',
                'password' => bcrypt('password123')
            ],
            [
                'name' => 'Jane Smith',
                'nim' => 'H1A025002',
                'email' => 'jane.smith@mhs.unsoed.ac.id',
                'program' => 'Sistem Informasi',
                'role' => 'student',
                'password' => bcrypt('password123')
            ],
            [
                'name' => 'Ahmad Fauzi',
                'nim' => 'H1A025003',
                'email' => 'ahmad.fauzi@mhs.unsoed.ac.id',
                'program' => 'Teknik Informatika',
                'role' => 'student',
                'password' => bcrypt('password123')
            ],
            [
                'name' => 'Siti Nurhaliza',
                'nim' => 'H1A025004',
                'email' => 'siti.nurhaliza@mhs.unsoed.ac.id',
                'program' => 'Sistem Informasi',
                'role' => 'student',
                'password' => bcrypt('password123')
            ],
            [
                'name' => 'Budi Santoso',
                'nim' => 'H1A025005',
                'email' => 'budi.santoso@mhs.unsoed.ac.id',
                'program' => 'Teknik Informatika',
                'role' => 'student',
                'password' => bcrypt('password123')
            ],
            [
                'name' => 'Rina Wulandari',
                'nim' => 'H1A025006',
                'email' => 'rina.wulandari@mhs.unsoed.ac.id',
                'program' => 'Sistem Informasi',
                'role' => 'student',
                'password' => bcrypt('password123')
            ],
            [
                'name' => 'Dewi Lestari',
                'nim' => 'H1A025007',
                'email' => 'dewi.lestari@mhs.unsoed.ac.id',
                'program' => 'Teknik Informatika',
                'role' => 'student',
                'password' => bcrypt('password123')
            ],
            [
                'name' => 'Agus Pratama',
                'nim' => 'H1A025008',
                'email' => 'agus.pratama@mhs.unsoed.ac.id',
                'program' => 'Sistem Informasi',
                'role' => 'student',
                'password' => bcrypt('password123')
            ],
            [
                'name' => 'Fitri Handayani',
                'nim' => 'H1A025009',
                'email' => 'fitri.handayani@mhs.unsoed.ac.id',
                'program' => 'Teknik Informatika',
                'role' => 'student',
                'password' => bcrypt('password123')
            ],
            [
                'name' => 'Eko Saputra',
                'nim' => 'H1A025010',
                'email' => 'eko.saputra@mhs.unsoed.ac.id',
                'program' => 'Sistem Informasi',
                'role' => 'student',
                'password' => bcrypt('password123')
            ],
            [
                'name' => 'Linda Permata',
                'nim' => 'H1A025011',
                'email' => 'linda.permata@mhs.unsoed.ac.id',
                'program' => 'Teknik Informatika',
                'role' => 'student',
                'password' => bcrypt('password123')
            ],
            [
                'name' => 'Rizky Maulana',
                'nim' => 'H1A025012',
                'email' => 'rizky.maulana@mhs.unsoed.ac.id',
                'program' => 'Sistem Informasi',
                'role' => 'student',
                'password' => bcrypt('password123')
            ],
        ];

        foreach ($students as $student) {
            \App\Models\User::create($student);
        }

        foreach ($admins as $admin) {
            \App\Models\User::create($admin);
        }
    }
}
