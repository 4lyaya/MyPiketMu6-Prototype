<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Admin
        // User::create([
        //     'name' => 'Akmal Raditya Wijaya',
        //     'email' => 'admin@example.com',
        //     'password' => Hash::make('password'),
        //     'role' => 'admin',
        // ]);

        // Akun Guru
        // User::create([
        //     'name' => 'Mahiru Shiina',
        //     'email' => 'guru@example.com',
        //     'password' => Hash::make('password'),
        //     'role' => 'guru',
        // ]);

        $teachers = [
            ['nip' => 'T001', 'name' => 'Ahmad Fauzi', 'email' => 'ahmad.fauzi@example.com', 'phone' => '081234567890'],
            ['nip' => 'T002', 'name' => 'Siti Aminah', 'email' => 'siti.aminah@example.com', 'phone' => '081234567891'],
            ['nip' => 'T003', 'name' => 'Budi Santoso', 'email' => 'budi.santoso@example.com', 'phone' => '081234567892'],
            ['nip' => 'T004', 'name' => 'Rina Puspita', 'email' => 'rina.puspita@example.com', 'phone' => '081234567893'],
            ['nip' => 'T005', 'name' => 'Agus Prasetyo', 'email' => 'agus.prasetyo@example.com', 'phone' => '081234567894'],
            ['nip' => 'T006', 'name' => 'Dewi Lestari', 'email' => 'dewi.lestari@example.com', 'phone' => '081234567895'],
            ['nip' => 'T007', 'name' => 'Hendra Kurnia', 'email' => 'hendra.kurnia@example.com', 'phone' => '081234567896'],
            ['nip' => 'T008', 'name' => 'Maya Sari', 'email' => 'maya.sari@example.com', 'phone' => '081234567897'],
            ['nip' => 'T009', 'name' => 'Rizal Maulana', 'email' => 'rizal.maulana@example.com', 'phone' => '081234567898'],
            ['nip' => 'T010', 'name' => 'Fitri Handayani', 'email' => 'fitri.handayani@example.com', 'phone' => '081234567899'],
        ];

        foreach ($teachers as $teacher) {
            Teacher::create($teacher);
        }
    }
}
